/* Shared front-end helpers: CSRF-aware fetch, toasts, formatting, modal/table helpers. */
(function (global) {
  'use strict';

  const csrfToken = document.querySelector('meta[name="_csrf"]')?.getAttribute('content') || '';
  const csrfHeader = document.querySelector('meta[name="_csrf_header"]')?.getAttribute('content') || 'X-CSRF-TOKEN';

  function toast(message, type = 'primary', timeout = 3500) {
    const wrap = document.getElementById('scToastWrap') || (() => {
      const d = document.createElement('div');
      d.id = 'scToastWrap';
      d.className = 'sc-toast-wrap';
      document.body.appendChild(d);
      return d;
    })();
    const el = document.createElement('div');
    el.className = `sc-toast ${type}`;
    el.innerHTML = `<div class="d-flex align-items-start gap-2">
        <i class="bi ${type === 'success' ? 'bi-check-circle-fill text-success' : type === 'danger' ? 'bi-x-circle-fill text-danger' : type === 'warning' ? 'bi-exclamation-triangle-fill text-warning' : 'bi-info-circle-fill text-primary'}"></i>
        <div class="flex-grow-1">${escapeHtml(message)}</div></div>`;
    wrap.appendChild(el);
    setTimeout(() => { el.style.opacity = '0'; el.style.transition = 'opacity .25s'; setTimeout(() => el.remove(), 260); }, timeout);
  }

  function escapeHtml(s) {
    return String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  }

  /**
   * API fetch wrapper. Throws Error with .code, .fieldErrors and .status.
   * If body is FormData, sends as multipart; otherwise JSON.
   */
  async function api(url, options = {}) {
    const opts = { credentials: 'same-origin', ...options };
    opts.headers = { 'Accept': 'application/json', ...(options.headers || {}) };
    if (opts.method && opts.method !== 'GET') {
      opts.headers[csrfHeader] = csrfToken;
    }
    if (opts.body && !(opts.body instanceof FormData) && typeof opts.body !== 'string') {
      opts.headers['Content-Type'] = 'application/json';
      opts.body = JSON.stringify(opts.body);
    }
    let res;
    try {
      res = await fetch(url, opts);
    } catch (e) {
      throw Object.assign(new Error('Network error. Please check your connection.'), { status: 0, code: 'NETWORK' });
    }
    if (res.status === 401) {
      window.location.href = '/login';
      throw Object.assign(new Error('Session expired. Please log in again.'), { status: 401, code: 'UNAUTHORIZED' });
    }
    const ct = res.headers.get('content-type') || '';
    let data = null;
    if (ct.includes('application/json')) {
      data = await res.json().catch(() => null);
    } else {
      const txt = await res.text();
      data = txt ? { message: txt } : null;
    }
    if (!res.ok) {
      const err = new Error(data?.message || `Request failed (${res.status})`);
      err.status = res.status;
      err.code = data?.code || 'ERROR';
      err.fieldErrors = data?.fieldErrors || [];
      throw err;
    }
    return data;
  }

  function formatMoney(value, currency = '') {
    const n = Number(value ?? 0);
    const s = n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    return currency ? `${s} ${currency}` : s;
  }

  function formatNumber(value, decimals = 2) {
    const n = Number(value ?? 0);
    return n.toLocaleString('en-US', { minimumFractionDigits: 0, maximumFractionDigits: decimals });
  }

  function formatDate(value) {
    if (!value) return '—';
    const d = new Date(value);
    if (isNaN(d)) return value;
    return d.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
  }

  function todayIso() {
    const d = new Date();
    const m = String(d.getMonth() + 1).padStart(2, '0');
    const day = String(d.getDate()).padStart(2, '0');
    return `${d.getFullYear()}-${m}-${day}`;
  }

  function qs(params) {
    const p = new URLSearchParams();
    Object.keys(params).forEach(k => {
      const v = params[k];
      if (v !== undefined && v !== null && v !== '') p.append(k, v);
    });
    const s = p.toString();
    return s ? `?${s}` : '';
  }

  function debounce(fn, ms = 300) {
    let t;
    return (...args) => { clearTimeout(t); t = setTimeout(() => fn(...args), ms); };
  }

  function statusPill(status) {
    const map = {
      PAID: 'green', PARTIAL: 'amber', UNPAID: 'red', CANCELLED: 'gray',
      DRAFT: 'gray', SENT: 'blue', ACCEPTED: 'green', REJECTED: 'red', EXPIRED: 'amber',
      OPEN: 'blue', IN_PROGRESS: 'amber', COMPLETED: 'green',
      DELIVERED: 'green', IN_STOCK: 'blue', IN_TRANSIT: 'amber', RETURNED: 'purple',
      RECEIVED: 'green', PENDING: 'amber', DAMAGED: 'red',
      CASH: 'green', BANK: 'blue', MOBILE_BANKING: 'purple', CHEQUE: 'amber'
    };
    const cls = map[status] || 'gray';
    const label = String(status || '—').replace(/_/g, ' ');
    return `<span class="sc-pill ${cls}">${escapeHtml(label)}</span>`;
  }

  function showFieldErrors(form, err) {
    form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    form.querySelectorAll('.invalid-feedback.sc-feedback').forEach(el => el.remove());
    if (err.fieldErrors && err.fieldErrors.length) {
      err.fieldErrors.forEach(fe => {
        const input = form.querySelector(`[name="${fe.field}"]`);
        if (input) {
          input.classList.add('is-invalid');
          const div = document.createElement('div');
          div.className = 'invalid-feedback d-block sc-feedback';
          div.textContent = fe.message;
          input.parentElement.appendChild(div);
        }
      });
    }
    toast(err.message || 'Please review the form.', 'danger');
  }

  function serializeForm(form) {
    const fd = new FormData(form);
    const obj = {};
    for (const [k, v] of fd.entries()) {
      if (v instanceof File) continue;
      if (k in obj) {
        if (!Array.isArray(obj[k])) obj[k] = [obj[k]];
        obj[k].push(v);
      } else {
        obj[k] = v;
      }
    }
    return obj;
  }

  function confirmDialog(title, message, okText = 'Confirm', okClass = 'btn-primary') {
    return new Promise(resolve => {
      const id = 'scConfirmModal';
      document.getElementById(id)?.remove();
      const wrap = document.createElement('div');
      wrap.innerHTML = `<div class="modal fade" id="${id}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-sm"><div class="modal-content border-0" style="border-radius:14px">
          <div class="modal-body p-4 text-center">
            <div class="mb-2"><i class="bi bi-question-circle text-primary" style="font-size:2.1rem"></i></div>
            <h6 class="fw-bold mb-1">${escapeHtml(title)}</h6>
            <p class="text-muted mb-3" style="font-size:.85rem">${escapeHtml(message)}</p>
            <div class="d-flex gap-2 justify-content-center">
              <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn ${okClass}" id="scConfirmOk">${escapeHtml(okText)}</button>
            </div>
          </div></div></div></div>`;
      document.body.appendChild(wrap);
      const modalEl = document.getElementById(id);
      const modal = new bootstrap.Modal(modalEl);
      let decided = false;
      document.getElementById('scConfirmOk').addEventListener('click', () => { decided = true; modal.hide(); });
      modalEl.addEventListener('hidden.bs.modal', () => { modalEl.remove(); resolve(decided); });
      modal.show();
    });
  }

  function renderPagination(containerId, page, onPage) {
    const el = document.getElementById(containerId);
    if (!el) return;
    const totalPages = page.totalPages ?? 0;
    const number = page.number ?? page.page ?? 0;
    if (totalPages <= 1) { el.innerHTML = `<div class="text-muted" style="font-size:.8rem">${page.totalElements ?? 0} record(s)</div>`; return; }
    let html = `<div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
      <div class="text-muted" style="font-size:.8rem">Showing page ${number + 1} of ${totalPages} • ${page.totalElements} record(s)</div>
      <ul class="pagination pagination-sm mb-0">`;
    const start = Math.max(0, number - 2);
    const end = Math.min(totalPages - 1, number + 2);
    html += `<li class="page-item ${number === 0 ? 'disabled' : ''}"><a class="page-link" href="#" data-p="${number - 1}">&laquo;</a></li>`;
    for (let i = start; i <= end; i++) {
      html += `<li class="page-item ${i === number ? 'active' : ''}"><a class="page-link" href="#" data-p="${i}">${i + 1}</a></li>`;
    }
    html += `<li class="page-item ${number >= totalPages - 1 ? 'disabled' : ''}"><a class="page-link" href="#" data-p="${number + 1}">&raquo;</a></li></ul></div>`;
    el.innerHTML = html;
    el.querySelectorAll('a[data-p]').forEach(a => {
      a.addEventListener('click', e => {
        e.preventDefault();
        const p = Number(a.getAttribute('data-p'));
        if (p >= 0 && p < totalPages) onPage(p);
      });
    });
  }

  function bindSidebar() {
    const sidebar = document.getElementById('scSidebar');
    const burger = document.getElementById('scBurger');
    if (!sidebar || !burger) return;
    burger.addEventListener('click', () => {
      sidebar.classList.toggle('open');
      let bd = document.querySelector('.sc-backdrop');
      if (sidebar.classList.contains('open')) {
        if (!bd) { bd = document.createElement('div'); bd.className = 'sc-backdrop'; document.body.appendChild(bd); }
        bd.addEventListener('click', () => { sidebar.classList.remove('open'); bd.remove(); });
      } else if (bd) bd.remove();
    });
  }

  document.addEventListener('DOMContentLoaded', bindSidebar);

  global.App = {
    api, toast, escapeHtml, formatMoney, formatNumber, formatDate, todayIso, qs, debounce,
    statusPill, showFieldErrors, serializeForm, confirmDialog, renderPagination
  };
})(window);
