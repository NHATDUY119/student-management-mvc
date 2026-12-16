<?php
// app/models/MajorModel.php
require_once __DIR__ . '/../../config/DataBase.php';
class MajorModel {
    public $major_code;
    public $major_name;
    private $db;
    public function __construct(DataBase $db) {
        $this->db = $db;
    }
    public function all() {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM majors ORDER BY major_name ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findById($major_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM majors WHERE major_code = :major_code LIMIT 1");
        $stmt->bindValue(':major_code', $major_code, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function create($major_code, $major_name) {
        try {
            $pdo = $this->db->getConnection();
            $stmt = $pdo->prepare("INSERT INTO majors (major_code, major_name) VALUES (:major_code, :major_name)");
            $stmt->bindValue(':major_code', $major_code, PDO::PARAM_STR);
            $stmt->bindValue(':major_name', $major_name, PDO::PARAM_STR);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function update($major_code, $major_name) {
        try {
            $pdo = $this->db->getConnection();
            $stmt = $pdo->prepare("UPDATE majors SET major_name = :major_name WHERE major_code = :major_code");
            $stmt->bindValue(':major_code', $major_code, PDO::PARAM_STR);
            $stmt->bindValue(':major_name', $major_name, PDO::PARAM_STR);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function delete($major_code) {
        try {
            $pdo = $this->db->getConnection();
            $stmt = $pdo->prepare("DELETE FROM majors WHERE major_code = :major_code");
            $stmt->bindValue(':major_code', $major_code, PDO::PARAM_STR);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }
}