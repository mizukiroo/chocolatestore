<?php require 'includes/db.php'; ?>
<?php include 'includes/header.php'; ?>

<section class="hero">
  <div class="container hero-grid">
    <div>
      <h1 class="h1">Шоколад, который выглядит как праздник</h1>
      <p class="lead">В ChocoMood мы собираем шоколадки для любого настроения. Перейди в "Магазин", выбери плитку - внутри тебя ждут вкусные подробности, характеристики и наличие. Приятных сладких находок!</p>
      <div style="display:flex; gap:10px; flex-wrap:wrap">
        <a class="btn" href="shop.php">Перейти в магазин</a>
        <a class="btn btn-outline" href="contact.php">Обратная связь</a>
      </div>
      <div class="pills">
        <span class="pill">Какао</span>
        <span class="pill">Карамель</span>
        <span class="pill">Орехи</span>
        <span class="pill">Начинки</span>
      </div>
    </div>

    <div class="card">
      <div class="slider">
        <div class="slide"><img src="assets/img/chocolates/sl1.png" alt="Молочный + орехи" /><div class="slide-caption">Молочный + орехи</div></div>
        <div class="slide"><img src="assets/img/chocolates/sl2.png" alt="Карамель + арахис" /><div class="slide-caption">Карамель + арахис</div></div>
        <div class="slide"><img src="assets/img/chocolates/sl3.png" alt="Нуга + орехи" /><div class="slide-caption">Нуга + орехи</div></div>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <h2 class="h2">Новинки</h2>
    <div class="grid">
      <?php
        $stmt = $pdo->query("SELECT * FROM chocolates ORDER BY is_new DESC, created_at DESC LIMIT 6");
        while ($p = $stmt->fetch()):
      ?>
      <article class="product">
        <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
        <div class="product-top">
          <h3><?= htmlspecialchars($p['name']) ?></h3>
          <p><?= htmlspecialchars($p['short_desc']) ?></p>
        </div>
        <div class="product-bottom">
          <span class="price"><?= number_format((float)$p['price'], 2, '.', '') ?> ₽</span>
          <a class="btn btn-sm" href="product.php?id=<?= (int)$p['id'] ?>">Подробнее</a>
        </div>
      </article>
      <?php endwhile; ?>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
