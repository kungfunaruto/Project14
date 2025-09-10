<?php
header("Content-Type: application/json; charset=UTF-8");
require "dbconnect.php";

$id = intval($_POST['id'] ?? 0);
$username = $_POST['username'] ?? '';
$email = $_POST['email'] ?? '';
$rating = intval($_POST['rating'] ?? 0);
$member = $_POST['member'] ?? '';

if ($id <= 0) {
    echo json_encode(["status"=>"error","message"=>"ID ไม่ถูกต้อง"]);
    exit;
}

// ตรวจสอบ username ซ้ำ
$stmt = $conn->prepare("SELECT id FROM User_db WHERE username=? AND id<>?");
$stmt->bind_param("si",$username,$id);
$stmt->execute();
$res = $stmt->get_result();
if($res->num_rows > 0){
    echo json_encode(["status"=>"error","message"=>"Username นี้ถูกใช้แล้ว"]);
    exit;
}

// ตรวจสอบ email ซ้ำ
$stmt = $conn->prepare("SELECT id FROM User_db WHERE email=? AND id<>?");
$stmt->bind_param("si",$email,$id);
$stmt->execute();
$res = $stmt->get_result();
if($res->num_rows > 0){
    echo json_encode(["status"=>"error","message"=>"Email นี้ถูกใช้แล้ว"]);
    exit;
}

// อัปเดตข้อมูล
$stmt = $conn->prepare("UPDATE User_db SET username=?, email=?, rating=?, member=? WHERE id=?");
$stmt->bind_param("ssisi",$username,$email,$rating,$member,$id);

if($stmt->execute()){
    echo json_encode(["status"=>"success"]);
}else{
    echo json_encode(["status"=>"error","message"=>$stmt->error]);
}

$stmt->close();
$conn->close();
?>