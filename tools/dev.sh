#!/usr/bin/env bash
# Developer convenience script for sandboxes without Maven (ECJ + flat classpath).
# Usage: tools/dev.sh compile | run | restart | stop | test
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
cd "$ROOT"
JAVA="${JAVA:-/home/user/tools/jdk/jdk4py/java-runtime/bin/java}"
ECJ="${ECJ:-/home/user/tools/ecj/ctxo-jdt-analyzer-17.jar}"
LIB_DIR="${LIB_DIR:-/home/user/tools/lib2}"
CP=$(ls "$LIB_DIR"/*.jar 2>/dev/null | tr '\n' ':')

compile() {
  rm -rf out && mkdir -p out
  "$JAVA" -cp "$ECJ" org.eclipse.jdt.internal.compiler.batch.Main -17 -nowarn -parameters -cp "$CP" -d out $(find src/main/java -name '*.java')
  echo "Compiled to out/"
}

run() {
  "$JAVA" -cp "out:src/main/resources:$CP" com.solverbd.billchallan.BillChallanApplication --server.port="${PORT:-18080}"
}

stop() {
  pkill -f "[B]illChallanApplication" 2>/dev/null || true
  sleep 1
}

restart() {
  stop
  compile
  (nohup "$JAVA" -cp "out:src/main/resources:$CP" com.solverbd.billchallan.BillChallanApplication --server.port="${PORT:-18080}" > boot.log 2>&1 &)
  for i in $(seq 1 30); do
    if grep -q "Started BillChallanApplication" boot.log 2>/dev/null; then echo "Started on port ${PORT:-18080}"; return 0; fi
    sleep 1
  done
  echo "Failed to start; see boot.log"; tail -20 boot.log; return 1
}

case "${1:-compile}" in
  compile) compile ;;
  run) run ;;
  stop) stop ;;
  restart) restart ;;
  *) echo "Usage: $0 compile|run|stop|restart"; exit 1 ;;
esac
