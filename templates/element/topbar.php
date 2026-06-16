<header class="topbar">
  <button class="btn-icon menu-toggle" id="menuToggle" aria-label="Open menu"><i class="bi bi-list"></i></button>
  <div class="topbar-search">
    <i class="bi bi-search"></i>
    <input type="search" placeholder="Search anything…">
  </div>
  <div class="ms-auto d-flex align-items-center gap-2">
    <button class="btn-icon" aria-label="Notifications"><i class="bi bi-bell"></i><span class="dot"></span></button>
    <button class="btn-icon" aria-label="Messages"><i class="bi bi-chat-dots"></i></button>
    <div class="dropdown">
      <a href="#" class="d-flex align-items-center gap-2 text-decoration-none" data-bs-toggle="dropdown">
        <div class="avatar">TK</div>
        <div class="d-none d-md-block lh-1">
          <div class="fw-semibold" style="color:var(--ink);font-size:13px">Tariq Khan</div>
          <div class="text-faint" style="font-size:11.5px">Administrator</div>
        </div>
        <i class="bi bi-chevron-down text-faint d-none d-md-inline" style="font-size:12px"></i>
      </a>
      <ul class="dropdown-menu dropdown-menu-end">
        <li><?= $this->Html->link('<i class="bi bi-person"></i> My profile', ['controller' => 'Profile', 'action' => 'index'], ['class' => 'dropdown-item', 'escape' => false]) ?></li>
        <li><a class="dropdown-item" href="#"><i class="bi bi-gear"></i> Settings</a></li>
        <li><hr class="dropdown-divider"></li>
        <li><?= $this->Html->link('<i class="bi bi-box-arrow-right"></i> Sign out', ['controller' => 'Users', 'action' => 'logout'], ['class' => 'dropdown-item', 'escape' => false]) ?></li>
      </ul>
    </div>
  </div>
</header>
