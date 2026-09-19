<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../includes/db.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {

    $stmt = $conn->prepare("
        DELETE FROM contact_messages
        WHERE id = ?
    ");

    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: index.php");
exit;