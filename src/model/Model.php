<?php
namespace App\Model;

use PDO;
use PDOException;

abstract class Model {
    protected $pdo;

    public function __construct() {
        require 'config/db_config.php';
        
        try {
            $server = DB_SERVER;
            $db = DB_NAME;
            $user = DB_USER;
            $pass = DB_PASS;

            if ($user === '' && $pass === '') {
                $this->pdo = new PDO("sqlsrv:server=$server;Database=$db");
            } else {
                $this->pdo = new PDO("sqlsrv:server=$server;Database=$db", $user, $pass);
            }
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Blad polaczenia z baza: " . $e->getMessage());
        }
    }
}