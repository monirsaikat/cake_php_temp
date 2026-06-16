<?php $this->assign('title', 'Products · Nexus Admin'); ?>
<?php
$statusBadge = [
    'published' => 'green',
    'draft'     => 'gray',
    'archived'  => 'amber',
];
?>

<div class="page-head d-flex flex-wrap justify-content-between align-items-end gap-3">
  <div><h1>Products</h1><p>Manage your product catalogue.</p></div>
  <button class="btn btn-primary" id="btnAddProduct"><i class="bi bi-plus-lg me-1"></i> Add Product</button>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table-x">
      <thead>
        <tr>
          <th>SKU</th>
          <th>Name</th>
          <th>Category</th>
          <th class="text-end">Price</th>
          <th class="text-end">Stock</th>
          <th>Status</th>
          <th style="width:96px"></th>
        </tr>
      </thead>
      <tbody id="productsTableBody">
        <?php foreach ($products as $product): ?>
        <tr data-row-id="<?= h($product->id) ?>">
          <td class="mono cell-strong"><?= h($product->sku ?? '—') ?></td>
          <td class="cell-strong"><?= h($product->name) ?></td>
          <td class="text-muted-2"><?= h($product->category ?? '—') ?></td>
          <td class="text-end mono cell-strong">$<?= h(number_format((float)$product->price, 2)) ?></td>
          <td class="text-end"><?= h($product->stock) ?></td>
          <td><span class="badge-soft <?= h($statusBadge[$product->status] ?? 'gray') ?>"><?= h(ucfirst($product->status)) ?></span></td>
          <td>
            <div class="d-flex gap-1">
              <button class="btn-icon btn-sm btn-edit-product"
                      style="width:30px;height:30px;font-size:15px"
                      data-id="<?= h($product->id) ?>"
                      title="Edit"><i class="bi bi-pencil"></i></button>
              <button class="btn-icon btn-sm btn-delete-product"
                      style="width:30px;height:30px;font-size:15px;color:var(--red);border-color:var(--red-tint)"
                      data-id="<?= h($product->id) ?>"
                      data-name="<?= h($product->name) ?>"
                      title="Delete"><i class="bi bi-trash3"></i></button>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($products->toArray())): ?>
        <tr><td colspan="7" class="text-center text-muted-2" style="padding:2.5rem">No products yet. Click <strong>Add Product</strong> to get started.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- ======================== Add / Edit Modal ======================== -->
<div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="modalTitle" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="border-radius:var(--radius-lg);border:1px solid var(--border)">
      <div class="modal-header" style="border-bottom:1px solid var(--border-2);padding:1.1rem 1.4rem">
        <h5 class="modal-title" id="modalTitle" style="font-family:var(--font-display);font-weight:700;font-size:1.05rem">Add Product</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="productForm" novalidate>
        <div class="modal-body" style="padding:1.4rem">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label">Product name <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="name" placeholder="e.g. Wireless Noise-Cancelling Headphones">
              <div class="invalid-feedback"></div>
            </div>
            <div class="col-12">
              <label class="form-label">Description</label>
              <textarea class="form-control" name="description" rows="3" placeholder="Describe the product…"></textarea>
              <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-6">
              <label class="form-label">Category</label>
              <select class="form-select" name="category">
                <option value="">— Choose —</option>
                <option>Electronics</option>
                <option>Apparel</option>
                <option>Home &amp; Living</option>
                <option>Books</option>
                <option>Other</option>
              </select>
              <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-6">
              <label class="form-label">Brand</label>
              <input type="text" class="form-control" name="brand" placeholder="Nexus">
              <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-4">
              <label class="form-label">Price <span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-text">$</span>
                <input type="number" step="0.01" min="0" class="form-control" name="price" placeholder="0.00">
              </div>
              <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-4">
              <label class="form-label">SKU</label>
              <input type="text" class="form-control mono" name="sku" placeholder="NX-0000">
              <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-4">
              <label class="form-label">Stock</label>
              <input type="number" min="0" class="form-control" name="stock" placeholder="0">
              <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-6">
              <label class="form-label">Status</label>
              <select class="form-select" name="status">
                <option value="published">Published</option>
                <option value="draft">Draft</option>
                <option value="archived">Archived</option>
              </select>
              <div class="invalid-feedback"></div>
            </div>
          </div>
        </div>
        <div class="modal-footer" style="border-top:1px solid var(--border-2);padding:.9rem 1.4rem">
          <button type="button" class="btn btn-light-2" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary" id="btnSaveProduct">
            <span id="saveSpinner" class="spinner-border spinner-border-sm me-1 d-none" role="status"></span>
            Save product
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ======================== Delete Confirm Modal ======================== -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width:420px">
    <div class="modal-content" style="border-radius:var(--radius-lg);border:1px solid var(--border)">
      <div class="modal-body" style="padding:1.75rem 1.5rem 1.25rem">
        <div class="feed-dot t-red mx-auto mb-3" style="width:48px;height:48px;border-radius:14px;font-size:22px">
          <i class="bi bi-trash3"></i>
        </div>
        <h5 style="font-family:var(--font-display);font-weight:700;text-align:center;margin-bottom:.4rem">Delete product?</h5>
        <p class="text-muted-2 text-center" style="font-size:13.5px;margin:0">
          <strong id="deleteProductName"></strong> will be permanently removed.
        </p>
      </div>
      <div class="modal-footer justify-content-center gap-2" style="border-top:1px solid var(--border-2);padding:.9rem">
        <button type="button" class="btn btn-light-2" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-danger" id="btnConfirmDelete"
                style="background:var(--red);border-color:var(--red);font-size:13.5px;border-radius:9px;padding:.5rem 1.1rem;font-weight:600">
          <span id="deleteSpinner" class="spinner-border spinner-border-sm me-1 d-none" role="status"></span>
          Delete
        </button>
      </div>
    </div>
  </div>
