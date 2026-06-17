<?php
require_once __DIR__ . '/lib/auth.php';
require_login();
$pdo = db();

$monthly = $pdo->query("
SELECT ym, SUM(received) AS received, SUM(spent) AS spent
FROM (
 SELECT DATE_FORMAT(paid_at,'%Y-%m') ym, SUM(amount) received, 0 spent FROM cong2_received WHERE paid_at IS NOT NULL GROUP BY ym
 UNION ALL
 SELECT DATE_FORMAT(event_date,'%Y-%m') ym, 0 received, SUM(amount) spent FROM cong2_spent WHERE event_date IS NOT NULL GROUP BY ym
) x WHERE ym IS NOT NULL GROUP BY ym ORDER BY ym DESC LIMIT 24
")->fetchAll();

$spentTypes = $pdo->query("SELECT event_type, COUNT(*) cnt, COALESCE(SUM(amount),0) sum_amount FROM cong2_spent GROUP BY event_type ORDER BY sum_amount DESC")->fetchAll();
$receivedTypes = $pdo->query("SELECT event_type, COUNT(*) cnt, COALESCE(SUM(amount),0) sum_amount FROM cong2_received GROUP BY event_type ORDER BY sum_amount DESC")->fetchAll();

include __DIR__ . '/header.php';
?>
<div class="card app-card p-4 mb-4">
  <div class="d-flex justify-content-between flex-wrap gap-2">
    <div>
      <h3 class="fw-bold">통계/분석</h3>
      <p class="text-muted mb-0">지출과 받은 내역을 분리하여 분석합니다.</p>
    </div>
    <div>
      <a href="export_csv.php?type=spent" class="btn btn-outline-success btn-rounded">지출 CSV</a>
      <a href="export_csv.php?type=received" class="btn btn-outline-success btn-rounded">받은 CSV</a>
    </div>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-7">
    <div class="card app-card">
      <div class="card-header bg-white border-0 p-4"><h5 class="fw-bold mb-0">월별 수입·지출</h5></div>
      <div class="table-responsive">
      <table class="table align-middle">
        <thead><tr><th>월</th><th class="text-end">받은 경조금</th><th class="text-end">지출 경조금</th><th class="text-end">차액</th></tr></thead>
        <tbody>
        <?php foreach($monthly as $m): $diff=(int)$m['received']-(int)$m['spent']; ?>
          <tr><td><?= h($m['ym']) ?></td><td class="text-end amount text-primary"><?= money($m['received']) ?></td><td class="text-end amount text-danger"><?= money($m['spent']) ?></td><td class="text-end amount <?= $diff>=0?'text-success':'text-danger' ?>"><?= money($diff) ?></td></tr>
        <?php endforeach; if(!$monthly): ?><tr><td colspan="4" class="text-center text-muted py-4">자료가 없습니다.</td></tr><?php endif; ?>
        </tbody>
      </table>
      </div>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="card app-card mb-4">
      <div class="card-header bg-white border-0 p-4"><h5 class="fw-bold mb-0">지출 구분별 현황</h5></div>
      <div class="table-responsive">
      <table class="table align-middle">
        <thead><tr><th>구분</th><th class="text-end">건수</th><th class="text-end">금액</th></tr></thead>
        <tbody>
        <?php foreach($spentTypes as $t): ?><tr><td><span class="badge badge-soft"><?= h($t['event_type']) ?></span></td><td class="text-end"><?= number_format($t['cnt']) ?></td><td class="text-end amount text-danger"><?= money($t['sum_amount']) ?></td></tr><?php endforeach; ?>
        </tbody>
      </table>
      </div>
    </div>
    <div class="card app-card">
      <div class="card-header bg-white border-0 p-4"><h5 class="fw-bold mb-0">받은 구분별 현황</h5></div>
      <div class="table-responsive">
      <table class="table align-middle">
        <thead><tr><th>구분</th><th class="text-end">건수</th><th class="text-end">금액</th></tr></thead>
        <tbody>
        <?php foreach($receivedTypes as $t): ?><tr><td><span class="badge badge-soft"><?= h($t['event_type']) ?></span></td><td class="text-end"><?= number_format($t['cnt']) ?></td><td class="text-end amount text-primary"><?= money($t['sum_amount']) ?></td></tr><?php endforeach; ?>
        </tbody>
      </table>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/footer.php'; ?>
