<?php
require 'includes/db.php';
require 'includes/auth.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';

  $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
  $stmt->execute([$email]);
  $u = $stmt->fetch();

  if ($u && password_verify($password, $u['password_hash'])) {
    $_SESSION['user_id'] = (int)$u['id'];
    $_SESSION['user_name'] = $u['name'];
    header('Location: index.php');
    exit;
  } else {
    $error = 'Неверный email или пароль';
  }
}

include 'includes/header.php';
?>

<section class="section">
  <div class="container" style="max-width:520px">
    <h1 class="h1" style="font-size:34px">Вход</h1>
    <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>

    <form class="form" method="post">
      <label><div class="note">Email</div><input class="input" type="email" name="email" required></label>
      <label><div class="note">Пароль</div><input class="input" type="password" name="password" required></label>
      <button class="btn" type="submit">Войти</button>
      <div class="card" style="margin-top:14px">
  <div class="note">
    Нет аккаунта? <a href="redister.php">Зарегистрируйся</a>.
  </div>
</div>

    </form>

    
  </div>
</section>

<?php include 'includes/footer.php'; ?>
