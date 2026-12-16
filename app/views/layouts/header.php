<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ thống Quản lý Sinh viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php?action=students">QLSV MVC</a>
        <?php if (isset($_SESSION['user'])): ?>
            <?php $currentAction = $_GET['action'] ?? 'students'; ?>
            <div class="navbar-nav me-auto ms-3 flex-row gap-3">
                <a class="nav-link <?= in_array($currentAction, ['students', 'student-detail', 'student-create', 'student-edit']) ? 'active fw-bold' : 'text-white-50' ?>" href="index.php?action=students">Sinh viên</a>
                <a class="nav-link <?= in_array($currentAction, ['classes', 'class-create', 'class-edit']) ? 'active fw-bold' : 'text-white-50' ?>" href="index.php?action=classes">Lớp học</a>
                <a class="nav-link <?= in_array($currentAction, ['majors', 'major-create', 'major-edit']) ? 'active fw-bold' : 'text-white-50' ?>" href="index.php?action=majors">Ngành đào tạo</a>
                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                    <a class="nav-link <?= in_array($currentAction, ['users', 'user-create', 'user-edit']) ? 'active fw-bold' : 'text-white-50' ?>" href="index.php?action=users">Người dùng</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        <div class="d-flex align-items-center text-white">
            <?php if (isset($_SESSION['user'])): ?>
                <span class="me-3">Xin chào, <strong><?= htmlspecialchars($_SESSION['user']['username']) ?></strong> (<?= htmlspecialchars($_SESSION['user']['role']) ?>)</span>
                <a href="index.php?action=logout" class="btn btn-danger btn-sm">Đăng xuất</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<div class="container mb-5">
    <div class="row">