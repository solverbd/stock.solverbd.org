/* Shared line-item editor for bills and quotations. */
(function (global) {
  'use strict';

  const VAT_LABELS = {
    NONE: 'No VAT',
    VAT_ON_TOTAL: 'VAT on total',
    AIT: 'AIT (deducted at source)',
    VAT_AIT: 'VAT + AIT',
    VAT_ON_PRODUCT: 'VAT included in product price'
  };

  class LineEditor {
    constructor(opts) {
      this.tbody = document.getElementById(opts.tbodyId);
      this.products = opts.products || [];
      this.onChange = opts.onChange || (() => {});
      this.addButton = opts.addButtonId ? document.getElementById(opts.addButtonId) : null;
      if (this.addButton) this.addButton.addEventListener('click', () => this.addLine());
      this.tbody.addEventListener('input', (e) => this.handleInput(e));
      this.tbody.addEventListener('change', (e) => this.handleInput(e));
      this.tbody.addEventListener('click', (e) => {
        const btn = e.target.closest('.sc-remove-line');
        if (btn) { btn.closest('tr').remove(); this.recalc(); }
      });
    }

    productOptions() {
      return '<option value="">— Custom item —</option>' +
        this.products.map(p => `<option value="${p.id}" data-price="${p.salePrice}" data-unit="${escapeHtml(p.unit || '')}" data-name="${escapeHtml(p.name)}">${escapeHtml(p.code)} — ${escapeHtml(p.name)}</option>`).join('');
    }

    addLine(line = {}) {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td style="min-width:220px">
          <select class="form-select line-product">${this.productOptions()}</select>
          <input type="text" class="form-control mt-1 line-desc" placeholder="Item description" value="${escapeHtml(line.description || '')}">
        </td>
        <td style="width:90px"><input type="text" class="form-control line-unit" placeholder="Unit" value="${escapeHtml(line.unit || '')}"></td>
        <td style="width:95px"><input type="number" step="0.01" min="0.01" class="form-control text-end line-qty" value="${line.quantity ?? 1}"></td>
        <td style="width:120px"><input type="number" step="0.01" min="0" class="form-control text-end line-price" value="${line.unitPrice ?? 0}"></td>
        <td style="width:110px"><input type="number" step="0.01" min="0" class="form-control text-end line-discount" value="${line.discount ?? 0}"></td>
        <td style="width:120px" class="text-end fw-semibold line-total align-middle">0.00</td>
        <td style="width:44px" class="text-center"><button type="button" class="btn btn-sm btn-light btn-icon text-danger sc-remove-line"><i class="bi bi-x-lg"></i></button></td>`;
      this.tbody.appendChild(tr);
      if (line.productId) {
        const sel = tr.querySelector('.line-product');
        sel.value = line.productId;
      }
      this.recalc();
    }

    handleInput(e) {
      const tr = e.target.closest('tr');
      if (!tr) return;
      if (e.target.classList.contains('line-product')) {
        const opt = e.target.selectedOptions[0];
        if (opt && opt.value) {
          tr.querySelector('.line-price').value = opt.dataset.price || 0;
          tr.querySelector('.line-unit').value = opt.dataset.unit || '';
          const desc = tr.querySelector('.line-desc');
          if (!desc.value.trim()) desc.value = opt.dataset.name || '';
        }
      }
      this.recalc();
    }

    recalc() {
      let subtotal = 0, discount = 0;
      this.tbody.querySelectorAll('tr').forEach(tr => {
        const qty = Number(tr.querySelector('.line-qty').value || 0);
        const price = Number(tr.querySelector('.line-price').value || 0);
        const disc = Number(tr.querySelector('.line-discount').value || 0);
        const total = Math.max(0, qty * price - disc);
        tr.querySelector('.line-total').textContent = App.formatMoney(total);
        subtotal += qty * price;
        discount += disc;
      });
      this.onChange({ subtotal, discount, net: subtotal - discount });
    }

    collect() {
      const items = [];
      this.tbody.querySelectorAll('tr').forEach(tr => {
        const productId = tr.querySelector('.line-product').value;
        const description = tr.querySelector('.line-desc').value.trim();
        const qty = Number(tr.querySelector('.line-qty').value || 0);
        const price = Number(tr.querySelector('.line-price').value || 0);
        const disc = Number(tr.querySelector('.line-discount').value || 0);
        if (!description && !productId) return;
        items.push({
          productId: productId ? Number(productId) : null,
          description: description || tr.querySelector('.line-product').selectedOptions[0]?.dataset.name || 'Item',
          unit: tr.querySelector('.line-unit').value.trim() || null,
          quantity: qty,
          unitPrice: price,
          discount: disc
        });
      });
      return items;
    }

    clear() { this.tbody.innerHTML = ''; }

    load(items) {
      this.clear();
      (items || []).forEach(i => this.addLine(i));
      if (!items || !items.length) this.addLine();
    }
  }

  function escapeHtml(s) {
    return String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  }

  /** Computes VAT/AIT/total on the client purely for live preview; server recomputes authoritatively. */
  function computeTotals(base, vatType, vatPercent, aitPercent) {
    const n = Math.max(0, Number(base || 0));
    let vat = 0, ait = 0;
    switch (vatType) {
      case 'VAT_ON_TOTAL': vat = n * Number(vatPercent || 0) / 100; break;
      case 'AIT': ait = n * Number(aitPercent || 0) / 100; break;
      case 'VAT_AIT':
        vat = n * Number(vatPercent || 0) / 100;
        ait = n * Number(aitPercent || 0) / 100;
        break;
      default: break;
    }
    const total = n + vat - ait;
    return { vat, ait, total };
  }

  global.LineEditor = LineEditor;
  global.VAT_LABELS = VAT_LABELS;
  global.computeTotals = computeTotals;
})(window);
