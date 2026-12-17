<?php
class BuahModel {
    private $conn;
    private $table_name = "buah";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAllBuah($keyword = '') {
        if (!empty($keyword)) {
            $query = "SELECT * FROM " . $this->table_name . " WHERE nama_buah LIKE :keyword OR deskripsi LIKE :keyword ORDER BY id DESC";
            $stmt = $this->conn->prepare($query);
            $searchTerm = "%{$keyword}%";
            $stmt->bindParam(':keyword', $searchTerm);
        } else {
            $query = "SELECT * FROM " . $this->table_name . " ORDER BY id ASC";
            $stmt = $this->conn->prepare($query);
        }
        
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
