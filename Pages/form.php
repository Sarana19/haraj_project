<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id']; 

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload'])) {
    $title       = trim($_POST['title']);
    $description = trim($_POST['description']);
    $price       = !empty($_POST['price']) ? $_POST['price'] : 0.00;
    $location    = trim($_POST['location']);
    $category_id = $_POST['category_id'];

    try {
        // Insert Ad
        $stmt = $pdo->prepare("INSERT INTO ads (title, description, price, location, user_id, category_id) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $description, $price, $location, $user_id, $category_id]);

        $ad_id = $pdo->lastInsertId();

        // Upload image
        if (!empty($_FILES['image']['name'])) {
            $imageName = $_FILES['image']['name'];
            $imageTmp  = $_FILES['image']['tmp_name'];
            $target    = "uploads/" . time() . "_" . basename($imageName);

            if (move_uploaded_file($imageTmp, $target)) {
                $stmtImg = $pdo->prepare("INSERT INTO ad_images (ad_id, image_url) VALUES (?, ?)");
                $stmtImg->execute([$ad_id, $target]);
            }
        }

        // Redirect to homepage after success
        header("Location: index.php");
        exit();

    } catch (PDOException $e) {
        echo "خطأ: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <title>إضافة إعلان | معرض إلكتروني</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body { background-color: #f2f4fa; }
    .container-form {
      background: #fff;
      border-radius: 20px;
      padding: 30px;
      margin-top: 40px;
    }
    .show-all-products{
      display: flex;
      justify-content: center;
      text-decoration: none;
    }
  </style>
</head>
<body dir="rtl">

<!-- ==================== Navbar Section ==================== -->
<nav class="navbar navbar-expand-lg navbar-light bg-light" id="mainNavbar">
  <div class="container-fluid d-flex justify-content-between align-items-center">
    <!-- Website Logo / Brand -->
    <a class="navbar-brand" id="brandName" href="HomePage.php">حراج</a>
    
    <!-- Right side buttons -->
    <div class="d-flex gap-1">
      <?php if (isset($_SESSION['user_id'])): ?>
        <!-- User Dropdown -->
        <div class="dropdown">
          <button class="btn btn-custom dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-person-circle"></i> 
            <?php echo htmlspecialchars($_SESSION['username'] ?? 'User'); ?>
          </button>
          <ul class="dropdown-menu text-end">
            <li><a class="dropdown-item" href="profile.php">الملف الشخصي</a></li>            
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="logout.php">تسجيل خروج</a></li>
          </ul>
        </div>
      <?php else: ?>
        <!-- Login Button -->
        <button class="btn btn-custom btn-login" id="loginBtn" onclick="window.location.href='login.php'">
          <i class="bi bi-box-arrow-in-left"></i> دخول
        </button>
      <?php endif; ?>

      <!-- Language Button -->
      <button class="btn btn-custom chervon-down" id="langBtn">EN</button>
      <!-- Theme Button -->
      <button id="themeBtn" class="btn btn-custom">
        <i id="themeIcon" class="bi bi-moon-fill"></i>
      </button>
    </div>
  </div>
</nav>
<!-- ==================== End Navbar Section ==================== -->

<!-- ==================== Add New Ad Form ==================== -->
<div class="container my-5">
  <div class="container-form">
    <h3 class="text-secondary mb-4">إضافة إعلان جديد</h3>
    <form action="form.php" method="post" enctype="multipart/form-data">
      
      <!-- Category -->
      <div class="mb-3">
        <label for="category_id" class="form-label">نوع العرض</label>
        <select class="form-select" name="category_id" id="category_id" required>
          <option value="">اختر نوع العرض</option>
          <?php
            $result = $pdo->query("SELECT id, name FROM categories");
            foreach ($result as $row) {
              echo "<option value='".$row['id']."'>".$row['name']."</option>";
            }
          ?>
        </select>
      </div>

      <!-- Title -->
      <div class="mb-3">
        <label for="title" class="form-label">عنوان الإعلان</label>
        <input type="text" class="form-control" name="title" id="title" required>
      </div>

      <!-- Image Upload -->
      <div class="mb-3">
        <label for="image" class="form-label">تحميل صورة</label>
        <input type="file" class="form-control" name="image" id="image" required>
      </div>

      <!-- Location -->
      <div class="mb-3">
        <label for="location" class="form-label">المكان</label>
        <input type="text" class="form-control" name="location" id="location" required>
      </div>

      <!-- Price -->
      <div class="mb-3">
        <label for="price" class="form-label">السعر</label>
        <input type="number" class="form-control" name="price" placeholder="1000" required>
      </div>

      <!-- Description -->
      <div class="form-floating mb-3">
        <textarea class="form-control" name="description" id="description" style="height:150px" required></textarea>
        <label for="description">التفاصيل</label>
      </div>

      <!-- Submit Ad -->
      <button type="submit" name="upload" class="btn btn-primary w-100">إنشاء الإعلان</button>
    </form>
  </div>
</div>
<!-- ==================== End Add New Ad Form ==================== -->

<!-- ==================== Footer Section ==================== -->
<footer class="site-footer mt-5" id="footer">
  <div class="container py-5">
    <div class="row text-end">
      
      <!-- Website Info -->
      <div class="col-md-4 mb-3">
        <h5 id="footerTitle">حراج</h5>
        <p id="footerDesc">منصة للإعلانات المبوبة لبيع وشراء كل شيء بسهولة وسرعة.</p>
      </div>

      <!-- Quick Links -->
      <div class="col-md-4 mb-3">
        <h5 id="quickLinksTitle">روابط سريعة</h5>
        <ul class="list-unstyled quick-links d-flex flex-wrap gap-3">
          <li><a href="#">الرئيسية</a></li>
          <li><a href="#">إضافة إعلان</a></li>
          <li><a href="#">تواصل معنا</a></li>
          <li><a href="#">عن حراج</a></li>
        </ul>
      </div>

      <!-- Social Media Links -->
      <div class="col-md-4 mb-3 left">
        <h5 id="followUs">تابعنا</h5>
        <a href="#" class="me-2"><i class="bi bi-facebook"></i></a>
        <a href="#" class="me-2"><i class="bi bi-twitter"></i></a>
        <a href="#" class="me-2"><i class="bi bi-instagram"></i></a>
        <a href="#"><i class="bi bi-envelope"></i></a>
      </div>
    </div>

    <!-- Copyright -->
    <div class="text-center mt-3">
      <small id="copyRight">© 2025 جميع الحقوق محفوظة | حراج</small>
    </div>
  </div>
</footer>
<!-- ==================== End Footer Section ==================== -->

</body>
</html>

