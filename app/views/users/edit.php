<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-md-8 offset-md-2">
    <div class="card shadow">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0">CẬP NHẬT NGƯỜI DÙNG</h4>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST" action="index.php?action=user-edit&id=<?= urlencode($user['username']) ?>">
                <div class="mb-3">
                    <label class="form-label">Tên đăng nhập (Chỉ xem)</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mật khẩu mới (Để trống nếu giữ nguyên mật khẩu cũ)</label>
                    <input type="password" name="password" class="form-control" minlength="6" placeholder="Nhập mật khẩu mới nếu muốn đổi...">
                </div>
                <div class="mb-3">
                    <label class="form-label">Vai trò</label>
                    <select name="role" class="form-select" required>
                        <option value="user" <?= ($user['role'] === 'user') ? 'selected' : '' ?>>user (Chỉ xem)</option>
                        <option value="admin" <?= ($user['role'] === 'admin') ? 'selected' : '' ?>>admin (Quản trị)</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-warning">Cập nhật</button>
                <a href="index.php?action=users" class="btn btn-secondary">Hủy bỏ</a>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
