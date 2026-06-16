<?php $this->assign('title', 'Dashboard · Nexus Admin'); ?>
<div class="page-head d-flex flex-wrap justify-content-between align-items-end gap-3">
  <div>
    <h1>Good morning, Tariq</h1>
    <p>Here's what's happening with your store today.</p>
  </div>
  <div class="d-flex gap-2">
    <button class="btn btn-light-2"><i class="bi bi-download me-1"></i> Export</button>
    <button class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> New report</button>
  </div>
</div>

<!-- Stat cards -->
<div class="row g-3 mb-3">
  <div class="col-sm-6 col-xl-3">
    <div class="stat">
      <div class="stat-icon t-brand"><i class="bi bi-wallet2"></i></div>
      <p class="stat-label">Total revenue</p>
      <div class="stat-value">$72,480</div>
      <span class="trend up"><i class="bi bi-arrow-up-short"></i> 12.4%</span>
      <span class="text-faint ms-1" style="font-size:12px">vs last month</span>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="stat">
      <div class="stat-icon t-green"><i class="bi bi-cart-check"></i></div>
      <p class="stat-label">Orders</p>
      <div class="stat-value">1,284</div>
      <span class="trend up"><i class="bi bi-arrow-up-short"></i> 8.1%</span>
      <span class="text-faint ms-1" style="font-size:12px">vs last month</span>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="stat">
      <div class="stat-icon t-amber"><i class="bi bi-people"></i></div>
      <p class="stat-label">New customers</p>
      <div class="stat-value">342</div>
      <span class="trend down"><i class="bi bi-arrow-down-short"></i> 3.2%</span>
      <span class="text-faint ms-1" style="font-size:12px">vs last month</span>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="stat">
      <div class="stat-icon t-sky"><i class="bi bi-graph-up-arrow"></i></div>
      <p class="stat-label">Conversion</p>
      <div class="stat-value">3.18%</div>
      <span class="trend up"><i class="bi bi-arrow-up-short"></i> 1.1%</span>
      <span class="text-faint ms-1" style="font-size:12px">vs last month</span>
    </div>
  </div>
</div>

<!-- Charts -->
<div class="row g-3 mb-3">
  <div class="col-xl-8">
    <div class="card h-100">
      <div class="card-header">
        <h2 class="card-title-x">Revenue overview</h2>
        <div class="ms-auto">
          <select class="form-select form-select-sm" style="width:auto">
            <option>Last 12 months</option>
            <option>Last 6 months</option>
            <option>Last 30 days</option>
          </select>
        </div>
      </div>
      <div class="card-body">
        <div style="height:280px"><canvas id="revenueChart"></canvas></div>
      </div>
    </div>
  </div>
  <div class="col-xl-4">
    <div class="card h-100">
      <div class="card-header"><h2 class="card-title-x">Traffic sources</h2></div>
      <div class="card-body d-flex align-items-center justify-content-center">
        <div style="height:280px;width:100%"><canvas id="trafficChart"></canvas></div>
      </div>
    </div>
  </div>
</div>

<!-- Table + activity -->
<div class="row g-3">
  <div class="col-xl-8">
    <div class="card h-100">
      <div class="card-header">
        <h2 class="card-title-x">Recent orders</h2>
        <?= $this->Html->link('View all', ['controller' => 'Orders', 'action' => 'index'], ['class' => 'ms-auto btn btn-light-2 btn-sm']) ?>
      </div>
      <div class="table-responsive">
        <table class="table-x">
          <thead>
            <tr><th>Order</th><th>Customer</th><th>Status</th><th class="text-end">Amount</th></tr>
          </thead>
          <tbody>
            <tr>
              <td class="mono cell-strong">#NX-7741</td>
              <td><div class="user-cell"><div class="avatar avatar-sm">AM</div> Amina Rahman</div></td>
              <td><span class="badge-soft green">Paid</span></td>
              <td class="text-end mono cell-strong">$248.00</td>
            </tr>
            <tr>
              <td class="mono cell-strong">#NX-7740</td>
              <td><div class="user-cell"><div class="avatar avatar-sm">JD</div> Jamie Doyle</div></td>
              <td><span class="badge-soft amber">Pending</span></td>
              <td class="text-end mono cell-strong">$89.50</td>
            </tr>
            <tr>
              <td class="mono cell-strong">#NX-7739</td>
              <td><div class="user-cell"><div class="avatar avatar-sm">SO</div> Sofia Owens</div></td>
              <td><span class="badge-soft green">Paid</span></td>
              <td class="text-end mono cell-strong">$1,320.00</td>
            </tr>
            <tr>
              <td class="mono cell-strong">#NX-7738</td>
              <td><div class="user-cell"><div class="avatar avatar-sm">RK</div> Rohan Kapoor</div></td>
              <td><span class="badge-soft red">Refunded</span></td>
              <td class="text-end mono cell-strong">$54.00</td>
            </tr>
            <tr>
              <td class="mono cell-strong">#NX-7737</td>
              <td><div class="user-cell"><div class="avatar avatar-sm">EL</div> Elena Vargas</div></td>
              <td><span class="badge-soft sky">Shipped</span></td>
              <td class="text-end mono cell-strong">$412.75</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-xl-4">
    <div class="card h-100">
      <div class="card-header"><h2 class="card-title-x">Activity</h2></div>
      <div class="card-body py-2">
        <div class="feed-item">
          <div class="feed-dot t-green"><i class="bi bi-check2"></i></div>
          <div><p><strong>Order #NX-7741</strong> was completed</p><span class="feed-time">2 minutes ago</span></div>
        </div>
        <div class="feed-item">
          <div class="feed-dot t-brand"><i class="bi bi-person-plus"></i></div>
          <div><p><strong>Amina Rahman</strong> created an account</p><span class="feed-time">18 minutes ago</span></div>
        </div>
        <div class="feed-item">
          <div class="feed-dot t-amber"><i class="bi bi-exclamation"></i></div>
          <div><p>Low stock alert on <strong>Wireless Buds</strong></p><span class="feed-time">1 hour ago</span></div>
        </div>
        <div class="feed-item">
          <div class="feed-dot t-sky"><i class="bi bi-truck"></i></div>
          <div><p><strong>Order #NX-7737</strong> shipped</p><span class="feed-time">3 hours ago</span></div>
        </div>
        <div class="feed-item">
          <div class="feed-dot t-red"><i class="bi bi-arrow-counterclockwise"></i></div>
          <div><p>Refund issued for <strong>#NX-7738</strong></p><span class="feed-time">5 hours ago</span></div>
        </div>
      </div>
    </div>
  </div>
</div>
