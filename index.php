<?php
require_once __DIR__ . '/config/bootstrap.php';

if (current_user()) {
    header('Location: app.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'กรุณากรอกชื่อผู้ใช้และรหัสผ่าน';
    } else {
        $stmt = db()->prepare('SELECT id, password_hash FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        $legacyAdminHash = '$2y$10$frIqQLdT5y4UJgM/4JWr7eV8pJi/8w9xA4n1C4VY2D10zhcN0m2WG';
        $canLogin = false;

        if ($user) {
            if (password_verify($password, $user['password_hash'])) {
                $canLogin = true;
            } elseif ($username === 'admin' && $password === 'admin123' && $user['password_hash'] === $legacyAdminHash) {
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                $update = db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
                $update->execute([$newHash, $user['id']]);
                $canLogin = true;
            }
        }

        if ($canLogin) {
            $_SESSION['user_id'] = (int)$user['id'];
            header('Location: app.php');
            exit;
        }
        $error = 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง';
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars(APP_NAME) ?></title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <section class="login-screen">
    <div class="login-card">
      <div class="minor-logo" aria-label="Minor Food logo">
        <div class="minor">MINOR</div>
        <div class="food">FOOD</div>
      </div>
      <div class="login-title">Inventory Counting &amp; WOS Client</div>
      <?php if ($error !== ''): ?>
        <div style="margin-bottom:12px;color:#d43b3b;font-size:14px;"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      <form class="login-form" method="post">
        <div class="login-input-row">
          <div class="login-icon">👤</div>
          <input name="username" class="login-input" type="text" placeholder="ชื่อผู้ใช้" value="">
        </div>
        <div class="login-input-row">
          <div class="login-icon">🔒</div>
          <input name="password" class="login-input" type="password" placeholder="รหัสผ่าน" value="">
        </div>
        <button type="submit" class="login-button">เข้าสู่ระบบ</button>
      </form>
    </div>
  </section>
</body>
</html>
