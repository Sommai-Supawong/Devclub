<?php require_once 'db.php'; ?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สมัครสมาชิกชมรม</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="bg-light">
    <div class="container mt-5" style="max-width: 500px;">
        <div class="card card-modern shadow-lg border-0">
            <div class="card-header bg-success text-white text-center py-4">
                <h3>📝 สมัครสมาชิก DevClub</h3>
                <p class="mb-0 small">กรอกข้อมูลเพื่อส่งคำขอเข้าร่วมชมรม</p>
            </div>
            <div class="card-body p-4">
                <form action="register_db.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">ชื่อ-นามสกุล</label>
                        <input type="text" name="fullname" class="form-control bg-light border-0" required
                            placeholder="นาย สมชาย ใจดี">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">อีเมล</label>
                        <input type="email" name="email" class="form-control bg-light border-0" required
                            placeholder="name@example.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">สาขาวิชา</label>
                        <select name="major" class="form-select bg-light border-0" required>
                            <option value="">-- เลือกสาขา --</option>
                            <option value="วิศวกรรมซอฟต์แวร์">วิศวกรรมซอฟต์แวร์</option>
                            <option value="วิทยาการคอมพิวเตอร์">วิทยาการคอมพิวเตอร์</option>
                            <option value="เทคโนโลยีสารสนเทศ">เทคโนโลยีสารสนเทศ</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold">ปีการศึกษา</label>
                        <input type="number" name="academic_year" class="form-control bg-light border-0" required
                            value="<?= date('Y') + 543; ?>">
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-success btn-lg rounded-pill shadow-sm">ส่งใบสมัคร</button>
                    </div>
                    <div class="text-center mt-3">
                        <a href="index.php" class="text-decoration-none text-muted small">กลับหน้าหลัก</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>