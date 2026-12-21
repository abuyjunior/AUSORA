<?php

require_once __DIR__ . '/BaseRepository.php';
class PenggunaRepository extends BaseRepository
{
    public function find(int $id): ?array { return $this->fetchOne(USER_SELECT.' WHERE p.id_pengguna = ?',[$id]); }
    public function findActiveByEmail(string $email): ?array { return $this->fetchOne("SELECT * FROM pengguna WHERE email=? AND status_akun='Aktif'",[$email]); }
    public function updateStatus(int $id, string $status, string $at): void { $this->execute('UPDATE pengguna SET status_akun=?, diperbarui_pada=? WHERE id_pengguna=?',[$status,$at,$id]); }
}