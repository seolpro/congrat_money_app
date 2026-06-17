<?php
require_once __DIR__ . '/lib/auth.php';
require_login();

$pdo = db();
$receivedSum = (int)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM cong2_received")->fetchColumn();
$spentSum = (int)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM cong2_spent")->fetchColumn();
$receivedCount = (int)$pdo->query("SELECT COUNT(*) FROM cong2_received")->fetchColumn();
$spentCount = (int)$pdo->query("SELECT COUNT(*) FROM cong2_spent")->fetchColumn();
$balance = $receivedSum - $spentSum;

include __DIR__ . '/header.php';
?>
<div class="hero mb-4">
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
    <div>
      <div class="opacity-75 mb-1"><?= h(ORG_NAME) ?></div>
      <h2 class="fw-bold mb-2">경조사 수불관리</h2>
      <p class="mb-0 opacity-75">지출한 경조사를 우선 등록하고, 받은 경조금은 별도 화면에서 관리합니다.</p>
    </div>
    <a href="spent.php" class="btn btn-light btn-lg btn-rounded fw-bold">+ 지출 경조사 등록</a>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-3"><div class="card stat-card p-3"><div class="text-muted">지출 건수</div><div class="h3 fw-bold"><?= number_format($spentCount) ?>건</div></div></div>
  <div class="col-md-3"><div class="card stat-card p-3"><div class="text-muted">지출 경조금</div><div class="h3 fw-bold text-danger"><?= money($spentSum) ?></div></div></div>
  <div class="col-md-3"><div class="card stat-card p-3"><div class="text-muted">받은 건수</div><div class="h3 fw-bold"><?= number_format($receivedCount) ?>건</div></div></div>
  <div class="col-md-3"><div class="card stat-card p-3"><div class="text-muted">수지 차액</div><div class="h3 fw-bold <?= $balance>=0?'text-success':'text-danger' ?>"><?= money($balance) ?></div></div></div>
</div>

<div class="row g-4">
  <div class="col-md-6 col-lg-3">
    <a class="card app-card p-4 quick-card" href="spent.php">
      <div class="display-6 mb-2">💸</div>
      <h5 class="fw-bold">지출 경조사</h5>
      <p class="text-muted mb-0">건별 등록, 조회, 삭제</p>
    </a>
  </div>
  <div class="col-md-6 col-lg-3">
    <a class="card app-card p-4 quick-card" href="received.php">
      <div class="display-6 mb-2">💰</div>
      <h5 class="fw-bold">받은 경조금</h5>
      <p class="text-muted mb-0">별도 화면에서 관리</p>
    </a>
  </div>
  <div class="col-md-6 col-lg-3">
    <a class="card app-card p-4 quick-card" href="upload_received.php">
      <div class="display-6 mb-2">📤</div>
      <h5 class="fw-bold">일괄 업로드</h5>
      <p class="text-muted mb-0">받은 내역 CSV 등록</p>
    </a>
  </div>
  <div class="col-md-6 col-lg-3">
    <a class="card app-card p-4 quick-card" href="reports.php">
      <div class="display-6 mb-2">📊</div>
      <h5 class="fw-bold">통계/분석</h5>
      <p class="text-muted mb-0">월별 수입·지출</p>
    </a>
  </div>
</div>
<?php include __DIR__ . '/footer.php'; ?>
