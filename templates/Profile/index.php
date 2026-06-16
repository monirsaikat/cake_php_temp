<?php $this->assign('title', 'Profile · Nexus Admin'); ?>
<!-- Profile header -->
<div class="card mb-3 overflow-hidden">
  <div style="height:120px;background:linear-gradient(120deg,var(--brand) 0%,#7c6cf0 55%,#a5b4fc 100%)"></div>
  <div class="card-body" style="padding-top:0">
    <div class="d-flex flex-wrap align-items-end gap-3" style="margin-top:-38px">
      <div class="avatar" style="width:84px;height:84px;font-size:30px;border-radius:18px;border:4px solid var(--surface);box-shadow:var(--shadow-sm)">TK</div>
      <div class="flex-grow-1 pb-1">
        <h1 style="font-size:1.35rem;margin:0">Tariq Khan</h1>
        <p class="text-muted-2 mb-0" style="font-size:13.5px"><i class="bi bi-geo-alt"></i> Dhaka, Bangladesh · Administrator</p>
      </div>
      <div class="d-flex gap-2 pb-1">
        <button class="btn btn-light-2 btn-sm"><i class="bi bi-share me-1"></i> Share</button>
        <button class="btn btn-primary btn-sm"><i class="bi bi-pencil me-1"></i> Edit profile</button>
      </div>
    </div>
  </div>
</div>

<div class="row g-3">
  <!-- Left: stats + about -->
  <div class="col-lg-4">
    <div class="card mb-3">
      <div class="card-body">
        <div class="row text-center g-0">
          <div class="col"><div class="stat-value" style="font-size:1.3rem">128</div><span class="stat-label">Projects</span></div>
          <div class="col border-start" style="border-color:var(--border-2)!important"><div class="stat-value" style="font-size:1.3rem">2.4k</div><span class="stat-label">Tickets</span></div>
          <div class="col border-start" style="border-color:var(--border-2)!important"><div class="stat-value" style="font-size:1.3rem">98%</div><span class="stat-label">Rating</span></div>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header"><h2 class="card-title-x">About</h2></div>
      <div class="card-body">
        <dl class="mb-0" style="font-size:13.5px">
          <dt class="text-muted-2 fw-normal">Email</dt>
          <dd class="cell-strong mb-2">tariq@nexus.app</dd>
          <dt class="text-muted-2 fw-normal">Phone</dt>
          <dd class="cell-strong mb-2 mono">+880 1700 000000</dd>
          <dt class="text-muted-2 fw-normal">Role</dt>
          <dd class="mb-2"><span class="badge-soft brand">Administrator</span></dd>
          <dt class="text-muted-2 fw-normal">Member since</dt>
          <dd class="cell-strong mb-0">March 2023</dd>
        </dl>
      </div>
    </div>
  </div>

  <!-- Right: tabs + settings -->
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header p-0" style="padding:0!important">
        <ul class="nav-tabs-x w-100">
          <li><a class="active" data-bs-toggle="tab" href="#tab-general">General</a></li>
          <li><a data-bs-toggle="tab" href="#tab-security">Security</a></li>
          <li><a data-bs-toggle="tab" href="#tab-notify">Notifications</a></li>
        </ul>
      </div>
      <div class="card-body">
        <div class="tab-content">
          <!-- General -->
          <div class="tab-pane fade show active" id="tab-general">
            <div class="row g-3">
              <div class="col-md-6"><label class="form-label">First name</label><input class="form-control" value="Tariq"></div>
              <div class="col-md-6"><label class="form-label">Last name</label><input class="form-control" value="Khan"></div>
              <div class="col-md-6"><label class="form-label">Email</label><input class="form-control" type="email" value="tariq@nexus.app"></div>
              <div class="col-md-6"><label class="form-label">Phone</label><input class="form-control mono" value="+880 1700 000000"></div>
              <div class="col-12"><label class="form-label">Bio</label><textarea class="form-control" rows="3">Building and supporting Laravel platforms. Coffee, clean code, and shipping fast.</textarea></div>
            </div>
            <div class="d-flex justify-content-end gap-2 mt-3">
              <button class="btn btn-light-2">Cancel</button>
              <button class="btn btn-primary">Save changes</button>
            </div>
          </div>
          <!-- Security -->
          <div class="tab-pane fade" id="tab-security">
            <div class="row g-3">
              <div class="col-12"><label class="form-label">Current password</label><input class="form-control" type="password" placeholder="••••••••"></div>
              <div class="col-md-6"><label class="form-label">New password</label><input class="form-control" type="password"></div>
              <div class="col-md-6"><label class="form-label">Confirm password</label><input class="form-control" type="password"></div>
            </div>
            <div class="form-check form-switch mt-3">
              <input class="form-check-input" type="checkbox" id="2fa" checked>
              <label class="form-check-label" for="2fa">Two-factor authentication enabled</label>
            </div>
            <div class="d-flex justify-content-end gap-2 mt-3">
              <button class="btn btn-primary">Update password</button>
            </div>
          </div>
          <!-- Notifications -->
          <div class="tab-pane fade" id="tab-notify">
            <div class="d-flex justify-content-between align-items-center py-2 border-bottom" style="border-color:var(--border-2)!important">
              <div><div class="cell-strong">Email notifications</div><div class="form-text">News, updates, and order alerts</div></div>
              <div class="form-check form-switch m-0"><input class="form-check-input" type="checkbox" checked></div>
            </div>
            <div class="d-flex justify-content-between align-items-center py-2 border-bottom" style="border-color:var(--border-2)!important">
              <div><div class="cell-strong">Push notifications</div><div class="form-text">Real-time alerts on your devices</div></div>
              <div class="form-check form-switch m-0"><input class="form-check-input" type="checkbox"></div>
            </div>
            <div class="d-flex justify-content-between align-items-center py-2">
              <div><div class="cell-strong">Weekly summary</div><div class="form-text">A digest of activity every Monday</div></div>
              <div class="form-check form-switch m-0"><input class="form-check-input" type="checkbox" checked></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
