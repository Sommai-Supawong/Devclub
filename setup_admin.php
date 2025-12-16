<?php
require_once 'db.php';

try {
    // 1. สร้างตาราง admins (ถ้ายังไม่มี)
    $sql_create = "CREATE TABLE IF NOT EXISTS admins (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->exec($sql_create);
    echo "✅ สร้างตาราง admins สำเร็จ!<br>";

    // 2. สร้าง User Admin (รหัส: 1234)
    $username = 'admin';
    $password = '1234';
    $password_hashed = password_hash($password, PASSWORD_DEFAULT); // เข้ารหัสรหัสผ่าน

    // เช็คก่อนว่ามี admin หรือยัง
    $stmt = $conn->prepare("SELECT COUNT(*) FROM admins WHERE username = ?");
    $stmt->execute([$username]);

    if ($stmt->fetchColumn() == 0) {
        $stmt = $conn->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
        $stmt->execute([$username, $password_hashed]);
        echo "✅ เพิ่มผู้ใช้: <strong>$username</strong> / รหัสผ่าน: <strong>$password</strong> สำเร็จ!<br>";
    } else {
        echo "ℹ️ มีผู้ใช้ $username อยู่แล้ว (ไม่ต้องเพิ่มใหม่)<br>";
    }

    echo "<br><a href='login.php'>👉 คลิกที่นี่เพื่อไปหน้า Login</a>";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>