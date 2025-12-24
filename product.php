<?php
require 'includes/db.php';
include 'includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM chocolates WHERE id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch();

$specs = [];
if ($p) {
  $s = $pdo->prepare("SELECT spec_name, spec_value FROM product_specs WHERE chocolate_id = ? ORDER BY id");
  $s->execute([$id]);
  $specs = $s->fetchAll();
}
?>

<section class="section">
  <div class="container">
    <?php if (!$p): ?>
      <p class="error">Товар не найден.</p>
    <?php else: ?>

      <div class="card" style="display:grid; grid-template-columns: .9fr 1.1fr; gap:16px">
        <div style="border:1px solid var(--stroke); border-radius:18px; background: rgba(0,0,0,.18); display:grid; place-items:center; overflow:hidden">
            <div class="img-frame">
              <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
            </div>
        </div>

        <div>
          <h1 class="h1" style="font-size:34px; margin-bottom:8px"><?= htmlspecialchars($p['name']) ?></h1>

          <div class="card" style="padding:14px; margin: 0 0 12px">
            <div class="price" style="font-size:22px"><?= number_format((float)$p['price'], 2, '.', '') ?> ₽</div>
            <div class="note"><?= htmlspecialchars($p['short_desc']) ?></div>
            <div class="note" style="margin-top:8px">В наличии: <b><?= (int)$p['stock'] ?> шт.</b></div>
          </div>

          <?php if ($specs): ?>
            <h2 class="h2" style="margin-top:0">Характеристики</h2>
            <div class="pills" style="margin: 0 0 12px">
              <?php foreach ($specs as $sp): ?>
                <span class="pill"><?= htmlspecialchars($sp['spec_name']) ?>: <?= htmlspecialchars($sp['spec_value']) ?></span>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>

          <h2 class="h2">Описание</h2>
          <p class="note" style="white-space:pre-wrap"><?= htmlspecialchars($p['full_desc']) ?></p>

          <?php if (!empty($_SESSION['user_id'])): ?>
            <form class="form" action="wishlist_add.php" method="post" style="max-width:360px">
              <input type="hidden" name="chocolate_id" value="<?= (int)$p['id'] ?>">
              <label>
                <div class="note">Количество</div>
                <input class="input" type="number" name="quantity" min="1" max="<?= (int)$p['stock'] ?>" value="1">
              </label>
              <button class="btn" type="submit">Добавить в список покупок</button>
              <div class="note">TODO: добавь серверную проверку max=stock.</div>
            </form>
          <?php else: ?>
            <div class="card card-warn" style="padding:12px 14px; margin-top:12px">
              <div class="note" style="margin:0">
                Чтобы добавлять в список покупок, нужно <a href="login.php">войти</a>.
              </div>
            </div>
          <?php endif; ?>

        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
