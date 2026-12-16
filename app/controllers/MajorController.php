<?php
// app/controllers/MajorController.php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/MajorModel.php';

class MajorController {
    private $db;
    private $majorModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }
        $this->db = new DataBase();
        $this->majorModel = new MajorModel($this->db);
    }

    /**
     * Chỉ cho phép tài khoản có quyền admin thực hiện thao tác ghi dữ liệu.
     */
    private function requireAdmin() {
        if ($_SESSION['user']['role'] !== 'admin') {
            die("<h3 style='color:red; text-align:center;'>Truy cập bị từ chối: Bạn không có quyền thực hiện chức năng này!</h3>");
        }
    }

    // Hiển thị danh sách ngành đào tạo
    public function index() {
        $majors = $this->majorModel->all();
        require_once __DIR__ . '/../views/majors/index.php';
    }

    // Thêm mới ngành đào tạo
    public function create() {
        $this->requireAdmin();

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $major_code = trim($_POST['major_code'] ?? '');
            $major_name = trim($_POST['major_name'] ?? '');

            if ($major_code === '' || $major_name === '') {
                $error = "Vui lòng nhập đầy đủ thông tin!";
            } elseif (mb_strlen($major_code) > 5) {
                $error = "Mã ngành tối đa 5 ký tự!";
            } elseif ($this->majorModel->findById($major_code)) {
                $error = "Mã ngành này đã tồn tại!";
            } elseif ($this->majorModel->create($major_code, $major_name)) {
                header("Location: index.php?action=majors");
                exit();
            } else {
                $error = "Thêm mới ngành đào tạo thất bại!";
            }
        }

        require_once __DIR__ . '/../views/majors/create.php';
    }

    // Cập nhật ngành đào tạo
    public function edit($id = null) {
        $this->requireAdmin();

        if (!$id) {
            header("Location: index.php?action=majors");
            exit();
        }

        $major = $this->majorModel->findById($id);
        if (!$major) {
            header("Location: index.php?action=majors");
            exit();
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $major_name = trim($_POST['major_name'] ?? '');

            if ($major_name === '') {
                $error = "Vui lòng nhập tên ngành đào tạo!";
            } elseif ($this->majorModel->update($id, $major_name)) {
                header("Location: index.php?action=majors");
                exit();
            } else {
                $error = "Cập nhật ngành đào tạo thất bại!";
            }
        }

        require_once __DIR__ . '/../views/majors/edit.php';
    }

    // Xóa ngành đào tạo
    public function delete($id = null) {
        $this->requireAdmin();

        if ($id) {
            $major = $this->majorModel->findById($id);
            if ($major) {
                $this->majorModel->delete($id);
            }
        }
        header("Location: index.php?action=majors");
        exit();
    }
}
