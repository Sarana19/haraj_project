<?php
session_start(); 

// الاتصال بقاعدة البيانات
$conn = new mysqli("localhost", "root", "", "haraj");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// تحقق إن المستخدم عامل تسجيل دخول
if (!isset($_SESSION['user_id'])) {
    die("Please login first.");
}

$user_id = (int) $_SESSION['user_id']; // تأمين ضد الحقن

// جلب الدور (role)
$result = $conn->query("SELECT role FROM users WHERE id = $user_id");
$user   = $result->fetch_assoc();

// الشرط: لو أدمن يروح صفحة الأدمن
if ($user['role'] === 'admin') {
    header("Location: Admin.php");
    exit;
}

// --- لو مش أدمن هيكمل هنا (صفحة البروفايل) ---

// جلب بيانات المتجر
$result = $conn->query("SELECT * FROM users WHERE id = $user_id");
$store  = $result->fetch_assoc();

// جلب عدد الإعلانات
$count_ads = $conn->query("SELECT COUNT(*) as total FROM ads WHERE user_id = $user_id")->fetch_assoc();

// جلب الإعلانات
$ads = $conn->query("SELECT * FROM ads WHERE user_id = $user_id ORDER BY created_at DESC");

?>


<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>الملف الشخصي</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; }
    .cover {
      height: 250px;
      background: linear-gradient(45deg, #4a90e2, #357abd);
      border-radius: .5rem .5rem 0 0;
    }
    .profile-img {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      border: 4px solid #fff;
      margin-top: -60px;
      object-fit: cover;
    }
    .ad-img {
      width: 100%;
      height: 250px;
      object-fit: cover;
      border-bottom: 1px solid #ddd;
    }
  </style>
</head>
<body>
<div class="container my-4">
  <div class="card shadow-sm text-center">
    <!-- صورة الغلاف -->
    <div class="cover"></div>

    <!-- جسم الكارد -->
    <div class="card-body">

      <!-- صف فيه زر + صورة + تقييم -->
      <div class="d-flex justify-content-between align-items-center px-3">
        
        <!-- زر تعديل -->
        <a href="edit_shop.php" class="btn btn-outline-warning btn-sm">تعديل المتجر</a>

        <!-- صورة البروفايل -->
        <img src="<?= $store['image']; ?>" class="profile-img" alt="Profile">

        <!-- تقييم + متابعين -->
        <div class="text-start small">
          <?php
            $rating = (float) $store['rating']; // مثال: 4.2
            $followers = (int) $store['followers'];

            // عرض النجوم
            for ($i=1; $i<=5; $i++) {
              if ($i <= floor($rating)) {
                echo '<i class="bi bi-star-fill text-warning"></i>';
              } elseif ($i - $rating < 1) {
                echo '<i class="bi bi-star-half text-warning"></i>';
              } else {
                echo '<i class="bi bi-star text-warning"></i>';
              }
            }
          ?>
          <span class="ms-2"><?= number_format($rating, 1) ?>/5</span>

          <!-- Progress Bar -->
          <div class="progress mt-1" style="height: 6px; max-width:150px;">
            <div class="progress-bar bg-warning" role="progressbar" 
                style="width: <?= ($rating/5)*100 ?>%;" 
                aria-valuenow="<?= $rating ?>" aria-valuemin="0" aria-valuemax="5">
            </div>
          </div>

          <!-- المتابعين -->
          <div class="mt-1">
            <i class="bi bi-people-fill"></i> <?= $followers ?> متابع
          </div>
        </div>
      </div>

      <!-- الاسم -->
      <h5 class="mt-2 mb-0"><?= htmlspecialchars($store['username']) ?></h5>
      <p class="text-muted mb-1"><?= htmlspecialchars($store['description']) ?></p>

      <!-- عدد السلع -->
      <p class="text-muted small mt-1"><?= $count_ads['total'] ?> سلع</p>

      <!-- قسم الإعلانات -->
      <div class="container my-4">
        <h4 class="mb-3">إعلاناتي</h4>

        <!-- زر إضافة إعلان -->
        <div class="text-end mb-3">
          <a href="add_ad.php" class="btn btn-success btn-sm"> إضافة إعلان جديد</a>
        </div>

        <?php if ($ads->num_rows > 0): ?>
          <div class="row">
            <?php while ($ad = $ads->fetch_assoc()): ?>
  <div class="col-md-6">
    <div class="card mb-3 shadow-sm">
      <img src="<?= $ad['image'] ?: 'default.jpg' ?>" class="ad-img" alt="Ad">
      <div class="card-body">
        <h5 class="card-title"><?= htmlspecialchars($ad['title']) ?></h5>
        <p class="card-text"><?= htmlspecialchars($ad['description']) ?></p>
        
        <!-- السعر -->
        <p class="card-text">
          <strong>السعر:</strong> <?= htmlspecialchars($ad['price']) ?> جنيه
        </p>

        <!-- المكان -->
        <p class="card-text">
          <strong>المكان:</strong> <?= htmlspecialchars($ad['address']) ?>
        </p>

        <!-- رقم الهاتف -->
        <p class="card-text">
          <strong>رقم الهاتف:</strong> <?= htmlspecialchars($ad['phone']) ?>
        </p>

        <!-- الأزرار -->
        <div class="d-flex justify-content-center gap-2 mt-3">
          <!-- زر تعديل -->
          <a href="update_ad.php?id=<?= $ad['id'] ?>" class="btn btn-warning btn-sm">
            تعديل
          </a>

          <!-- زر الحذف -->
          <button class="btn btn-danger btn-sm" onclick="confirmDelete(<?= $ad['id'] ?>)">
            حذف
          </button>
        </div>
      </div>
    </div>
  </div>
<?php endwhile; ?>

          </div>
        <?php else: ?>
          <p class="text-muted">لا يوجد إعلانات بعد.</p>
        <?php endif; ?>
      </div>

    </div>
  </div>
</div>

<!-- نافذة التأكيد -->
<div class="modal fade" id="confirmModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">تأكيد الحذف</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        هل أنت متأكد أنك تريد حذف هذا الإعلان؟
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
        <a id="deleteLink" href="#" class="btn btn-danger">حذف</a>
      </div>
    </div>
  </div>
</div>

<script>
function confirmDelete(adId) {
  const deleteLink = document.getElementById('deleteLink');
  deleteLink.href = "delete_ad.php?id=" + adId;
  const modal = new bootstrap.Modal(document.getElementById('confirmModal'));
  modal.show();
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>