<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../includes/db.php';

$id = (int) ($_GET['id'] ?? 0);

if ($id > 0) {

    $stmt = $conn->prepare("
        DELETE FROM achievements
        WHERE id = ?
    ");

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $stmt->close();
}

header("Location: index.php");
exit;