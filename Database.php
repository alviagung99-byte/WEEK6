<?php
class Database {
    private static $instance = null;
    private $connection;

    private function __construct() {
        $host     = "localhost";
        $username = "root";
        $password = "";        // sesuaikan dengan password MySQL kamu
        $database = "db_webpro1"; // sesuaikan dengan nama database kamu

        $this->connection = new mysqli($host, $username, $password, $database);

        if ($this->connection->connect_error) {
            die("Koneksi gagal: " . $this->connection->connect_error);
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->connection;
    }
}
?>