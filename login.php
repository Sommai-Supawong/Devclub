<?php require_once 'db.php'; ?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="d-flex align-items-center justify-content-center vh-100">
    <div class="card card-modern shadow-lg p-4" style="width: 400px;">
        <div class="text-center mb-4">
            <h3 class="fw-bold text-primary">Admin Login</h3>
            <small class="text-muted">เข้าสู่ระบบผู้ดูแลชมรม</small>
        </div>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger text-center">ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง</div>
        <?php endif; ?>

        <form action="login_db.php" method="POST">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control bg-light border-0" required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control bg-light border-0" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-bold">เข้าสู่ระบบ</button>
            <div class="text-center mt-3">
                <a href="index.php" class="text-decoration-none text-muted small">กลับหน้าหลัก</a>
            </div>
        </form>
    </div>
</body>

</html>