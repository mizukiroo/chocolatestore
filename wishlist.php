<?php
require 'includes/db.php';
require 'includes/auth.php';
require_login();

include 'includes/header.php';

$user_id = (int)$_SESSION['user_id'];
$stmt = $pdo->prepare("
  SELECT w.id AS wid, w.quantity, c.*
  FROM wishlist_items w
  JOIN chocolates c ON c.id = w.chocolate_id
  WHERE w.user_id = ?
  ORDER BY w.created_at DESC
");
$stmt->execute([$user_id]);
$items = $stmt->fetchAll();
?>

<section class="section">
  <div class="container">
    <h1 class="h1" style="font-size:34px">Список покупок</h1>
    <p class="note">Доступно после авторизации.</p>

    <?php if (!$items): ?>
      <div class="card">
        <p class="note">Пока пусто. Добавь товар на странице продукта.</p>
        <a class="btn btn-sm" href="shop.php">В магазин</a>
      </div>
    <?php else: ?>
      <table class="table">
        <thead><tr><th>Товар</th><th>Цена</th><th>Кол-во</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($items as $it): ?>
          <tr>
            <td>
              <div style="display:flex; gap:10px; align-items:center">
                <img class="table-img" src="<?= htmlspecialchars($it['image']) ?>" alt="<?= htmlspecialchars($it['name']) ?>">
                <div>
                  <div style="font-weight:900"><?= htmlspecialchars($it['name']) ?></div>
                  <div class="note"><?= htmlspecialchars($it['short_desc']) ?></div>
                </div>
              </div>
            </td>
            <td><?= number_format((float)$it['price'], 2, '.', '') ?> ₽</td>
            <td><?= (int)$it['quantity'] ?></td>
            <td><a class="btn btn-sm btn-outline" href="wishlist_remove.php?id=<?= (int)$it['wid'] ?>">Убрать</a></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
