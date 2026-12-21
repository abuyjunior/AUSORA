<?php

require_once __DIR__ . '/BaseRepository.php';
class PermohonanRepository extends BaseRepository
{
    public function find(int $id, bool $lock = false): ?array { return $this->fetchOne('SELECT * FROM permohonan WHERE id_permohonan = ?'.($lock?' FOR UPDATE':''),[$id]); }
    public function findConflict(int $room, string $date, string $start, string $end, int $ignoreId = 0): ?array { return $this->fetchOne("SELECT id_permohonan,jam_mulai,jam_selesai FROM permohonan WHERE status='Disetujui' AND id_aula=? AND tanggal_peminjaman=? AND id_permohonan<>? AND jam_mulai < ? AND jam_selesai > ? LIMIT 1",[$room,$date,$ignoreId,$end,$start]); }
    public function updateStatus(int $id, string $status, string $updatedAt, ?string $cancelledAt = null): void { if ($cancelledAt !== null) $this->execute('UPDATE permohonan SET status=?, waktu_dibatalkan=?, diperbarui_pada=? WHERE id_permohonan=?',[$status,$cancelledAt,$updatedAt,$id]); else $this->execute('UPDATE permohonan SET status=?, diperbarui_pada=? WHERE id_permohonan=?',[$status,$updatedAt,$id]); }
}