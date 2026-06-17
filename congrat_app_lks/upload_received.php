<?php
require_once __DIR__ . '/lib/auth.php';
require_login();
$pdo = db();
$csrf = csrf_token();
$msg=''; $err='';

function normalize_row(array $row): array {
    $out = [];
    foreach ($row as $k=>$v) {
        if (!mb_check_encoding($v, 'UTF-8')) $v = mb_convert_encoding($v, 'UTF-8', 'CP949,EUC-KR,UTF-8');
        $out[$k] = trim((string)$v);
    }
    return $out;
}
function col(array $map, array $row, string $name): string {
    $idx = $map[$name] ?? null;
    return $idx === null ? '' : trim((string)($row[$idx] ?? ''));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (empty($_FILES['csv']['tmp_name'])) {
        $err = 'CSV 파일을 선택해 주세요.';
    } else {
        $fp = fopen($_FILES['csv']['tmp_name'], 'r');
        $header = fgetcsv($fp);
        if (!$header) {
            $err = 'CSV 헤더를 읽을 수 없습니다.';
        } else {
            $header = normalize_row($header);
            if (isset($header[0])) $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]);
            $map = [];
            foreach ($header as $i=>$name) $map[$name] = $i;

            foreach (['경조대상','경조내용','보낸사람','경조금'] as $r) {
                if (!array_key_exists($r, $map)) $err = "필수 컬럼이 없습니다: {$r}";
            }

            $count=0;
            if (!$err) {
                $pdo->beginTransaction();
                try {
                    while (($row = fgetcsv($fp)) !== false) {
                        $row = normalize_row($row);
                        $target = col($map,$row,'경조대상');
                        $content = col($map,$row,'경조내용');
                        $payer = col($map,$row,'보낸사람');
                        $amount = int_amount(col($map,$row,'경조금'));
                        if ($target==='' || $content==='' || $payer==='' || $amount<=0) continue;

                        $stmt = $pdo->prepare("INSERT INTO cong2_received(target_name,event_type,event_date,event_content,payer_name,relation_label,amount,paid_at,method,memo) VALUES(?,?,?,?,?,?,?,?,?,?)");
                        $stmt->execute([
                            $target,
                            col($map,$row,'경조구분') ?: '기타',
                            col($map,$row,'경조일자') ?: null,
                            $content,
                            $payer,
                            col($map,$row,'관계'),
                            $amount,
                            col($map,$row,'받은일자') ?: null,
                            '업로드',
                            col($map,$row,'기타메모')
                        ]);
                        $count++;
                    }
                    $pdo->commit();
                    $msg = "{$count}건을 업로드했습니다.";
                } catch (Throwable $e) {
                    $pdo->rollBack();
                    $err = '업로드 중 오류: '.$e->getMessage();
                }
            }
        }
    }
}
include __DIR__ . '/header.php';
?>
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="card app-card p-4">
      <h3 class="fw-bold">받은 경조금 일괄 업로드</h3>
      <p class="text-muted">엑셀에서 CSV로 저장한 파일을 업로드하면 받은 경조금 내역이 한 번에 등록됩니다.</p>
      <?php if($msg): ?><div class="alert alert-success"><?= h($msg) ?></div><?php endif; ?>
      <?php if($err): ?><div class="alert alert-danger"><?= h($err) ?></div><?php endif; ?>
      <div class="alert alert-light border">
        <b>필수 컬럼</b>: 경조대상, 경조내용, 보낸사람, 경조금<br>
        <b>선택 컬럼</b>: 경조구분, 경조일자, 관계, 받은일자, 기타메모
      </div>
      <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
        <input type="file" name="csv" class="form-control form-control-lg" accept=".csv" required>
        <div class="d-flex gap-2 mt-3">
          <button class="btn btn-success btn-rounded">업로드 실행</button>
          <a class="btn btn-outline-primary btn-rounded" href="templates/received_upload_template.csv" download>양식 다운로드</a>
        </div>
      </form>
    </div>
  </div>
</div>
<?php include __DIR__ . '/footer.php'; ?>
