<?php
header('Content-Type: application/json');
require "dbconnect.php";

if(!isset($_GET['username'])){
    echo json_encode(["error"=>"ยังไม่ได้ล็อกอิน"]);
    exit;
}

$username = $_GET['username'];



$stmt = $conn->prepare("SELECT username, email, rating, member FROM user_db WHERE username=?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();

echo json_encode($result);
$conn->close();