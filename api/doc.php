<?php
/* AUSORA — doc.php?booking=<id_permohonan>  → dokumen pendukung (hanya admin / pemilik permohonan) */
require __DIR__ . '/bootstrap.php';
$me = need_login();
$pengguna = pengguna_object($me);

$b = one('SELECT p.id_pemohon, d.nama_dokumen, d.lokasi_dokumen FROM permohonan p
          JOIN dokumen_pendukung d ON d.id_permohonan = p.id_permohonan WHERE p.id_permohonan = ?', [(int)($_GET['booking'] ?? 0)]);
if (!$b) fail('Dokumen tidak ditemukan.', 404);
$isAdmin = pengguna_memiliki_hak($pengguna, 'kelolaDokumen');
$isPemilik = (int)$b['id_pemohon'] === $pengguna->getIdPengguna();

if (!$isAdmin && !$isPemilik) {
    fail('Anda tidak berhak membuka dokumen ini.', 403);
}

$file = __DIR__ . '/storage/docs/' . basename($b['lokasi_dokumen']);
if (!is_file($file)) fail('Berkas dokumen sudah tidak ada di server.', 404);

$ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
$types = ['pdf' => 'application/pdf', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
if (!isset($types[$ext])) fail('Jenis berkas tidak diizinkan.', 403);
$name = preg_replace('/[^\w.\- ]+/u', '_', (string)$b['nama_dokumen']);

header_remove('Cache-Control');
header('Cache-Control: private, no-store');
header('Content-Type: ' . $types[$ext]);
header('Content-Length: ' . filesize($file));
header("Content-Disposition: inline; filename*=UTF-8''" . rawurlencode($name));
readfile($file);
