<?php
require 'includes/db.php';
require 'includes/auth.php';

if (session_status() === PHP_SESSION_NONE) session_start();

// Если уже вошёл — на главную
if (!empty($_SESSION['user_id'])) {
  header('Location: index.php');
  exit;
}

$error = '';
$ok = false;

$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';
  $password2 = $_POST['password2'] ?? '';

  // 1) Валидация
  if ($name === '' || $email === '' || $password === '' || $password2 === '') {
    $error = 'Заполни все поля.';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = 'Некорректный email.';
  } elseif (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
    $error = 'Имя должно быть от 2 до 100 символов.';
  } elseif (strlen($password) < 6) {
    $error = 'Пароль должен быть минимум 6 символов.';
  } elseif ($password !== $password2) {
    $error = 'Пароли не совпадают.';
  } else {
    // 2) Проверка: email уже существует? (SELECT)
    $check = $pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
    $check->execute([$email]);
    $exists = $check->fetch();

    if ($exists) {
      $error = 'Такой email уже зарегистрирован. Попробуй войти.';
    } else {
      // 3) Создаём пользователя (INSERT)
      $hash = password_hash($password, PASSWORD_DEFAULT);

      $ins = $pdo->prepare("INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)");
      $ins->execute([$name, $email, $hash]);

      // 4) Автологин после регистрации
      $newId = (int)$pdo->lastInsertId();
      $_SESSION['user_id'] = $newId;
      $_SESSION['user_name'] = $name;

      header('Location: index.php');
      exit;
    }
  }
}

include 'includes/header.php';
?>

<section class="section">
  <div class="container" style="max-width:560px">
    <h1 class="h1" style="font-size:34px">Регистрация</h1>
    <p class="note">Создай аккаунт, чтобы пользоваться списком покупок и обратной связью.</p>

    <?php if ($error): ?>
      <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form class="form" method="post" autocomplete="off">
      <label>
        <div class="note">Имя</div>
        <input class="input" type="text" name="name" maxlength="100" required value="<?= htmlspecialchars($name) ?>">
      </label>

      <label>
        <div class="note">Email</div>
        <input class="input" type="email" name="email" maxlength="150" required value="<?= htmlspecialchars($email) ?>">
      </label>

      <label>
        <div class="note">Пароль</div>
        <input class="input" type="password" name="password" minlength="6" required>
      </label>

      <label>
        <div class="note">Повтори пароль</div>
        <input class="input" type="password" name="password2" minlength="6" required>
      </label>

      <button class="btn" type="submit">Зарегистрироваться</button>
    </form>

    <div class="card" style="margin-top:14px">
      <div class="note">
        Уже есть аккаунт? <a href="login.php">Войти</a>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
