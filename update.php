<?php
$conn = new mysqli("localhost", "root", "", "haraj");

// استلام القيم الجديدة
$name  = $_POST['username'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$desc  = $_POST['description'];

// تحديث البيانات
$conn->query("UPDATE users SET username='$name', email='$email', phone='$phone', description='$desc' WHERE id=1");

// رجوع للصفحة
header("Location: profile.php");
exit;
?>
