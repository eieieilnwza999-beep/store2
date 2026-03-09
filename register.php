<?php

include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $password = $_POST['password'];

   
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

   
    $stmt = $conn->prepare("INSERT INTO users (firstname, lastname, phone, address, password) VALUES (?, ?, ?, ?, ?)");
    
   
    $stmt->bind_param("sssss", $firstname, $lastname, $phone, $address, $hashed_password);

    if ($stmt->execute()) {
        $message = "<div style='color: #2e7d32; background: #e8f5e9; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center;'>สมัครสมาชิกสำเร็จ! กรุณาเข้าสู่ระบบ</div>";
    } else {
        $message = "<div style='color: red; text-align: center;'>เกิดข้อผิดพลาด: " . $conn->error . "</div>";
    }
    
    $stmt->close();
}
?>