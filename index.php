<?php require_once 'db.php'; ?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevClub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container mt-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div></div>
            <div>
                <?php if (isset($_SESSION['admin_id'])): ?>
                    <span class="me-3 text-muted">สวัสดี, <strong>Admin</strong></span>
                    <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-dark btn-sm rounded-pill px-3">
                        <i class="bi bi-person-lock"></i> Login Admin
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <div class="card card-modern">
            <div
                class="card-header bg-gradient-primary text-white p-4 d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="mb-0 fw-bold"><i class="bi bi-code-square me-2"></i>DevClub Members</h3>
                    <small class="opacity-75">ระบบจัดการสมาชิกชมรม</small>
                </div>

                <?php if (isset($_SESSION['admin_id'])): ?>
                    <a href="form.php" class="btn btn-light btn-rounded fw-bold text-primary shadow-sm">
                        <i class="bi bi-plus-lg me-1"></i> เพิ่มสมาชิก
                    </a>
                <?php endif; ?>
            </div>

            <div class="card-body p-4">
                <?php
                $stmt = $conn->query("SELECT * FROM members ORDER BY id DESC");
                $members = $stmt->fetchAll();
                ?>

                <div class="table-responsive">
                    <table class="table table-borderless align-middle">
                        <thead class="border-bottom">
                            <tr>
                                <th>#</th>
                                <th>สมาชิก</th>
                                <th>สาขาวิชา</th>
                                <th>ปีการศึกษา</th>
                                <?php if (isset($_SESSION['admin_id'])): ?>
                                    <th class="text-end">Action</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($members as $row): ?>
                                <tr>
                                    <td class="text-muted">#<?= str_pad($row['id'], 3, '0', STR_PAD_LEFT); ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex justify-content-center align-items-center fw-bold me-3"
                                                style="width: 40px; height: 40px;">
                                                <?= mb_substr($row['fullname'], 0, 1); ?>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark"><?= htmlspecialchars($row['fullname']); ?>
                                                </div>
                                                <div class="small text-muted"><?= htmlspecialchars($row['email']); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span
                                            class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3"><?= $row['major']; ?></span>
                                    </td>
                                    <td><?= $row['academic_year']; ?></td>

                                    <?php if (isset($_SESSION['admin_id'])): ?>
                                        <td class="text-end">
                                            <a href="form.php?id=<?= $row['id']; ?>"
                                                class="btn btn-light text-warning btn-sm rounded-circle">
                                                <i class="bi bi-pencil-fill"></i>
                                            </a>
                                            <a href="delete.php?id=<?= $row['id']; ?>"
                                                class="btn btn-light text-danger btn-sm rounded-circle ms-1"
                                                onclick="return confirm('ยืนยันการลบ?');">
                                                <i class="bi bi-trash-fill"></i>
                                            </a>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>

</html>