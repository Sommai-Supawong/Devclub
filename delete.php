<?php
require_once 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    try {
        $stmt = $conn->prepare("DELETE FROM members WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: index.php?status=deleted");
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    header("Location: index.php");
}
require_once 'db.php';

// เช็คว่าถ้าไม่มี Session Admin ให้ดีดกลับไปหน้า Login ทันที
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
?>