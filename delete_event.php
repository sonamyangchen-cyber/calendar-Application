<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/helpers.php';

requireLogin();
$user_id = $_SESSION['user']['id'];

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $id = (int)$_POST['id'];

    $stmt = $pdo->prepare("DELETE FROM events WHERE id=? AND user_id=?");
    $stmt->execute([$id, $user_id]);

    jsonResponse(true, "Event deleted");
}
