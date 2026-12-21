<?php
class AulaService
{
    private AulaRepository $aulas;
    public function __construct(?AulaRepository $aulas=null) { $this->aulas=$aulas??new AulaRepository(); }
    public function tambah(Pengguna $actor, string $name, int $capacity, int $seats, string $now): int { $this->pastikanTU($actor); $aula=new Aula(0,$name,$capacity,$seats,$now); if($this->aulas->findByName($aula->getNamaAula())) throw new DomainException('Nama aula sudah dipakai.'); return $this->aulas->create($aula); }
    public function ubah(Pengguna $actor, int $id, string $name, int $capacity, int $seats, string $now): Aula { $this->pastikanTU($actor); $row=$this->aulas->find($id); if(!$row) throw new DomainException('Ruangan tidak ditemukan.'); $aula=Aula::dariArray($row); $aula->ubahData($name,$capacity,$seats,$now); if($this->aulas->findByName($aula->getNamaAula(),$id)) throw new DomainException('Nama aula sudah dipakai.'); $this->aulas->update($aula); return $aula; }
    public function hapus(Pengguna $actor, int $id, string $today): void { $this->pastikanTU($actor); if(!$this->aulas->find($id)) throw new DomainException('Ruangan tidak ditemukan.'); $active=$this->aulas->countActiveBookings($id,$today); if($active) throw new DomainException("Aula masih punya {$active} peminjaman aktif atau mendatang."); $history=$this->aulas->countBookings($id); if($history) throw new DomainException("Aula ini sudah punya {$history} riwayat peminjaman, jadi tidak bisa dihapus."); $this->aulas->delete($id); }
    private function pastikanTU(Pengguna $actor): void { if($actor->getPeran()!=='TU') throw new DomainException('Akses pengelolaan aula ditolak.'); }
}