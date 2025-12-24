<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>ChocoMood — магазин шоколада</title>
  <link rel="stylesheet" href="assets/css/style.css?v=20251220">
  <script src="assets/js/main.js" defer></script>
</head>
<body>
<header class="site-header">
  <div class="container header-row">
    <a href="index.php" class="logo">
  <img class="logo-img" src="assets/img/chocolates/logo.png" alt="ChocoMood">
  <span class="logo-text">Choco<span class="logo-accent">Mood</span></span>
</a>

    </a>

    <nav class="nav">
      <a href="index.php">Главная</a>
      <a href="shop.php">Магазин</a>
      <a href="contact.php">Обратная связь</a>
      <?php if (!empty($_SESSION['user_id'])): ?>
        <a href="wishlist.php">Список покупок</a>
      <?php endif; ?>
    </nav>

    <div class="auth-box">
      <?php if (!empty($_SESSION['user_id'])): ?>
        <span class="auth-name">Привет, <?= htmlspecialchars($_SESSION['user_name'] ?? 'друг') ?></span>
        <a class="btn btn-outline" href="logout.php">Выйти</a>
    
        <?php else: ?>
          <a class="btn btn-outline" href="redister.php">Регистрация</a>
          <a class="btn" href="login.php">Войти</a>
      <?php endif; ?>
    </div>
  </div>
</header>
<main class="site-main">
