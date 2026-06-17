<?php
require_once __DIR__ . '/lib/auth.php';
if (is_login()) { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pw = (string)($_POST['password'] ?? '');
    if (password_verify($pw, ADMIN_PASSWORD_HASH)) {
        $_SESSION['cong_admin'] = true;
        $_SESSION['login_at'] = date('Y-m-d H:i:s');
        header('Location: index.php');
        exit;
    }
    $error = '비밀번호가 올바르지 않습니다.';
}
include __DIR__ . '/header.php';
?>
<div class="row justify-content-center align-items-center" style="min-height:70vh">
  <div class="col-md-5">
    <div class="card app-card p-4">
      <div class="card-body">
        <div class="text-center mb-4">
          <div class="display-5">💐</div>
          <h3 class="fw-bold mt-2"><?= h(APP_NAME) ?></h3>
          <p class="text-muted mb-0"><?= h(ORG_NAME) ?> 경조금 수입·지출 관리</p>
        </div>
        <?php if ($error): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>
        <form method="post">
          <label class="form-label fw-semibold">관리자 비밀번호</label>
          <input type="password" name="password" class="form-control form-control-lg" required autofocus>
          <button class="btn btn-primary btn-lg w-100 mt-3 btn-rounded">로그인</button>
        </form>
        <p class="text-muted small mt-3 mb-0">기본 비밀번호: cu1234! · 운영 전 변경 권장</p>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/footer.php'; ?>
