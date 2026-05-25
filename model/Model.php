<?php
require_once 'config/db_config.php';

abstract class Model {
    protected $pdo;

    public function __construct() {
        try {
            $this->pdo = new PDO("sqlsrv:server=" . DB_SERVER . ";Database=" . DB_NAME, DB_USER, DB_PASS);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo "Błąd połączenia z bazą: " . $e->getMessage();
            exit();
        }
    }
}
?>