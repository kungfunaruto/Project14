<?php
header("Content-Type: application/json; charset=UTF-8");
require "dbconnect.php";

// ตรวจสอบว่ามี id ที่ส่งมาหรือไม่
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["id"])) {
    $id = intval($_POST["id"]);

    // เตรียม SQL แบบ prepared statement เพื่อป้องกัน SQL Injection
    $stmt = $conn->prepare("DELETE FROM User_db WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "ลบผู้ใช้เรียบร้อยแล้ว"]);
    } else {
        echo json_encode(["status" => "error", "message" => "เกิดข้อผิดพลาดในการลบ"]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
}
?>