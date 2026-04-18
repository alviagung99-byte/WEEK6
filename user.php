<?php
require_once "Database.php";

// Abstract class sebagai base (Abstraction)
abstract class BaseModel {
    protected $db;
    protected $conn;

    // Constructor - inisialisasi koneksi
    public function __construct() {
        $this->db   = Database::getInstance();
        $this->conn = $this->db->getConnection();
    }

    // Destructor
    public function __destruct() {
        // koneksi dikelola oleh Database singleton
    }

    // Abstract method yang wajib diimplementasi child class
    abstract public function readAll();
}

// Child class User extends BaseModel (Inheritance)
class User extends BaseModel {

    // Private properties (Encapsulation)
    private $table = "users";

    // Constructor memanggil parent constructor
    public function __construct() {
        parent::__construct();
    }

    // Login method
    public function login($email, $password) {
        $stmt = $this->conn->prepare(
            "SELECT * FROM {$this->table} WHERE Email = ?"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if ($password === $user['Password']) {
                return $user;
            }
        }
        return null;
    }

    // Register method
    public function register($nama, $email, $password, $role = 'Siswa') {
        // Cek email sudah ada
        $cek = $this->conn->prepare(
            "SELECT id FROM {$this->table} WHERE Email = ?"
        );
        $cek->bind_param("s", $email);
        $cek->execute();
        $cek->store_result();

        if ($cek->num_rows > 0) {
            return "exists";
        }

        $stmt = $this->conn->prepare(
            "INSERT INTO {$this->table} (Nama, Email, Password, Role, Status) 
             VALUES (?, ?, ?, ?, 1)"
        );
        $stmt->bind_param("ssss", $nama, $email, $password, $role);

        return $stmt->execute() ? true : false;
    }

    // Override abstract method readAll() (Polymorphism)
    public function readAll() {
        return $this->conn->query(
            "SELECT * FROM {$this->table}"
        );
    }

    // Create / Insert
    public function create($nama, $email, $password, $role, $status, $foto = null) {
        $stmt = $this->conn->prepare(
            "INSERT INTO {$this->table} (Nama, Email, Password, Role, Status, Foto) 
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param(
            "ssssss",
            $nama, $email, $password, $role, $status, $foto
        );
        return $stmt->execute();
    }

    // Update
    public function update($id, $nama, $email, $role, $status) {
        $stmt = $this->conn->prepare(
            "UPDATE {$this->table} 
             SET Nama=?, Email=?, Role=?, Status=? 
             WHERE id=?"
        );
        $stmt->bind_param("ssssi", $nama, $email, $role, $status, $id);
        return $stmt->execute();
    }

    // Delete
    public function delete($id) {
        $stmt = $this->conn->prepare(
            "DELETE FROM {$this->table} WHERE id=?"
        );
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // Get user by ID
    public function getById($id) {
        $stmt = $this->conn->prepare(
            "SELECT * FROM {$this->table} WHERE id=?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Upload foto
    public function uploadFoto($file) {
        $uploadDir  = "uploads/";
        $fileName   = time() . "_" . basename($file['name']);
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            return $fileName;
        }
        return null;
    }
}
?>