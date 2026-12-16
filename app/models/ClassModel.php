<?php
// app/models/ClassModel.php
require_once __DIR__ . '/../../config/DataBase.php';
class ClassModel {
    public $class_code;
    public $class_name;
    public $major_code;
    private $db;
    public function __construct(DataBase $db) {
        $this->db = $db;
    }
    public function all() {
        $pdo = $this->db->getConnection();
        $sql = "SELECT c.*, m.major_name 
                FROM classes c 
                JOIN majors m ON c.major_code = m.major_code 
                ORDER BY c.class_code ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public function findById($class_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM classes WHERE class_code = :code LIMIT 1");
        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }
    // Thêm lớp mới
    public function create($class_code, $class_name, $major_code) {
        try {
            $pdo = $this->db->getConnection();
            $sql = "INSERT INTO classes (class_code, class_name, major_code) 
                    VALUES (:class_code, :class_name, :major_code)";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':class_code', $class_code, PDO::PARAM_STR);
            $stmt->bindValue(':class_name', $class_name, PDO::PARAM_STR);
            $stmt->bindValue(':major_code', $major_code, PDO::PARAM_STR);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    // Cập nhật thông tin lớp
    public function update($class_code, $class_name, $major_code) {
        try {
            $pdo = $this->db->getConnection();
            $sql = "UPDATE classes 
                    SET class_name = :class_name, major_code = :major_code 
                    WHERE class_code = :class_code";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':class_code', $class_code, PDO::PARAM_STR);
            $stmt->bindValue(':class_name', $class_name, PDO::PARAM_STR);
            $stmt->bindValue(':major_code', $major_code, PDO::PARAM_STR);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    // Xóa lớp theo mã lớp
    public function delete($class_code) {
        try {
            $pdo = $this->db->getConnection();
            $stmt = $pdo->prepare("DELETE FROM classes WHERE class_code = :class_code");
            $stmt->bindValue(':class_code', $class_code, PDO::PARAM_STR);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }
}