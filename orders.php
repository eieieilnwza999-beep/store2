<?php
session_start();
include "db.php";

// ตรวจสอบสิทธิ์พนักงาน
if(!isset($_SESSION['admin'])){
    echo "<div style='text-align:center; margin-top:50px; font-family:sans-serif;'>";
    echo "<h3 style='color:red;'>เฉพาะพนักงานเท่านั้น</h3>";
    echo "<a href='admin_login.html'>กลับไปหน้าล็อกอินพนักงาน</a>";
    echo "</div>";
    exit();
}

// เพิ่ม ORDER BY เพื่อให้รายการใหม่สุดขึ้นก่อน
$sql = "SELECT users.firstname, users.lastname, users.phone, users.address,
        orders.quantity, orders.order_date
        FROM orders
        JOIN users ON orders.user_id = users.id
        ORDER BY orders.order_date DESC";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบจัดการหลังร้าน - รายการสั่งซื้อ</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .page-header {
            text-align: center;
            color: #1b5e20;
            margin-top: 40px;
        }
        .logout-box {
            text-align: center;
            margin-top: 30px;
            margin-bottom: 50px;
        }
    </style>
</head>
<body>

    <h2 class="page-header">📋 รายการสั่งซื้อถุงเพาะช่ำทั้งหมด</h2>

    <table>
        <tr>
            <th>ชื่อลูกค้า</th>
            <th>เบอร์โทร</th>
            <th>ที่อยู่จัดส่ง</th>
            <th>จำนวน (ถุง)</th>
            <th>วัน-เวลาที่สั่ง</th>
        </tr>

        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()){
                
                $name = htmlspecialchars($row['firstname'] . " " . $row['lastname']);
                $phone = htmlspecialchars($row['phone']);
                $address = htmlspecialchars($row['address']);
                $quantity = htmlspecialchars($row['quantity']);
                $date = htmlspecialchars($row['order_date']);

                echo "<tr>
                        <td>{$name}</td>
                        <td>{$phone}</td>
                        <td>{$address}</td>
                        <td>{$quantity}</td>
                        <td>{$date}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5' style='text-align: center; color: #777;'>ยังไม่มีรายการสั่งซื้อในระบบ</td></tr>";
        }
        ?>

    </table>

    <div class="logout-box">
        <a href="admin_logout.php" style="color: #d32f2f; font-size: 16px;">[ ออกจากระบบพนักงาน ]</a>
    </div>

</body>
</html>