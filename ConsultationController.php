<?php
class Database {
    private static ?PDO $instance = null;

    private static array $config = [
        'host'     => '172.27.0.50',
        'port'     => '3306',
        'dbname'   => 'grp02ClinPasteur',
        'username' => 'grp02Admin',
        'password' => 'grp02Mdp',
    ];

    // Empêche l'instanciation directe
    private function __construct() {}

    public static function getInstance(): PDO {
        if (self::$instance === null) {
            $c = self::$config;
            try {
                self::$instance = new PDO(
                    "mysql:host={$c['host']};port={$c['port']};dbname={$c['dbname']};charset=utf8mb4",
                    $c['username'],
                    $c['password'],
                    [
                        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES   => false,
                    ]
                );
            } catch (PDOException $e) {
                http_response_code(500);
                die(json_encode(['error' => 'Connexion BDD échouée : ' . $e->getMessage()]));
            }
        }
        return self::$instance;
    }
}