<?php
// الاتصال بقاعدة البيانات
$conn = new mysqli("localhost", "root", "", "haraj");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// إحصائيات عامة
$totalMembers    = $conn->query("SELECT COUNT(*) as users FROM users")->fetch_assoc();
$totalItems      = $conn->query("SELECT COUNT(*) as ads FROM ads")->fetch_assoc();

// آخر 5 أعضاء
$latestUsers = $conn->query("SELECT username FROM users ORDER BY id DESC LIMIT 5");

// آخر 5 منتجات
$latestItems = $conn->query("SELECT id, title FROM ads ORDER BY id DESC LIMIT 5");

?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>لوحة تحكم</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    body { background:#f5f5f7; font-family: 'Segoe UI', Tahoma, Arial, sans-serif; }
    .hero-title { font-size:42px; font-weight:700; color:#4a4a4a; text-align:center; margin:30px 0; }
    .stat-card { border-radius:14px; color:#fff; padding:22px; }
    .stat-card .icon { font-size:44px; opacity:0.9 }
    .stat-number { font-size:32px; font-weight:700 }
    .card-rounded { border-radius:12px; }

    /* ألوان البوكسات */
    .bg-blue { background:#2da5e2 }
    .bg-red { background:#c94b3a }
    .bg-orange { background:#d8751a }
    .bg-purple { background:#7a4fb3 }

    .list-light { background:#fff; border-radius:8px; box-shadow:0 1px 0 rgba(0,0,0,0.03); }
    .list-item { padding:12px 16px; border-bottom:1px solid #f0f0f0; }
    .list-item:last-child{ border-bottom:0 }
    .edit-btn{ min-width:70px }
  </style>
</head>
<body>

<div class="container mt-3">
  <h1 class="hero-title">Admin</h1>

  <!-- إحصائيات -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
      <div class="stat-card bg-blue d-flex align-items-center justify-content-between">
        <div>
          <div class="small">Total Members</div>
          <div class="stat-number"><?= $totalMembers['users'] ?></div>
        </div>
        <div class="icon"><i class="fa-solid fa-users"></i></div>
      </div>
    </div>

    <div class="col-6 col-md-3">
      <div class="stat-card bg-red d-flex align-items-center justify-content-between">
        <div>
          <div class="small">Pending Members</div>
          <div class="stat-number">0</div>
        </div>
        <div class="icon"><i class="fa-solid fa-user-plus"></i></div>
      </div>
    </div>

    <div class="col-6 col-md-3">
      <div class="stat-card bg-orange d-flex align-items-center justify-content-between">
        <div>
          <div class="small">Total Items</div>
          <div class="stat-number"><?= $totalItems['ads'] ?></div>
        </div>
        <div class="icon"><i class="fa-solid fa-tag"></i></div>
      </div>
    </div>

    <div class="col-6 col-md-3">
      <div class="stat-card bg-purple d-flex align-items-center justify-content-between">
        <div>
          <div class="small">Total Comments</div>
          <div class="stat-number">10</div>
        </div>
        <div class="icon"><i class="fa-solid fa-comments"></i></div>
      </div>
    </div>
  </div>

  <!-- آخر المستخدمين و العناصر -->
  <div class="row">
    <div class="col-lg-6 mb-3">
      <div class="card card-rounded list-light">
        <div class="card-header d-flex justify-content-between align-items-center">
          <strong>Latest Registered Users</strong>
        </div>
        <div class="card-body p-0">
          <?php while($user = $latestUsers->fetch_assoc()): ?>
            <div class="list-item d-flex justify-content-between align-items-center">
              <div><?= $user['username'] ?></div>
              <button class="btn btn-success btn-sm edit-btn">Edit</button>
            </div>
          <?php endwhile; ?>
        </div>
      </div>
    </div>

    <div class="col-lg-6 mb-3">
      <div class="card card-rounded list-light">
        <div class="card-header d-flex justify-content-between align-items-center">
          <strong>Latest Items</strong>
        </div>
        <div class="card-body p-0">
        <?php while($item = $latestItems->fetch_assoc()): ?>
          <div class="list-item d-flex justify-content-between align-items-center">
            <div><?= $item['title'] ?></div>
            <button class="btn btn-danger btn-sm" onclick="confirmDelete(<?= $item['id'] ?>)">
              Delete
            </button>
          </div>
        <?php endwhile; ?>

        </div>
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
