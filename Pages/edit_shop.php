<?php
session_start();
// الاتصال بقاعدة البيانات
$conn = new mysqli("localhost", "root", "", "haraj");

// جلب بيانات المتجر (هنا نفترض id=2)
$user_id = (int) $_SESSION['user_id'];
$result = $conn->query("SELECT * FROM users WHERE id=$user_id");
$store = $result->fetch_assoc();
?>


<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>تعديل المتجر</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { 
      background-color: #f8f9fa;
      margin: 0;
    }
    .profile-card {
      padding: 14px;
      border-radius: 12px;
      background: #fff;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .profile-img {
      width: 150px;
      height: 150px;
      border-radius: 50%;
      object-fit: cover;
      border: 4px solid #ddd;
    }
    .form-label { font-weight: bold; }
  </style>
</head>
<body>

<div class="container my-5">
  <div class="profile-card">
    <form method="POST" action="update_shop.php" enctype="multipart/form-data">
      <div class="row align-items-center">
        
        <!-- صورة المتجر -->
        <div class="col-md-4 text-center mb-3 mb-md-0">
          <img src="<?= $store['image'] ?>" alt="صورة المتجر" class="profile-img mb-3">
          <input type="file" name="image" class="form-control form-control-sm">
        </div>

        <!-- بيانات المتجر -->
        <div class="col-md-8">
          <div class="mb-3">
            <label class="form-label">اسم المتجر</label>
            <input type="text" name="username" class="form-control" value="<?= $store['username'] ?>">
          </div>

          <div class="mb-3">
            <label class="form-label">البريد الإلكتروني</label>
            <input type="email" name="email" class="form-control" value="<?= $store['email'] ?>">
          </div>

          <div class="mb-3">
            <label class="form-label">رقم الهاتف</label>
            <input type="text" name="phone" class="form-control" value="<?= $store['phone'] ?>">
          </div>

          <div class="mb-3">
            <label class="form-label">وصف المتجر</label>
            <textarea name="description" class="form-control" rows="3"><?= $store['description'] ?></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label">موقع المتجر</label><br>
            <a href="https://www.google.com/maps" target="_blank" class="btn btn-outline-success">
              حدد موقع المتجر على الخريطة
            </a>
          </div>

          <div class="d-flex justify-content-end gap-2">
            <a href="profile.php" class="btn btn-secondary">إلغاء</a>
            <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
          </div>
        </div>
        
      </div>
    </form>
  </div>
</div>
</body>
</html>