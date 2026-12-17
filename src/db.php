<?php

declare(strict_types=1);

final class Database
{
    private static ?PDO $instance = null;

    /**
     * @param array{host:string,port:string,name:string,user:string,pass:string,charset:string} $dbConfig
     */
    public static function connection(array $dbConfig): PDO
    {
        if (self::$instance instanceof PDO) {
            return self::$instance;
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            $dbConfig['host'],
            $dbConfig['port'],
            $dbConfig['name'],
            $dbConfig['charset']
        );

        self::$instance = new PDO($dsn, $dbConfig['user'], $dbConfig['pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);

        self::ensureInitialized(self::$instance);

        return self::$instance;
    }

    private static function ensureInitialized(PDO $pdo): void
    {
        $stmt = $pdo->query("SHOW TABLES LIKE 'airports'");
        $exists = $stmt !== false && $stmt->fetchColumn() !== false;
        if ($exists) {
            return;
        }

        $root = dirname(__DIR__);
        foreach ([$root . '/database/schema.sql', $root . '/database/seed.sql'] as $sqlFile) {
            if (!is_file($sqlFile)) {
                continue;
            }
            $raw = file_get_contents($sqlFile);
            if ($raw === false) {
                continue;
            }
            $lines = preg_split('/\R/', $raw) ?: [];
            $cleanLines = array_filter($lines, static function (string $line): bool {
                return !str_starts_with(ltrim($line), '--');
            });
            $cleanSql = implode("\n", $cleanLines);
            foreach (explode(';', $cleanSql) as $statement) {
                $trimmed = trim($statement);
                if ($trimmed !== '') {
                    $pdo->exec($trimmed);
                }
            }
        }
    }
}