</div>

<script>
(function () {
  'use strict';

  const csrfToken  = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
  const ajaxHeaders = { 'X-CSRF-Token': csrfToken, 'X-Requested-With': 'XMLHttpRequest' };

  const productModalEl = document.getElementById('productModal');
  const productModal   = new bootstrap.Modal(productModalEl);
  const deleteModal    = new bootstrap.Modal(document.getElementById('deleteModal'));

  let currentId  = null;
  let deleteRow  = null;

  /* ── Add button ─────────────────────────────────────────────── */
  document.getElementById('btnAddProduct').addEventListener('click', () => {
    currentId = null;
    document.getElementById('modalTitle').textContent = 'Add Product';
    document.getElementById('productForm').reset();
    clearErrors();
    productModal.show();
  });

  /* ── Edit buttons ────────────────────────────────────────────── */
  document.querySelectorAll('.btn-edit-product').forEach(btn => {
    btn.addEventListener('click', async () => {
      currentId = btn.dataset.id;
      document.getElementById('modalTitle').textContent = 'Edit Product';
      clearErrors();
      document.getElementById('productForm').reset();

      try {
        const res = await fetch(`/products/edit/${currentId}`, {
          headers: { 'X-Requested-With': 'XMLHttpRequest' },
        });
        const p = await res.json();
        const f = document.getElementById('productForm');
        f.querySelector('[name=name]').value        = p.name        ?? '';
        f.querySelector('[name=description]').value = p.description ?? '';
        f.querySelector('[name=category]').value    = p.category    ?? '';
        f.querySelector('[name=brand]').value       = p.brand       ?? '';
        f.querySelector('[name=price]').value       = p.price       ?? '';
        f.querySelector('[name=sku]').value         = p.sku         ?? '';
        f.querySelector('[name=stock]').value       = p.stock       ?? '';
        f.querySelector('[name=status]').value      = p.status      ?? 'draft';
        productModal.show();
      } catch (err) {
        console.error('Failed to load product', err);
      }
    });
  });

  /* ── Save form (add or edit) ─────────────────────────────────── */
  document.getElementById('productForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    clearErrors();

    const spinner = document.getElementById('saveSpinner');
    const btn     = document.getElementById('btnSaveProduct');
    spinner.classList.remove('d-none');
    btn.disabled = true;

    const url      = currentId ? `/products/edit/${currentId}` : '/products/add';
    const formData = new FormData(e.target);

    try {
      const res    = await fetch(url, { method: 'POST', headers: ajaxHeaders, body: formData });
      const result = await res.json();

      if (result.success) {
        productModal.hide();
        window.location.reload();
      } else {
        showErrors(result.errors ?? {});
      }
    } catch (err) {
      console.error('Save failed', err);
    } finally {
      spinner.classList.add('d-none');
      btn.disabled = false;
    }
  });

  /* ── Delete buttons ──────────────────────────────────────────── */
  document.querySelectorAll('.btn-delete-product').forEach(btn => {
    btn.addEventListener('click', () => {
      currentId  = btn.dataset.id;
      deleteRow  = btn.closest('tr');
      document.getElementById('deleteProductName').textContent = btn.dataset.name;
      deleteModal.show();
    });
  });

  /* ── Confirm delete ──────────────────────────────────────────── */
  document.getElementById('btnConfirmDelete').addEventListener('click', async () => {
    const spinner = document.getElementById('deleteSpinner');
    const btn     = document.getElementById('btnConfirmDelete');
    spinner.classList.remove('d-none');
    btn.disabled = true;

    try {
      const res    = await fetch(`/products/delete/${currentId}`, { method: 'POST', headers: ajaxHeaders });
      const result = await res.json();
      if (result.success) {
        deleteModal.hide();
        deleteRow?.remove();
        // Show empty state if table is now empty
        const tbody = document.getElementById('productsTableBody');
        if (tbody && !tbody.querySelector('tr[data-row-id]')) {
          tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted-2" style="padding:2.5rem">No products yet. Click <strong>Add Product</strong> to get started.</td></tr>';
        }
      }
    } catch (err) {
      console.error('Delete failed', err);
    } finally {
      spinner.classList.add('d-none');
      btn.disabled = false;
    }
  });

  /* ── Helpers ─────────────────────────────────────────────────── */
  function clearErrors() {
    document.querySelectorAll('#productForm .is-invalid').forEach(el => el.classList.remove('is-invalid'));
    document.querySelectorAll('#productForm .invalid-feedback').forEach(el => { el.textContent = ''; });
  }

  function showErrors(errors) {
    Object.entries(errors).forEach(([field, msgs]) => {
      const input = document.querySelector(`#productForm [name="${field}"]`);
      if (!input) return;
      input.classList.add('is-invalid');
      const fb = input.closest('.mb-3, .col-md-4, .col-md-6, .col-12')?.querySelector('.invalid-feedback');
      if (fb) fb.textContent = Object.values(msgs)[0] ?? 'Invalid value';
    });
  }
})();
</script>
