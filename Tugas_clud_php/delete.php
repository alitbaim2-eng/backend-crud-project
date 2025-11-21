<?php
require_once __DIR__ . '/config/database.php';
$id = $_GET['id'] ?? null;
if ($id) {
    $s = $conn->prepare('SELECT foto FROM mahasiswa WHERE id=?');
    $s->execute([$id]);
    $r = $s->fetch(PDO::FETCH_ASSOC);
    if ($r && $r['foto']) {
        @unlink(__DIR__ . '/uploads/' . $r['foto']);
    }
    $stmt = $conn->prepare('DELETE FROM mahasiswa WHERE id=?');
    $stmt->execute([$id]);
}
header('Location: index.php');
exit;
?>
