<?php
require 'connection.php';

if (!isset($_GET['id']) || !ctype_digit((string)$_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id   = (int) $_GET['id'];
$stmt = $pdo->prepare("DELETE FROM mahasiswa WHERE id = ?");
$ok   = $stmt->execute(array($id));

if ($ok && $stmt->rowCount() > 0) {
    header('Location: index.php?msg=hapus_ok');
} else {
    header('Location: index.php?msg=hapus_gagal');
}
exit;
