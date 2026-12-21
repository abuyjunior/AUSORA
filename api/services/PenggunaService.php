<?php
class PenggunaService
{
    public function ubahStatus(Pengguna $actor, int $targetId, bool $active, PenggunaRepository $repo): void { if($actor->getPeran()!=='TU') throw new DomainException('Akses pengelolaan pengguna ditolak.'); if($targetId===$actor->getIdPengguna()) throw new DomainException('Status akun sendiri tidak dapat diubah melalui fitur ini.'); $repo->updateStatus($targetId,$active?'Aktif':'Nonaktif',now_dt()); }
}