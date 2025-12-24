<?php
require 'includes/db.php';
require 'includes/auth.php';
require_login();

$user_id = (int)$_SESSION['user_id'];
$id = (int)($_GET['id'] ?? 0);

$del = $pdo->prepare("DELETE FROM wishlist_items WHERE id = ? AND user_id = ?");
$del->execute([$id, $user_id]);

header('Location: wishlist.php');
exit;
