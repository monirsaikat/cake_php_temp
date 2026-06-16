<?php $this->assign('title', 'Sign in · Nexus Admin'); ?>
<div class="auth-wrap">
  <div class="auth-card">
    <div class="d-flex align-items-center gap-2 mb-4">
      <div class="brand-mark">N</div>
      <div class="brand-name">Nexus<span>.</span></div>
    </div>

    <h1 style="font-size:1.4rem;margin:0 0 .35rem">Welcome back</h1>
    <p class="text-muted-2 mb-4" style="font-size:13.5px">Sign in to your account to continue.</p>

    <?php if (!empty($loginError)): ?>
    <div class="alert alert-danger d-flex align-items-center gap-2 mb-3" style="border-radius:var(--radius-sm);font-size:13.5px;padding:.7rem 1rem;background:var(--red-tint);border:1px solid #f5c6cb;color:var(--red)">
      <i class="bi bi-exclamation-circle-fill"></i>
      <?= h($loginError) ?>
    </div>
    <?php endif; ?>

    <form method="POST" action="<?= $this->Url->build(['controller' => 'Users', 'action' => 'login']) ?>">
      <div class="mb-3">
        <label class="form-label">Email address</label>
        <input type="email" name="email" class="form-control" placeholder="you@company.com"
               autocomplete="email" value="<?= h($this->request->getData('email', '')) ?>">
      </div>
      <div class="mb-2">
        <div class="d-flex justify-content-between">
          <label class="form-label">Password</label>
          <a href="#" style="font-size:12.5px;color:var(--brand);font-weight:600">Forgot?</a>
        </div>
        <input type="password" name="password" class="form-control" placeholder="••••••••" autocomplete="current-password">
      </div>
      <div class="form-check mb-4">
        <input class="form-check-input" type="checkbox" id="remember" name="remember">
        <label class="form-check-label" for="remember" style="font-size:13px;color:var(--ink-soft)">Keep me signed in</label>
      </div>
      <button type="submit" class="btn btn-primary w-100 mb-3">Sign in</button>
    </form>

    <div class="position-relative text-center mb-3">
      <hr style="border-color:var(--border-2)">
      <span class="position-absolute top-50 start-50 translate-middle px-2 text-faint"
            style="background:var(--surface);font-size:12px">or continue with</span>
    </div>

    <div class="row g-2">
      <div class="col-6"><button class="btn btn-light-2 w-100"><i class="bi bi-google me-1"></i> Google</button></div>
      <div class="col-6"><button class="btn btn-light-2 w-100"><i class="bi bi-github me-1"></i> GitHub</button></div>
    </div>

    <p class="text-center text-muted-2 mt-4 mb-0" style="font-size:13px">
      <span class="text-faint" style="font-size:12px">Demo: admin@nexus.app / admin123</span>
    </p>
  </div>
</div>
