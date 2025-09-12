<?php
$conn = new mysqli("localhost", "root", "", "haraj");

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $conn->query("DELETE FROM ads WHERE id=$id");
}

// رجوع للملف الشخصي بعد الحذف
header("Location: profile.php");
exit;
?>