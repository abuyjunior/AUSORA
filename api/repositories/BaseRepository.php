<?php
abstract class BaseRepository
{
    protected PDO $pdo;
    public function __construct(?PDO $pdo = null) { $this->pdo = $pdo ?? db(); }
    protected function fetchOne(string $sql, array $params = []): ?array { $s=$this->pdo->prepare($sql); $s->execute($params); $r=$s->fetch(PDO::FETCH_ASSOC); return $r === false ? null : $r; }
    protected function execute(string $sql, array $params = []): int { $s=$this->pdo->prepare($sql); $s->execute($params); return $s->rowCount(); }
}