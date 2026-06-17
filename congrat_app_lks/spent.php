아래 코드로 `spent.php` 전체를 그대로 교체하세요.

```php
<?php
require_once __DIR__ . '/lib/auth.php';
require_login();

$pdo = db();
$csrf = csrf_token();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $stmt = $pdo->prepare("
        INSERT INTO cong2_spent
        (recipient_name, event_type, event_date, event_content, relation_label, amount, method, memo)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        trim($_POST['recipient_name'] ?? ''),
        trim($_POST['event_type'] ?? ''),
        ($_POST['event_date'] ?? '') ?: null,
        trim($_POST['event_content'] ?? ''),
        trim($_POST['relation_label'] ?? ''),
        int_amount($_POST['amount'] ?? '0'),
        trim($_POST['method'] ?? ''),
        trim($_POST['memo'] ?? ''),
    ]);

    header('Location: spent.php');
    exit;
}

if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM cong2_spent WHERE id=?")
        ->execute([(int)$_GET['delete']]);

    header('Location: spent.php');
    exit;
}

$q = trim($_GET['q'] ?? '');
$params = [];
$where = '';

if ($q !== '') {
    $where = "
        WHERE recipient_name LIKE ?
           OR event_type LIKE ?
           OR event_content LIKE ?
           OR relation_label LIKE ?
           OR memo LIKE ?
    ";
    $params = ["%$q%", "%$q%", "%$q%", "%$q%", "%$q%"];
}

$stmt = $pdo->prepare("
    SELECT *
    FROM cong2_spent
    $where
    ORDER BY COALESCE(event_date, created_at) DESC, id DESC
    LIMIT 700
");
$stmt->execute($params);
$rows = $stmt->fetchAll();

include __DIR__ . '/header.php';
?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
  <div>
    <h2 class="fw-bold mb-1">지출 경조사</h2>
    <p class="text-muted mb-0">우선 관리 대상입니다. 실제 지출한 경조사를 건별로 등록합니다.</p>
  </div>
  <a href="export_csv.php?type=spent" class="btn btn-outline-success btn-rounded">CSV 다운로드</a>
</div>

<div class="row g-4">
  <div class="col-lg-4">
    <div class="card app-card p-4">
      <h5 class="fw-bold">지출 경조사 등록</h5>

      <form method="post" class="mt-3">
        <input type="hidden" name="csrf" value="<?= h($csrf) ?>">

        <label class="form-label">경조대상 *</label>
        <input name="recipient_name" class="form-control mb-2" required placeholder="예: 홍길동">

        <label class="form-label">경조구분 *</label>
        <select name="event_type" class="form-select mb-2">
          <?php foreach(['결혼','부의','출산','돌잔치','입원/위로','개업/승진','기타'] as $v): ?>
            <option><?= h($v) ?></option>
          <?php endforeach; ?>
        </select>

        <label class="form-label">경조일자</label>
        <input type="date" name="event_date" class="form-control mb-2" value="<?= h(date('Y-m-d')) ?>">

        <label class="form-label">경조내용 *</label>
        <input name="event_content" class="form-control mb-2" required placeholder="예: 자녀 결혼식, 모친상">

        <label class="form-label">관계</label>
        <input name="relation_label" class="form-control mb-2" placeholder="예: 직원, 거래처, 조합원">

        <label class="form-label fw-bold">지출경조금 *</label>

        <div class="btn-group w-100 mb-2" role="group">
          <input type="radio" class="btn-check" name="preset" id="amt50" value="50000">
          <label class="btn btn-outline-primary" for="amt50">5만원</label>

          <input type="radio" class="btn-check" name="preset" id="amt100" value="100000">
          <label class="btn btn-outline-primary" for="amt100">10만원</label>

          <input type="radio" class="btn-check" name="preset" id="amt150" value="150000">
          <label class="btn btn-outline-primary" for="amt150">15만원</label>

          <input type="radio" class="btn-check" name="preset" id="amt200" value="200000">
          <label class="btn btn-outline-primary" for="amt200">20만원</label>

          <input type="radio" class="btn-check" name="preset" id="amtCustom" value="">
          <label class="btn btn-outline-secondary" for="amtCustom">기타</label>
        </div>

        <input
          type="text"
          class="form-control mb-2"
          id="amount"
          name="amount"
          required
          placeholder="금액을 선택하거나 직접 입력">

        <label class="form-label">지급수단</label>
        <select name="method" class="form-select mb-2">
          <option>계좌</option>
          <option>현금</option>
          <option>기타</option>
        </select>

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
          <h5 class="fw-bold mb-0">지출 경조사 목록</h5>

          <form class="d-flex gap-2">
            <input name="q" class="form-control form-control-sm" placeholder="대상/내용/관계 검색" value="<?= h($q) ?>">
            <button class="btn btn-sm btn-outline-secondary btn-rounded">검색</button>
          </form>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table align-middle">
          <thead>
            <tr>
              <th>일자</th>
              <th>경조대상</th>
              <th>경조내용</th>
              <th>관계</th>
              <th class="text-end">금액</th>
              <th></th>
            </tr>
          </thead>

          <tbody>
          <?php foreach($rows as $r): ?>
            <tr>
              <td><?= h(ymd($r['event_date'])) ?></td>

              <td>
                <b><?= h($r['recipient_name']) ?></b><br>
                <span class="badge badge-soft"><?= h($r['event_type']) ?></span>
              </td>

              <td>
                <?= h($r['event_content']) ?><br>
                <small class="text-muted"><?= h($r['memo']) ?></small>
              </td>

              <td><?= h($r['relation_label']) ?></td>

              <td class="text-end amount text-danger">
                <?= money($r['amount']) ?>
              </td>

              <td class="text-nowrap">
                <a
                  class="btn btn-sm btn-outline-danger btn-rounded"
                  onclick="return confirm('삭제할까요?')"
                  href="spent.php?delete=<?= (int)$r['id'] ?>">
                  삭제
                </a>
              </td>
            </tr>
          <?php endforeach; ?>

          <?php if(!$rows): ?>
            <tr>
              <td colspan="6" class="text-center text-muted py-4">자료가 없습니다.</td>
            </tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const amountInput = document.getElementById('amount');
  const customRadio = document.getElementById('amtCustom');
  const presetRadios = document.querySelectorAll('input[name="preset"]');

  presetRadios.forEach(function (radio) {
    radio.addEventListener('change', function () {
      if (this.value !== '') {
        amountInput.value = Number(this.value).toLocaleString('ko-KR');
        amountInput.readOnly = true;
      } else {
        amountInput.value = '';
        amountInput.readOnly = false;
        amountInput.focus();
      }
    });
  });

  amountInput.addEventListener('input', function () {
    let num = this.value.replace(/[^0-9]/g, '');

    if (num) {
      this.value = Number(num).toLocaleString('ko-KR');
    } else {
      this.value = '';
    }
  });

  document.querySelector('form[method="post"]').addEventListener('submit', function () {
    amountInput.value = amountInput.value.replace(/[^0-9]/g, '');
  });
});
</script>

<?php include __DIR__ . '/footer.php'; ?>

