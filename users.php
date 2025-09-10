<?php
session_start();
header("Content-Type: application/json; charset=UTF-8");
require "dbconnect.php";

if ($_SESSION['member'] !== 'admin') {
    http_response_code(403); // Forbidden
    echo "Access denied";
    exit;
}

// ดึงข้อมูลผู้ใช้ทั้งหมด
$res = $conn->query("SELECT id, username, email, member, rating FROM User_db ORDER BY id ASC");
$users = $res->fetch_all(MYSQLI_ASSOC);

echo json_encode($users);
?>