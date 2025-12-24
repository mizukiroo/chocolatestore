<?php
require 'includes/db.php';
require 'includes/auth.php';
require_login();

$user_id = (int)$_SESSION['user_id'];
$chocolate_id = (int)($_POST['chocolate_id'] ?? 0);
$quantity = (int)($_POST['quantity'] ?? 1);
if ($quantity < 1) $quantity = 1;

$stmt = $pdo->prepare("SELECT stock FROM chocolates WHERE id = ?");
$stmt->execute([$chocolate_id]);
$row = $stmt->fetch();
if (!$row) { header('Location: shop.php'); exit; }

$stock = (int)$row['stock'];
// TODO: сделай строгую проверку количества и сообщения об ошибке
if ($stock <= 0) { header('Location: product.php?id=' . $chocolate_id); exit; }

$sql = "INSERT INTO wishlist_items (user_id, chocolate_id, quantity)
        VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity)";
$ins = $pdo->prepare($sql);
$ins->execute([$user_id, $chocolate_id, $quantity]);

header('Location: wishlist.php');
exit;
