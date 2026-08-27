<?php

namespace App\Core;

use PDO;
use PDOException;

class Database {
    private static ?Database $instance = null;
    private PDO $pdo;

    private function __construct() {
        try {
            $host = "localhost";
            $port = 5432;
            $dbname = "ecoleprimaire";
            $user = "abdou-kebe";
            $password = "tryhackme";

            $this->pdo = new PDO(
                "pgsql:host=$host;port=$port;dbname=$dbname;",
                $user,
                $password, [
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        } catch (PDOException $erreur) {
            die("Erreur de connexion a la base de donnee: " . $erreur->getMessage());
        }
    }

    public function getConnexion() : PDO {
        return $this->pdo;
    }

    public static function getInstance() : Database {
        if(self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }
}
