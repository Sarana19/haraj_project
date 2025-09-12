<?php
session_start();

$conn = new mysqli("localhost", "root", "", "haraj");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = (int) $_SESSION['user_id'];
    $ad_id   = (int) $_GET['id'];  // جاي من الرابط edit.php?id=5

    $title  = $conn->real_escape_string($_POST['title']);
    $address = $conn->real_escape_string($_POST['address']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $price = (float) $_POST['price'];
    $description = $conn->real_escape_string($_POST['description']);

    // معالجة الصورة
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
    } else {
        $result = $conn->query("SELECT image FROM users WHERE id=$user_id");
        $old = $result->fetch_assoc();
        $image = $old['image'];
    }


    // هنا الـ UPDATE الصح
    $sql = "UPDATE ads 
            SET user_id = $user_id,
                title = '$title',
                address = '$address',
                phone = '$phone',
                price = $price,
                description = '$description',
                image = '$image'
            WHERE id = $ad_id";

    if ($conn->query($sql)) {
        header("Location: profile.php");
        exit;
    } else {
        echo "خطأ في التعديل: " . $conn->error;
    }
}


// جلب بيانات الاعلان
$ad_id = (int) $_GET['id'];
$result = $conn->query("SELECT * FROM ads WHERE id=$ad_id");
$ad = $result->fetch_assoc();

?>


<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <title>تعديل الاعلان</title>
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
    <h3 class="text-secondary mb-4">تعديل الاعلان</h3>
    <form action="" method="post" enctype="multipart/form-data">

      <!-- adding title -->
      <div class="mb-3">
        <label for="title" class="form-label">عنوان الإعلان</label>
        <input type="text" class="form-control" name="title" id="title" placeholder="مثال: سيارة تويوتا للبيع"  value="<?= $ad['title'] ?>">
      </div>

      <!-- adding image -->
      <div class="mb-3">
        <label for="image" class="form-label">تحميل صورة</label>
        <input type="file" class="form-control" name="image" id="image" >
      </div>

      <!-- adding address -->
      <div class="mb-3">
        <label for="address" class="form-label">المكان</label>
        <input type="text" class="form-control" name="address" id="address" placeholder="مثال: الرياض"  value="<?= $ad['address'] ?>">
      </div>

      <!-- adding phone -->
      <div class="form-check form-switch mb-3">
        <input class="form-check-input" type="checkbox" role="switch" id="showPhone">
        <label class="form-check-label" for="showPhone">رقم الجوال</label>
      </div>
      <div id="phoneContainer" style="display:none;">
        <input type="tel" class="form-control mb-3" name="phone" placeholder="05XXXXXXXX" value="<?= $ad['phone'] ?>">
      </div>

      <!-- adding price -->
      <div class="form-check form-switch mb-3">
        <input class="form-check-input" type="checkbox" role="switch" id="showPrice">
        <label class="form-check-label" for="showPrice">السعر</label>
      </div>
      <div id="priceContainer" style="display:none;">
        <input type="number" class="form-control mb-3" name="price" placeholder="1000" value="<?= $ad['price'] ?>">
      </div>

      <!-- adding description -->
      <div class="form-floating mb-3">
        <textarea class="form-control" name="description" id="description" style="height:150px"><?= $ad['description'] ?></textarea>
        <label for="description">التفاصيل</label>
      </div>

      <!-- submit ad -->
      <button type="submit" class="btn btn-primary w-100">تعديل الإعلان</button>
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