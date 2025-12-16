<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // ดึงข้อมูล Admin จากฐานข้อมูล
    $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // ตรวจสอบรหัสผ่าน (ใช้ password_verify เพื่อความปลอดภัย)
    // หมายเหตุ: สำหรับการทดสอบครั้งแรก ถ้าใน DB ยังไม่มีข้อมูล ให้ใช้รหัส 'admin' / '1234'
    // ถ้าคุณยังไม่ได้ Insert ข้อมูลที่ Hash แล้ว ให้ข้ามบรรทัด password_verify ไปใช้ if($password == '1234') ชั่วคราวได้
    // แต่วิธีที่ถูกต้องคือ:

    if ($user && password_verify($password, $user['password'])) {
        // Login สำเร็จ!
        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_name'] = $user['username'];
        header("Location: index.php");
    } else {
        // Login พลาด
        header("Location: login.php?error=1");
    }
}

// --- แถม: โค้ดลับสำหรับสร้าง Admin คนแรก (ถ้ารันไฟล์นี้ตรงๆ จะโชว์ Hash ให้เห็น) ---
// $passHash = password_hash("1234", PASSWORD_DEFAULT);
// echo "Hash ของ 1234 คือ: " . $passHash;
// คุณเอาค่า Hash ที่ได้ ไปใส่ใน SQL Insert ได้เลย
?>