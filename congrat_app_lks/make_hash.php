<?php
declare(strict_types=1);

$password = $_POST['password'] ?? '';
$hash = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $password !== '') {
    $hash = password_hash($password, PASSWORD_DEFAULT);
}
?>
<!doctype html>
<html lang="ko">
<head>
  <meta charset="utf-8">
  <title>비밀번호 HASH 생성기</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body{font-family:Arial,"Noto Sans KR",sans-serif;padding:30px;background:#f8fafc}
    .box{max-width:760px;margin:auto;background:white;padding:24px;border-radius:18px;box-shadow:0 14px 36px rgba(15,23,42,.10)}
    input,textarea,button{width:100%;padding:13px;margin-top:10px;font-size:16px;box-sizing:border-box}
    textarea{height:120px}
    button{background:#2563eb;color:white;border:0;border-radius:999px;cursor:pointer;font-weight:700}
    .warn{background:#fff7ed;border:1px solid #fed7aa;border-radius:12px;padding:12px;margin-top:16px;color:#9a3412}
  </style>
</head>
<body>
<div class="box">
  <h2>🔐 비밀번호 HASH 생성기</h2>
  <p>config.php의 ADMIN_PASSWORD_HASH에 넣을 값을 생성합니다.</p>
  <form method="post">
    <label>사용할 관리자 비밀번호</label>
    <input type="text" name="password" required placeholder="예: Ajou@2026!">
    <button type="submit">HASH 생성</button>
  </form>

  <?php if ($hash): ?>
    <h3>생성된 HASH</h3>
    <textarea readonly onclick="this.select();"><?= htmlspecialchars($hash, ENT_QUOTES, 'UTF-8') ?></textarea>

    <h3>config.php 입력 예시</h3>
    <textarea readonly onclick="this.select();">const ADMIN_PASSWORD_HASH = '<?= htmlspecialchars($hash, ENT_QUOTES, 'UTF-8') ?>';</textarea>
  <?php endif; ?>

  <div class="warn">운영 전 HASH 생성 후 이 파일(make_hash.php)은 반드시 서버에서 삭제하세요.</div>
</div>
</body>
</html>
