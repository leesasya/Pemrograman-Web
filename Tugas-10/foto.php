<?php
declare(strict_types=1);

require __DIR__ . '/functions.php';
$id = siswa_id($_GET['id'] ?? null);
$query = db()->prepare('SELECT foto, foto_mime FROM calon_siswa WHERE id = ?');
$query->execute([$id]);
$row = $query->fetch();
if (!$row || $row['foto'] === null || !in_array($row['foto_mime'], ['image/jpeg', 'image/png', 'image/webp'], true)) {
    http_response_code(404);
    exit;
}
header('Content-Type: ' . $row['foto_mime']);
header('Content-Length: ' . strlen($row['foto']));
header('Content-Disposition: inline; filename="pas-foto-' . $id . '"');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, max-age=300');
echo $row['foto'];
