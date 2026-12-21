<?php

require_once __DIR__ . '/BaseRepository.php';
class UnitRepository extends BaseRepository
{
    public function all(): array { $s=$this->pdo->query('SELECT * FROM unit ORDER BY nama_unit'); return $s->fetchAll(PDO::FETCH_ASSOC); }
    public function find(int $id): ?array { return $this->fetchOne('SELECT * FROM unit WHERE id_unit=?',[$id]); }
}