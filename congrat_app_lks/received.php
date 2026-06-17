<?php
require_once __DIR__ . '/lib/auth.php';
require_login();
$pdo = db();
$csrf = csrf_token();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $stmt = $pdo->prepare("INSERT INTO cong2_received(target_name,event_type,event_date,event_content,payer_name,relation_label,amount,paid_at,method,memo) VALUES(?,?,?,?,?,?,?,?,?,?)");
    $stmt->execute([
        trim($_POST['target_name'] ?? ''),
        trim($_POST['event_type'] ?? ''),
        ($_POST['event_date'] ?? '') ?: null,
        trim($_POST['event_content'] ?? ''),
        trim($_POST['payer_name'] ?? ''),
        trim($_POST['relation_label'] ?? ''),
        int_amount($_POST['amount'] ?? '0'),
        ($_POST['paid_at'] ?? '') ?: null,
        trim($_POST['method'] ?? ''),
        trim($_POST['memo'] ?? ''),
    ]);
    header('Location: received.php');
    exit;
}
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM cong2_received WHERE id=?")->execute([(int)$_GET['delete']]);
    header('Location: received.php');
    exit;
}

$q=trim($_GET['q'] ?? '');
$params=[]; $where='';
if($q!==''){
    $where="WHERE target_name LIKE ? OR event_content LIKE ? OR payer_name LIKE ? OR relation_label LIKE ? OR memo LIKE ?";
    $params=["%$q%","%$q%","%$q%","%$q%","%$q%"];
}
$stmt=$pdo->prepare("SELECT * FROM cong2_received $where ORDER BY COALESCE(paid_at,event_date,created_at) DESC,id DESC LIMIT 700");
$stmt->execute($params);
$rows=$stmt->fetchAll();

include __DIR__ . '/header.php';
?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
  <div>
    <h2 class="fw-bold mb-1">받은 경조금 내역</h2>
    <p class="text-muted mb-0">받은 경조금은 지출 경조사와 분리하여 별도 관리합니다.</p>
  </div>
  <div class="d-flex gap-2">
    <a href="upload_received.php" class="btn btn-success btn-rounded">일괄 업로드</a>
    <a href="export_csv.php?type=received" class="btn btn-outline-success btn-rounded">CSV 다운로드</a>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-4">
    <div class="card app-card p-4">
      <h5 class="fw-bold">받은 경조금 등록</h5>
      <form method="post" class="mt-3">
        <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
        <label class="form-label">내 경조대상 *</label>
        <input name="target_name" class="form-control mb-2" required placeholder="예: 본인, 가족명, 행사대상">
        <label class="form-label">경조구분 *</label>
        <select name="event_type" class="form-select mb-2">
          <?php foreach(['결혼','부의','출산','돌잔치','입원/위로','개업/승진','기타'] as $v): ?><option><?= h($v) ?></option><?php endforeach; ?>
        </select>
        <label class="form-label">경조일자</label>
        <input type="date" name="event_date" class="form-control mb-2">
        <label class="form-label">경조내용 *</label>
        <input name="event_content" class="form-control mb-2" required placeholder="예: 자녀 결혼식, 부친상">
        <label class="form-label">보낸 사람 *</label>
        <input name="payer_name" class="form-control mb-2" required>
        <label class="form-label">관계</label>
        <input name="relation_label" class="form-control mb-2">
        <label class="form-label">받은 경조금 *</label>
        <input name="amount" class="form-control mb-2" inputmode="numeric" required>
        <label class="form-label">받은 일자</label>
        <input type="date" name="paid_at" class="form-control mb-2" value="<?= h(date('Y-m-d')) ?>">
        <label class="form-label">수단</label>
        <select name="method" class="form-select mb-2"><option>계좌</option><option>현금</option><option>기타</option></select>
        <label class="form-label">기타메모</label>
        <textarea name="memo" class="form-control mb-3" rows="3"></textarea>
        <button class="btn btn-primary w-100 btn-rounded">등록</button>
      </form>
    </div>
  </div>
  <div class="col-lg-8">
    <div class="card app-card">
      <div class="card-header bg-white border-0 p-4">
        <div class="d-flex justify-content-between gap-2 flex-wrap">
          <h5 class="fw-bold mb-0">받은 경조금 목록</h5>
          <form class="d-flex gap-2">
            <input name="q" class="form-control form-control-sm" placeholder="대상/보낸사람/내용 검색" value="<?= h($q) ?>">
            <button class="btn btn-sm btn-outline-secondary btn-rounded">검색</button>
          </form>
        </div>
      </div>
      <div class="table-responsive">
      <table class="table align-middle">
        <thead><tr><th>받은일자</th><th>내 경조대상</th><th>보낸 사람</th><th>경조내용</th><th class="text-end">금액</th><th></th></tr></thead>
        <tbody>
        <?php foreach($rows as $r): ?>
        <tr>
          <td><?= h(ymd($r['paid_at'])) ?></td>
          <td><b><?= h($r['target_name']) ?></b><br><span class="badge badge-soft"><?= h($r['event_type']) ?></span></td>
          <td><?= h($r['payer_name']) ?><br><small class="text-muted"><?= h($r['relation_label']) ?></small></td>
          <td><?= h($r['event_content']) ?><br><small class="text-muted"><?= h($r['memo']) ?></small></td>
          <td class="text-end amount text-primary"><?= money($r['amount']) ?></td>
          <td class="text-nowrap">
            <a class="btn btn-sm btn-outline-danger btn-rounded" onclick="return confirm('삭제할까요?')" href="received.php?delete=<?= (int)$r['id'] ?>">삭제</a>
          </td>
        </tr>
        <?php endforeach; if(!$rows): ?><tr><td colspan="6" class="text-center text-muted py-4">자료가 없습니다.</td></tr><?php endif; ?>
        </tbody>
      </table>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/footer.php'; ?>
