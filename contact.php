<?php
require 'includes/db.php';
require 'includes/auth.php';
require_login();

$ok = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $subject = trim($_POST['subject'] ?? '');
  $message = trim($_POST['message'] ?? '');

  if ($subject === '' || $message === '') {
    $error = 'Заполни тему и сообщение.';
  } else {
    $stmt = $pdo->prepare("INSERT INTO feedback (user_id, subject, message) VALUES (?, ?, ?)");
    $stmt->execute([(int)$_SESSION['user_id'], $subject, $message]);
    $ok = true;
  }
}

include 'includes/header.php';
?>

<section class="section">
  <div class="container" style="max-width:760px">
    <h1 class="h1" style="font-size:34px">Обратная связь</h1>
    <p class="note">Доступно после авторизации. Сообщения сохраняются в таблицу feedback.</p>

    <?php if ($ok): ?><p class="success">Сообщение отправлено ✅</p><?php endif; ?>
    <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>

    <form class="form" method="post">
      <label><div class="note">Тема</div><input class="input" name="subject" maxlength="120" required></label>
      <label><div class="note">Сообщение</div><textarea class="textarea" name="message" required></textarea></label>
      <button class="btn" type="submit">Отправить</button>
    </form>

    <div class="card" style="margin-top:14px">
      <div class="note">TODO: можешь вывести список отправленных сообщений текущего пользователя.</div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
