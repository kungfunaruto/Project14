<?php
$conn = new mysqli("localhost","root","","Project_14");
if($conn->connect_error){
    echo json_encode(["error"=>"เชื่อมต่อฐานข้อมูลล้มเหลว"]);
    exit;
}
?>