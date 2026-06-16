<?php
$currentController = $this->request->getParam('controller');

$navItems = [
    ['section' => 'Overview'],
    ['label' => 'Dashboard',  'icon' => 'bi-grid-1x2',    'controller' => 'Dashboard', 'action' => 'index'],
    ['label' => 'Orders',     'icon' => 'bi-table',        'controller' => 'Orders',    'action' => 'index', 'badge' => '24'],
    ['label' => 'Analytics',  'icon' => 'bi-bar-chart',    'url' => '#'],
    ['label' => 'Revenue',    'icon' => 'bi-wallet2',       'url' => '#'],
    ['section' => 'Manage'],
    ['label' => 'Customers',  'icon' => 'bi-people',        'url' => '#'],
    ['label' => 'Products',   'icon' => 'bi-box-seam',      'controller' => 'Products',  'action' => 'index'],
    ['section' => 'Account'],
    ['label' => 'Profile',    'icon' => 'bi-person-circle', 'controller' => 'Profile',   'action' => 'index'],
    ['label' => 'Settings',   'icon' => 'bi-gear',          'url' => '#'],
    ['label' => 'Sign out',   'icon' => 'bi-box-arrow-right','controller' => 'Users',    'action' => 'logout'],
];
?>
<aside class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <div class="brand-mark">N</div>
    <div class="brand-name">Nexus<span>.</span></div>
  </div>
  <nav class="sidebar-nav">
    <?php foreach ($navItems as $item): ?>
      <?php if (isset($item['section'])): ?>
        <div class="nav-section"><?= h($item['section']) ?></div>
      <?php else: ?>
        <?php
          // Active if controller matches (covers all actions on that controller)
          $isActive = isset($item['controller']) && $item['controller'] === $currentController;

          $url = isset($item['controller'])
            ? ['controller' => $item['controller'], 'action' => $item['action']]
            : ($item['url'] ?? '#');

          $cssClass = 'nav-link-item' . ($isActive ? ' active' : '');

          $inner = '<i class="bi ' . h($item['icon']) . '"></i> ' . h($item['label']);
          if (isset($item['badge'])) {
              $inner .= ' <span class="badge-soft brand">' . h($item['badge']) . '</span>';
          }
        ?>
        <?= $this->Html->link($inner, $url, ['class' => $cssClass, 'escape' => false]) ?>
      <?php endif; ?>
    <?php endforeach; ?>
  </nav>
</aside>
