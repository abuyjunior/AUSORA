<?php
/**
 * AUSORA - Database
 * Mengelola satu koneksi PDO yang digunakan bersama oleh endpoint API.
 * Kompatibel dengan PHP 7.4+.
 */
class Database
{
    private static ?PDO $connection = null;

    // Mencegah objek Database dibuat langsung dari luar class.
    private function __construct()
    {
    }

    /**
     * Mengambil koneksi PDO. Koneksi dibuat satu kali dan digunakan kembali.
     *
     * @param array $config Konfigurasi koneksi dari api/config.php
     */
    public static function getConnection(array $config): PDO
    {
        if (self::$connection === null) {
            foreach (['db_host', 'db_name', 'db_user', 'db_pass'] as $key) {
                if (!array_key_exists($key, $config)) {
                    throw new InvalidArgumentException('Konfigurasi database tidak lengkap: ' . $key);
                }
            }

            $dsn = 'mysql:host=' . $config['db_host']
                . ';dbname=' . $config['db_name']
                . ';charset=utf8mb4';

            self::$connection = new PDO(
                $dsn,
                $config['db_user'],
                $config['db_pass'],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );

            self::$connection->exec("SET time_zone = '+07:00'");
        }

        return self::$connection;
    }
}
