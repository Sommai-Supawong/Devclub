<?php
require_once 'db.php';

// เช็คว่าเป็นแอดมินหรือไม่
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    try {
        // อัปเดตสถานะเป็น approved
        $stmt = $conn->prepare("UPDATE members SET status = 'approved' WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: index.php?status=approved");
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>