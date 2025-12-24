<?php require 'includes/db.php'; ?>
<?php include 'includes/header.php'; ?>

<section class="section">
  <div class="container">
    <h1 class="h1" style="font-size:34px">Магазин</h1>

    <table class="table">
      <thead>
        <tr>
          <th>Фото</th>
          <th>Название</th>
          <th>Кратко</th>
          <th>Цена</th>
          <th>Наличие</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
      <?php
        $stmt = $pdo->query("SELECT * FROM chocolates ORDER BY name");
        while ($p = $stmt->fetch()):
      ?>
        <tr>
          <td><img class="table-img" src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>"></td>
          <td><?= htmlspecialchars($p['name']) ?></td>
          <td><?= htmlspecialchars($p['short_desc']) ?></td>
          <td><?= number_format((float)$p['price'], 2, '.', '') ?> ₽</td>
          <td><?= (int)$p['stock'] ?> шт.</td>
          <td><a class="btn btn-sm" href="product.php?id=<?= (int)$p['id'] ?>">Открыть</a></td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
