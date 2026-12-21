<?php

class PermohonanService
{
    public function teruskan(TU $actor, Permohonan $permohonan, CatatanKesiapan $catatan, string $waktu): void
    {
        $actor->catatKesiapanAula($permohonan, $catatan, $waktu);
    }

    public function setujui(KepalaUnit $actor, Permohonan $permohonan, string $waktu): void
    {
        $actor->setujuiPermohonan($permohonan, $waktu);
    }

    public function tolak(KepalaUnit $actor, Permohonan $permohonan, string $alasan, string $waktu): void
    {
        $actor->tolakPermohonan($permohonan, $alasan, $waktu);
    }

    public function batalkan(Pemohon $actor, Permohonan $permohonan, string $waktu): void
    {
        $actor->batalkanPermohonan($permohonan, $waktu);
    }
}