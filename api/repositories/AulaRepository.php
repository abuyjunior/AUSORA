<?php

require_once __DIR__ . '/BaseRepository.php';
require_once __DIR__ . '/../classes/Aula.php';
class AulaRepository extends BaseRepository
{
    public function find(int $id): ?array { return $this->fetchOne('SELECT * FROM aula WHERE id_aula = ?', [$id]); }
    public function findByName(string $name, ?int $exceptId = null): ?array { return $exceptId === null ? $this->fetchOne('SELECT * FROM aula WHERE nama_aula = ?', [$name]) : $this->fetchOne('SELECT * FROM aula WHERE nama_aula = ? AND id_aula <> ?', [$name, $exceptId]); }
    public function create(Aula $aula): int { $this->execute('INSERT INTO aula (nama_aula, kapasitas_maksimal, jumlah_kursi, diperbarui_pada) VALUES (?,?,?,?)', [$aula->getNamaAula(),$aula->getKapasitasMaksimal(),$aula->getJumlahKursi(),$aula->getDiperbaruiPada()]); return (int)$this->pdo->lastInsertId(); }
    public function update(Aula $aula): void { $this->execute('UPDATE aula SET nama_aula=?, kapasitas_maksimal=?, jumlah_kursi=?, diperbarui_pada=? WHERE id_aula=?', [$aula->getNamaAula(),$aula->getKapasitasMaksimal(),$aula->getJumlahKursi(),$aula->getDiperbaruiPada(),$aula->getIdAula()]); }
    public function delete(int $id): void { $this->execute('DELETE FROM aula WHERE id_aula = ?', [$id]); }
    public function countActiveBookings(int $id, string $today): int { $r=$this->fetchOne("SELECT COUNT(*) n FROM permohonan WHERE id_aula=? AND status IN ('Menunggu','Diteruskan','Disetujui') AND tanggal_peminjaman >= ?",[$id,$today]); return (int)($r['n']??0); }
    public function countBookings(int $id): int { $r=$this->fetchOne('SELECT COUNT(*) n FROM permohonan WHERE id_aula=?',[$id]); return (int)($r['n']??0); }
}