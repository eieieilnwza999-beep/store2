<?php
session_start();
include "db.php";


if(!isset($_SESSION['user_id'])){
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สั่งซื้อถุงเพาะช่ำ - Soil Shop</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="form">
        <h2>สั่งซื้อถุงคลุมดิน</h2>
        <form action="save_order.php" method="POST">
            <label for="quantity">จำนวนถุงที่ต้องการ</label>
            <input type="number" id="quantity" name="quantity" min="1" required>

            <button type="submit">ยืนยันการสั่งซื้อ</button>
            <br>
            <a href="logout.php" style="color: #e53935;">ออกจากระบบ</a>
        </form>
    </div>

</body>
</html>