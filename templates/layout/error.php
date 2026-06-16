<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $this->fetch('title') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <?= $this->Html->css('app') ?>
</head>
<body style="background:var(--bg);display:flex;align-items:center;justify-content:center;min-height:100vh">
  <div class="text-center" style="max-width:480px;padding:2rem">
    <?= $this->fetch('content') ?>
    <a href="javascript:history.back()" class="btn btn-light-2 mt-3">
      <i class="bi bi-arrow-left me-1"></i> Go back
    </a>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
