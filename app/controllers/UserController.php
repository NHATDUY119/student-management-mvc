<?php
// app/controllers/UserController.php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/UserModel.php';

class UserController {
    private $db;
    private $userModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }
        // Toàn bộ chức năng quản lý người dùng chỉ dành cho admin
        if ($_SESSION['user']['role'] !== 'admin') {
            die("<h3 style='color:red; text-align:center;'>Truy cập bị từ chối: Bạn không có quyền thực hiện chức năng này!</h3>");
        }
        $this->db = new DataBase();
        $this->userModel = new UserModel($this->db);
    }

    // Hiển thị danh sách người dùng
    public function index() {
        $users = $this->userModel->all();
        require_once __DIR__ . '/../views/users/index.php';
    }

    // Thêm mới người dùng
    public function create() {
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            $role     = trim($_POST['role'] ?? 'user');

            if ($username === '' || $password === '') {
                $error = "Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu!";
            } elseif (mb_strlen($username) > 50) {
                $error = "Tên đăng nhập tối đa 50 ký tự!";
            } elseif (strlen($password) < 6) {
                $error = "Mật khẩu phải có ít nhất 6 ký tự!";
            } elseif (!in_array($role, ['admin', 'user'], true)) {
                $error = "Vai trò không hợp lệ!";
            } elseif ($this->userModel->findById($username)) {
                $error = "Tên đăng nhập này đã tồn tại!";
            } elseif ($this->userModel->create($username, $password, $role)) {
                header("Location: index.php?action=users");
                exit();
            } else {
                $error = "Thêm mới người dùng thất bại!";
            }
        }

        require_once __DIR__ . '/../views/users/create.php';
    }

    // Cập nhật thông tin người dùng
    public function edit($id = null) {
        if (!$id) {
            header("Location: index.php?action=users");
            exit();
        }

        $user = $this->userModel->findById($id);
        if (!$user) {
            header("Location: index.php?action=users");
            exit();
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $password = $_POST['password'] ?? '';
            $role     = trim($_POST['role'] ?? 'user');

            if (!in_array($role, ['admin', 'user'], true)) {
                $error = "Vai trò không hợp lệ!";
            } elseif ($id === $_SESSION['user']['username'] && $role !== 'admin') {
                $error = "Không thể tự hạ quyền tài khoản đang đăng nhập!";
            } elseif ($password !== '' && strlen($password) < 6) {
                $error = "Mật khẩu mới phải có ít nhất 6 ký tự!";
            } elseif ($this->userModel->update($id, $role, $password)) {
                header("Location: index.php?action=users");
                exit();
            } else {
                $error = "Cập nhật người dùng thất bại!";
            }
        }

        require_once __DIR__ . '/../views/users/edit.php';
    }

    // Xóa người dùng
    public function delete($id = null) {
        if ($id && $id !== $_SESSION['user']['username']) {
            $user = $this->userModel->findById($id);
            if ($user) {
                $this->userModel->delete($id);
            }
        }
        header("Location: index.php?action=users");
        exit();
    }
}
