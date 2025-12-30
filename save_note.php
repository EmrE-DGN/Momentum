<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $action = isset($_POST['action']) ? $_POST['action'] : '';

    if ($action == 'create') {
        $color = isset($_POST['color']) ? $_POST['color'] : '#feff9c';
        $stmt = $conn->prepare("INSERT INTO notes (user_id, content, color) VALUES (?, '', ?)");
        $stmt->execute([$user_id, $color]);
    } 
    elseif ($action == 'update') {
        $id = $_POST['id'];
        $content = $_POST['content'];
        $stmt = $conn->prepare("UPDATE notes SET content = ? WHERE id = ? AND user_id = ?");
        $stmt->execute([$content, $id, $user_id]);
    } 
    elseif ($action == 'delete') {
        $id = $_POST['id'];
        $stmt = $conn->prepare("DELETE FROM notes WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $user_id]);
    }
}
?>
