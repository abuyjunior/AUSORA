<?php
class LaporanService
{
    private PDO $pdo;
    public function __construct(?PDO $pdo=null) { $this->pdo=$pdo??db(); }
    public function ringkasan(?string $mulai=null, ?string $selesai=null): array { $where=[]; $params=[]; if($mulai!==null){$where[]='tanggal_peminjaman >= ?';$params[]=$mulai;} if($selesai!==null){$where[]='tanggal_peminjaman <= ?';$params[]=$selesai;} $sql='SELECT status, COUNT(*) AS total FROM permohonan'.($where?' WHERE '.implode(' AND ',$where):'').' GROUP BY status ORDER BY status'; $s=$this->pdo->prepare($sql);$s->execute($params);return $s->fetchAll(PDO::FETCH_ASSOC); }
}