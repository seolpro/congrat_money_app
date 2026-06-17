<?php require_once __DIR__ . '/lib/auth.php'; ?>
<!doctype html>
<html lang="ko">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h(APP_NAME) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg glass-nav sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">💐 <?= h(APP_NAME) ?></a>
    <?php if (is_login()): ?>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="spent.php">지출 경조사</a></li>
        <li class="nav-item"><a class="nav-link" href="received.php">받은 경조금</a></li>
        <li class="nav-item"><a class="nav-link" href="upload_received.php">받은 내역 업로드</a></li>
        <li class="nav-item"><a class="nav-link" href="reports.php">통계</a></li>
      </ul>
      <a class="btn btn-outline-secondary btn-sm btn-rounded" href="logout.php">로그아웃</a>
    </div>
    <?php endif; ?>
  </div>
</nav>
<main class="container py-4">
