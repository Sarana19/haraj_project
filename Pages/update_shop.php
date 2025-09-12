<?php
session_start();
$conn = new mysqli("localhost", "root", "", "haraj");

// استلام القيم الجديدة
$destination = "";
$image_added = false;

if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] == 0) {
    $folder = "uploads";
    if (!is_dir($folder)){
        mkdir($folder, 0777, true);
    }
    $fileName = time() . "_" . basename($_FILES['image']['name']);
    $destination = $folder . "/" . $fileName;
    move_uploaded_file($_FILES['image']['tmp_name'], $destination);
    $image_added = true;
}

$name  = $_POST['username'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$desc  = $_POST['description'];

// لو مفيش صورة جديدة => احتفظ بالقديمة
$user_id = (int) $_SESSION['user_id'];
if ($image_added) {
    $image = $destination;
} else {
    
    $result = $conn->query("SELECT image FROM users WHERE id=$user_id");
    $old = $result->fetch_assoc();
    $image = $old['image'];
}

// تحديث البيانات باستخدام Prepared Statement
$stmt = $conn->prepare("UPDATE users SET image=?, username=?, email=?, phone=?, description=? WHERE id=$user_id");
$stmt->bind_param("sssss", $image, $name, $email, $phone, $desc);
$stmt->execute();

// رجوع للصفحة
header("Location: profile.php");
exit;
?>

