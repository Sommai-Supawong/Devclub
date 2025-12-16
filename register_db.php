<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $major = $_POST['major'];
    $academic_year = $_POST['academic_year'];

    // กำหนดสถานะเริ่มต้นเป็น pending
    $status = 'pending';

    try {
        $stmt = $conn->prepare("INSERT INTO members (fullname, email, major, academic_year, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$fullname, $email, $major, $academic_year, $status]);

        // ส่งกลับไปหน้าแรกพร้อมแจ้งเตือน
        header("Location: index.php?status=registered");
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>