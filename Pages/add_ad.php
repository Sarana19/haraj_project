<?php
session_start();

$conn = new mysqli("localhost", "root", "", "haraj");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $destination = "";
  $image_added = false;
  if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] == 0) {
        $folder = "uploads/ads";
        if (!is_dir($folder)){
            mkdir($folder, 0777, true);
        }
        $fileName = time() . "_" . basename($_FILES['image']['name']);
        $destination = $folder . "/" . $fileName;
        move_uploaded_file($_FILES['image']['tmp_name'], $destination);
        $image_added = true;
    }
    if ($image_added) {
      $image = $destination;
    }

    $user_id = $_SESSION['user_id'];
    $adSection = isset($_POST['adSection']) ? $_POST['adSection'] : '';
    $title  = isset($_POST['title']) ? $_POST['title'] : '';
    $address = isset($_POST['address']) ? $_POST['address'] : '';
    $phone = isset($_POST['phone']) ? $_POST['phone'] : null;
    $price = isset($_POST['price']) ? $_POST['price'] : null;
    $description = isset($_POST['description']) ? $_POST['description'] : '';
    $conn->query("INSERT INTO ads (user_id, adSection, title, address, phone, price, description, image) 
                  VALUES ($user_id, '$adSection', '$title', '$address', '$phone', '$price', '$description', '$image')");

    header("Location: profile.php");
    exit;
}
?>


<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <title>إضافة إعلان | معرض إلكتروني</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <style>
    body { background-color: #f2f4fa; }
    .container-form {
      background: #fff;
      border-radius: 20px;
      padding: 30px;
      margin-top: 40px;
    }
  </style>
</head>
<body dir="rtl">
<div class="container my-5">
  <div class="container-form">
    <h3 class="text-secondary mb-4">إضافة إعلان جديد</h3>
    <form action="" method="post" enctype="multipart/form-data">
      
      <!-- select section -->
      <div class="mb-3">
        <label for="adSection" class="form-label">نوع العرض</label>
        <select class="form-select" name="adSection" id="adSection" required>
          <option value="">اختر نوع العرض</option>
          <option value="Cars">سيارات</option>
          <option value="Real_Estate">عقارات</option>
          <option value="Devices">أجهزة</option>
          <option value="Furniture">أثاث</option>
          <option value="Services">خدمات</option>
          <option value="Animals">مواشي</option>
          <option value="Foods">أطعمة</option>
          <option value="Jobs">وظائف</option>
          <option value="Fashion">أزياء</option>
          <option value="Losts">مفقودات</option>
          <option value="Games">ألعاب</option>
        </select>
      </div>

      <!-- adding title -->
      <div class="mb-3">
        <label for="title" class="form-label">عنوان الإعلان</label>
        <input type="text" class="form-control" name="title" id="title" placeholder="مثال: سيارة تويوتا للبيع" required>
      </div>

      <!-- adding image -->
      <div class="mb-3">
        <label for="image" class="form-label">تحميل صورة</label>
        <input type="file" class="form-control" name="image" id="image" required>
      </div>

      <!-- adding address -->
      <div class="mb-3">
        <label for="address" class="form-label">المكان</label>
        <input type="text" class="form-control" name="address" id="address" placeholder="مثال: الرياض" required>
      </div>

      <!-- adding phone -->
      <div class="form-check form-switch mb-3">
        <input class="form-check-input" type="checkbox" role="switch" id="showPhone">
        <label class="form-check-label" for="showPhone">إضافة رقم الجوال</label>
      </div>
      <div id="phoneContainer" style="display:none;">
        <input type="tel" class="form-control mb-3" name="phone" placeholder="05XXXXXXXX">
      </div>

      <!-- adding price -->
      <div class="form-check form-switch mb-3">
        <input class="form-check-input" type="checkbox" role="switch" id="showPrice">
        <label class="form-check-label" for="showPrice">إضافة سعر</label>
      </div>
      <div id="priceContainer" style="display:none;">
        <input type="number" class="form-control mb-3" name="price" placeholder="1000">
      </div>

      <!-- adding description -->
      <div class="form-floating mb-3">
        <textarea class="form-control" name="description" id="description" style="height:150px" required></textarea>
        <label for="description">التفاصيل</label>
      </div>

      <!-- submit ad -->
      <button type="submit" class="btn btn-primary w-100">إنشاء الإعلان</button>
    </form>
  </div>
</div>

<script>
  // phone
  document.getElementById("showPhone").addEventListener("change", function(){
    document.getElementById("phoneContainer").style.display = this.checked ? "block" : "none";
  });

  // price
  document.getElementById("showPrice").addEventListener("change", function(){
    document.getElementById("priceContainer").style.display = this.checked ? "block" : "none";
  });
</script>
</body>
</html>
