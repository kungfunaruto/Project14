<?php
session_start();
header('Content-Type: application/json'); // ✅ บอกชัด ๆ ว่าส่ง JSON กลับ
require "dbconnect.php";

$action = $_POST['action'] ?? '';

if($action === "register"){
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $passwordConfirm = $_POST['password-confirm'];

    if($password !== $passwordConfirm){
        echo json_encode([
            "status" => "error",
            "message" => "Passwords do not match"
        ]);
        exit;
    }

    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO user_db (username,email,password,member) VALUES (?,?,?,'Standard')");
    $stmt->bind_param("sss",$username,$email,$hashed);

    if($stmt->execute()){
         echo json_encode([
            "status" => "success",
            "message" => "Successful membership application",
            "username" => $username
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "This account is already in use"
        ]);
    }
    $stmt->close();
    exit;

} elseif($action === "login") {
    $input = $_POST['username']; // อาจเป็น username หรือ email
    $_SESSION['member'] = $row['member'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, username, password, member, rating FROM user_db WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $input, $input);
    $stmt->execute();
    $res = $stmt->get_result();

    if($res->num_rows === 1){
        $row = $res->fetch_assoc();
        if(password_verify($password, $row['password'])){
            $_SESSION['username'] = $row['username'];
            $_SESSION['member'] = $row['member'];
            $_SESSION['rating'] = $row['rating'];
            echo json_encode([
                "status" => "success",
                "username" => $row['username'],  
                "member" => $row['member'],
                "rating" => $row['rating']
            ]);
        } else {
            echo json_encode([
                "status" => "error",
                "message" => "Password is incorrect"
            ]);
        }
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "User account not found"
        ]);
    }
    $stmt->close();
    exit;
}

$conn->close();