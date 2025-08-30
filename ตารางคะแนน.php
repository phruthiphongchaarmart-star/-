<?php
$servername = "localhost";
$username = "root";
$password = ""; // ไม่ต้องใส่รหัสผ่าน
$db = "โปรเจคทําตาราง"; // แก้ไขชื่อฐานข้อมูลของคุณที่นี่

// สร้างการเชื่อมต่อ
$conn = mysqli_connect($servername, $username, $password, $db);

// ตรวจสอบการเชื่อมต่อ
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully";

?>