#!/usr/bin/env python3
"""Tiny static server that exposes the project zip as a real, downloadable HTTP file.

Usage: python3 tools/serve_zip.py [port]

Only three routes are exposed:
  /           -> small landing page with a download button
  /download.zip -> the zip, sent with Content-Disposition: attachment
  /<ZIP_NAME>   -> the zip under its real filename
Nothing else in the workspace is served (no directory listing, no .git, no .env).
"""
import os
import sys
from http.server import BaseHTTPRequestHandler, ThreadingHTTPServer

HERE = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
ZIP_NAME = "solver-bill-challan-springboot.zip"
ZIP_PATH = os.path.join(HERE, ZIP_NAME)

PAGE = """<!doctype html><meta charset=utf-8>
<title>Bill &amp; Challan - Spring Boot project</title>
<style>
 body{font-family:system-ui,-apple-system,Segoe UI,sans-serif;margin:3rem auto;max-width:36rem;
      line-height:1.55;padding:0 1rem;color:#212529}
 a.btn{display:inline-block;background:#0d6efd;color:#fff;padding:.8rem 1.4rem;border-radius:.5rem;
      text-decoration:none;font-weight:600;font-size:1.1rem}
 a.btn:hover{background:#0b5ed7}
 code{background:#f1f3f5;padding:.1rem .35rem;border-radius:.25rem;word-break:break-all}
 .meta{color:#6c757d;font-size:.9rem;margin-top:1.5rem}
</style>
<h1>Bill &amp; Challan &mdash; Spring Boot project</h1>
<p><a class="btn" href="/download.zip" download>Download %(zip)s</a></p>
<p>If the button does nothing, paste this URL into your browser:<br>
<code id="u"></code></p>
<script>document.getElementById("u").textContent = location.origin + "/download.zip";</script>
<p class="meta">%(size)s KB &middot; 262 files &middot; Spring Boot 3.2.5 / Java 17</p>
""" % {"zip": ZIP_NAME, "size": round(os.path.getsize(ZIP_PATH) / 1024)}


class Handler(BaseHTTPRequestHandler):
    server_version = "ZipServer/1.0"

    def _send_zip(self, head_only=False):
        size = os.path.getsize(ZIP_PATH)
        self.send_response(200)
        self.send_header("Content-Type", "application/zip")
        self.send_header("Content-Length", str(size))
        self.send_header("Content-Disposition", 'attachment; filename="%s"' % ZIP_NAME)
        self.send_header("Cache-Control", "no-store")
        self.send_header("Accept-Ranges", "bytes")
        self.end_headers()
        if head_only:
            return
        with open(ZIP_PATH, "rb") as fh:
            while True:
                chunk = fh.read(65536)
                if not chunk:
                    break
                self.wfile.write(chunk)

    def _send_page(self, head_only=False):
        data = PAGE.encode("utf-8")
        self.send_response(200)
        self.send_header("Content-Type", "text/html; charset=utf-8")
        self.send_header("Content-Length", str(len(data)))
        self.send_header("Cache-Control", "no-store")
        self.end_headers()
        if not head_only:
            self.wfile.write(data)

    def do_GET(self):
        path = self.path.split("?")[0].rstrip("/") or "/"
        if path == "/":
            self._send_page()
        elif path in ("/download.zip", "/" + ZIP_NAME):
            self._send_zip()
        else:
            self.send_error(404, "Not found")

    def do_HEAD(self):
        path = self.path.split("?")[0].rstrip("/") or "/"
        if path == "/":
            self._send_page(head_only=True)
        elif path in ("/download.zip", "/" + ZIP_NAME):
            self._send_zip(head_only=True)
        else:
            self.send_error(404, "Not found")

    def log_message(self, fmt, *args):
        sys.stderr.write("%s - %s\n" % (self.address_string(), fmt % args))


if __name__ == "__main__":
    port = int(sys.argv[1]) if len(sys.argv) > 1 else 8090
    if not os.path.isfile(ZIP_PATH):
        sys.exit("Zip not found: %s" % ZIP_PATH)
    server = ThreadingHTTPServer(("0.0.0.0", port), Handler)
    print("Serving %s on http://0.0.0.0:%d/download.zip" % (ZIP_PATH, port), flush=True)
    server.serve_forever()
