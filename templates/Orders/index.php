<?php
$this->assign('title', 'Orders · Nexus Admin');
$badgeClass = [
    'paid'     => 'green',
    'pending'  => 'amber',
    'shipped'  => 'sky',
    'refunded' => 'red',
];
?>
<div class="page-head d-flex flex-wrap justify-content-between align-items-end gap-3">
  <div><h1>Orders</h1><p>Manage and track every order across your store.</p></div>
  <button class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> New order</button>
</div>

<div class="card">
  <!-- Toolbar -->
  <div class="card-header flex-wrap gap-2">
    <div class="topbar-search" style="max-width:280px;display:block">
      <i class="bi bi-search"></i><input type="search" placeholder="Search orders…">
    </div>
    <div class="ms-auto d-flex gap-2">
      <select class="form-select form-select-sm" style="width:auto">
        <option>All statuses</option><option>Paid</option><option>Pending</option>
        <option>Shipped</option><option>Refunded</option>
      </select>
      <button class="btn btn-light-2 btn-sm"><i class="bi bi-funnel me-1"></i> Filters</button>
      <button class="btn btn-light-2 btn-sm"><i class="bi bi-download me-1"></i> Export</button>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table-x">
      <thead>
        <tr>
          <th style="width:36px"><input class="form-check-input m-0" type="checkbox"></th>
          <th>Order</th><th>Customer</th><th>Date</th><th>Status</th>
          <th>Items</th><th class="text-end">Total</th><th style="width:48px"></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($orders as $order): ?>
        <tr>
          <td><input class="form-check-input m-0" type="checkbox"></td>
          <td class="mono cell-strong">#<?= h($order->reference) ?></td>
          <td>
            <div class="user-cell">
              <div class="avatar avatar-sm"><?= h($order->customer_initials) ?></div>
              <?= h($order->customer_name) ?>
            </div>
          </td>
          <td class="text-muted-2"><?= h($order->created->format('M j, Y')) ?></td>
          <td>
            <span class="badge-soft <?= h($badgeClass[$order->status] ?? 'gray') ?>">
              <?= h(ucfirst($order->status)) ?>
            </span>
          </td>
          <td><?= h($order->item_count) ?></td>
          <td class="text-end mono cell-strong">$<?= h(number_format((float)$order->total, 2)) ?></td>
          <td><button class="btn-icon btn-sm" style="width:30px;height:30px;font-size:15px"><i class="bi bi-three-dots"></i></button></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <!-- Footer / pagination -->
  <?php
  $this->Paginator->setTemplates([
    'prevActive'     => '<li class="page-item"><a class="page-link" rel="prev" href="{{url}}">{{text}}</a></li>',
    'prevDisabled'   => '<li class="page-item disabled"><span class="page-link">{{text}}</span></li>',
    'nextActive'     => '<li class="page-item"><a class="page-link" rel="next" href="{{url}}">{{text}}</a></li>',
    'nextDisabled'   => '<li class="page-item disabled"><span class="page-link">{{text}}</span></li>',
    'numberActive'   => '<li class="page-item active"><a class="page-link" href="{{url}}">{{text}}</a></li>',
    'numberTemplate' => '<li class="page-item"><a class="page-link" href="{{url}}">{{text}}</a></li>',
  ]);
  ?>
  <div class="card-header border-top" style="border-bottom:none">
    <span class="text-muted-2" style="font-size:13px">
      Showing <strong><?= $this->Paginator->counter('{{start}}–{{end}}') ?></strong>
      of <strong><?= $this->Paginator->counter('{{count}}') ?></strong> orders
    </span>
    <nav class="ms-auto">
      <ul class="pagination pagination-sm mb-0">
        <?= $this->Paginator->prev('<i class="bi bi-chevron-left"></i>', ['escape' => false]) ?>
        <?= $this->Paginator->numbers() ?>
        <?= $this->Paginator->next('<i class="bi bi-chevron-right"></i>', ['escape' => false]) ?>
      </ul>
    </nav>
  </div>
</div>
