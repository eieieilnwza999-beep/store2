<?php
session_start();
include "db.php";

$phone = $_POST['phone'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE phone='$phone'";
$result = $conn->query($sql);

if($result->num_rows > 0){
    $user = $result->fetch_assoc();
    if(password_verify($password,$user['password'])){
        $_SESSION['user_id'] = $user['id'];
        header("Location: order.php");
    }else{
        echo "รหัสผิด";
    }
}else{

    echo "ไม่พบผู้ใช้";

}
?>