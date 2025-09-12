<?php
session_start();
require 'db.php';


$user_id = $_SESSION['user_id'] ?? 1; 

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload'])) {
    $title       = trim($_POST['title']);
    $description = trim($_POST['description']);
    $price       = !empty($_POST['price']) ? $_POST['price'] : 0.00;
    $location    = trim($_POST['location']);
    $category_id = $_POST['category_id'];

    try {
        // إدخال الإعلان في جدول ads
        $stmt = $pdo->prepare("
            INSERT INTO ads (title, description, price, location, user_id, category_id) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$title, $description, $price, $location, $user_id, $category_id]);

        // آخر id اتسجل
        $ad_id = $pdo->lastInsertId();

        // رفع الصورة لو فيه
        if (!empty($_FILES['image']['name'])) {
            $imageName = $_FILES['image']['name'];
            $imageTmp  = $_FILES['image']['tmp_name'];
            $target    = "uploads/" . time() . "_" . basename($imageName);

            // ننقل الصورة
            if (move_uploaded_file($imageTmp, $target)) {
                $stmtImg = $pdo->prepare("INSERT INTO ad_images (ad_id, image_url) VALUES (?, ?)");
                $stmtImg->execute([$ad_id, $target]);
            }
        }

        
        header("Location: index.php"); 
        exit();

    } catch (PDOException $e) {
        echo "خطأ: " . $e->getMessage();
    }
}
