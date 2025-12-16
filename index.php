<?php require_once 'db.php'; ?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevClub Member System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="logo-container">
        <img src="logo.png" alt="DevClub Logo" class="main-logo">

        <h1 class="club-title">DevClub Community</h1>
        <p class="text-muted">แหล่งรวมพลคนเขียนโค้ด</p>
    </div>
    <div class="container mt-5 mb-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-secondary">DevClub System</h4>
            <div>
                <?php if (isset($_SESSION['admin_id'])): ?>
                    <span class="me-3 text-muted">สวัสดี, <strong>Admin</strong></span>
                    <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">Logout</a>
                <?php else: ?>
                    <a href="register.php" class="btn btn-success btn-sm rounded-pill px-3 me-2">สมัครสมาชิก</a>
                    <a href="login.php" class="btn btn-dark btn-sm rounded-pill px-3">Login Admin</a>
                <?php endif; ?>
            </div>
        </div>

        <?php if (isset($_GET['status'])): ?>
            <?php
            $msg = '';
            if ($_GET['status'] == 'registered')
                $msg = 'ส่งใบสมัครเรียบร้อย! โปรดรอแอดมินอนุมัติ';
            if ($_GET['status'] == 'approved')
                $msg = 'อนุมัติสมาชิกเรียบร้อย!';
            ?>
            <?php if ($msg): ?>
                <div class="alert alert-info alert-dismissible fade show rounded-4 shadow-sm" role="alert">
                    <i class="bi bi-info-circle-fill me-2"></i> <?= $msg; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <?php
        if (isset($_SESSION['admin_id'])):
            $stmt = $conn->query("SELECT * FROM members WHERE status = 'pending' ORDER BY id DESC");
            $pendings = $stmt->fetchAll();
            if (count($pendings) > 0):
                ?>
                <div class="card border-warning mb-4 shadow-sm">
                    <div class="card-header bg-warning bg-opacity-10 text-warning-emphasis fw-bold">
                        <i class="bi bi-hourglass-split me-2"></i> คำขอรอการอนุมัติ (<?= count($pendings); ?>)
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0 align-middle">
                            <tbody>
                                <?php foreach ($pendings as $row): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <strong><?= htmlspecialchars($row['fullname']); ?></strong><br>
                                            <small class="text-muted"><?= $row['major']; ?> (<?= $row['email']; ?>)</small>
                                        </td>
                                        <td class="text-end pe-4">
                                            <a href="approve.php?id=<?= $row['id']; ?>" class="btn btn-success btn-sm rounded-pill"
                                                onclick="return confirm('ยืนยันรับเข้าชมรม?');">
                                                <i class="bi bi-check-lg"></i> อนุมัติ
                                            </a>
                                            <a href="delete.php?id=<?= $row['id']; ?>"
                                                class="btn btn-outline-danger btn-sm rounded-pill ms-1"
                                                onclick="return confirm('ปฏิเสธคำขอ?');">
                                                <i class="bi bi-x-lg"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; endif; ?>

        <div class="card card-modern">
            <div
                class="card-header bg-gradient-primary text-white p-4 d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="mb-0 fw-bold"><i class="bi bi-people-fill me-2"></i>รายชื่อสมาชิก</h3>
                    <small class="opacity-75">สมาชิกที่ได้รับการยืนยันแล้ว</small>
                </div>
                <?php if (isset($_SESSION['admin_id'])): ?>
                    <a href="form.php" class="btn btn-light btn-rounded fw-bold text-primary shadow-sm">
                        <i class="bi bi-plus-lg me-1"></i> เพิ่มเอง
                    </a>
                <?php endif; ?>
            </div>

            <div class="card-body p-4">
                <?php
                // ดึงเฉพาะคนที่ Approved แล้ว
                $sql = "SELECT * FROM members WHERE status = 'approved' ORDER BY id DESC";
                $stmt = $conn->query($sql);
                $members = $stmt->fetchAll();
                ?>
                <div class="table-responsive">
                    <table class="table table-borderless align-middle">
                        <thead class="border-bottom">
                            <tr>
                                <th>#</th>
                                <th>ชื่อ-นามสกุล</th>
                                <th>สาขา</th>
                                <th>สถานะ</th>
                                <?php if (isset($_SESSION['admin_id'])): ?>
                                    <th class="text-end">Action</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($members as $index => $row): ?>
                                <tr>
                                    <td class="text-muted"><?= $index + 1; ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex justify-content-center align-items-center fw-bold me-3"
                                                style="width: 40px; height: 40px;">
                                                <?= mb_substr($row['fullname'], 0, 1); ?>
                                            </div>
                                            <div>
                                                <div class="fw-bold"><?= htmlspecialchars($row['fullname']); ?></div>
                                                <div class="small text-muted"><?= htmlspecialchars($row['email']); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?= $row['major']; ?></td>
                                    <td><span
                                            class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">Active</span>
                                    </td>

                                    <?php if (isset($_SESSION['admin_id'])): ?>
                                        <td class="text-end">
                                            <a href="form.php?id=<?= $row['id']; ?>"
                                                class="btn btn-light text-warning btn-sm rounded-circle"><i
                                                    class="bi bi-pencil-fill"></i></a>
                                            <a href="delete.php?id=<?= $row['id']; ?>"
                                                class="btn btn-light text-danger btn-sm rounded-circle ms-1"
                                                onclick="return confirm('ลบ?');"><i class="bi bi-trash-fill"></i></a>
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
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="hover-img-card">
                <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
                    alt="Coding Setup">
                <div class="hover-overlay">
                    <div class="hover-content">
                        <i class="bi bi-code-slash fs-2"></i>
                        <div class="fw-bold mt-2">Coding Session</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="hover-img-card">
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
                    alt="Team Collaboration">
                <div class="hover-overlay">
                    <div class="hover-content">
                        <i class="bi bi-people-fill fs-2"></i>
                        <div class="fw-bold mt-2">Teamwork</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="hover-img-card">
                <img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
                    alt="Tech & Servers">
                <div class="hover-overlay">
                    <div class="hover-content">
                        <i class="bi bi-cpu-fill fs-2"></i>
                        <div class="fw-bold mt-2">Technology</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    ```
</body>

</html>