<?php
require_once 'db.php';
$id = isset($_GET['id']) ? $_GET['id'] : null;
$member = null;
if ($id) {
    $stmt = $conn->prepare("SELECT * FROM members WHERE id = ?");
    $stmt->execute([$id]);
    $member = $stmt->fetch();
}
require_once 'db.php';

// เช็คว่าถ้าไม่มี Session Admin ให้ดีดกลับไปหน้า Login ทันที
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Member</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container mt-5" style="max-width: 550px;">
        <div class="card card-modern shadow-lg">
            <div class="card-header bg-white border-0 pt-4 pb-0 text-center">
                <div class="d-inline-flex justify-content-center align-items-center rounded-circle bg-primary bg-opacity-10 text-primary mb-3"
                    style="width: 60px; height: 60px;">
                    <i class="bi <?= $id ? 'bi-pencil-square' : 'bi-person-plus-fill'; ?> fs-3"></i>
                </div>
                <h4 class="fw-bold"><?= $id ? 'แก้ไขข้อมูล' : 'ลงทะเบียนสมาชิกใหม่'; ?></h4>
                <p class="text-muted small">กรอกข้อมูลให้ครบถ้วนเพื่อบันทึกลงระบบ</p>
            </div>
            <div class="card-body p-4">
                <form action="save.php" method="POST">
                    <input type="hidden" name="id" value="<?= $member['id'] ?? ''; ?>">

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">ชื่อ-นามสกุล</label>
                        <input type="text" name="fullname" class="form-control form-control-lg bg-light border-0 fs-6"
                            required value="<?= $member['fullname'] ?? ''; ?>" placeholder="ระบุชื่อจริง...">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">อีเมล</label>
                        <input type="email" name="email" class="form-control form-control-lg bg-light border-0 fs-6"
                            required value="<?= $member['email'] ?? ''; ?>" placeholder="name@example.com">
                    </div>

                    <div class="row">
                        <div class="col-md-7 mb-3">
                            <label class="form-label text-muted small fw-bold">สาขาวิชา</label>
                            <select name="major" class="form-select form-select-lg bg-light border-0 fs-6" required>
                                <option value="">เลือกสาขา...</option>
                                <?php
                                $majors = ['SE : วิศวกรรมซอฟต์แวร์', 'CS : วิทยาการคอมพิวเตอร์', 'IT : เทคโนโลยีสารสนเทศ'];
                                foreach ($majors as $m) {
                                    $val = explode(' : ', $m)[1]; // เก็บค่าแค่ชื่อสาขา
                                    $selected = ($member['major'] ?? '') == $val ? 'selected' : '';
                                    echo "<option value='$val' $selected>$m</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-5 mb-3">
                            <label class="form-label text-muted small fw-bold">ปีการศึกษา</label>
                            <input type="number" name="academic_year"
                                class="form-control form-control-lg bg-light border-0 fs-6" required
                                value="<?= $member['academic_year'] ?? date('Y') + 543; ?>">
                        </div>
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill shadow-sm">
                            <i class="bi bi-save me-2"></i>บันทึกข้อมูล
                        </button>
                        <a href="index.php" class="btn btn-light btn-lg rounded-pill text-muted">ยกเลิก</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>