<?php
// الاتصال بقاعدة البيانات
$conn = new mysqli("localhost", "root", "", "haraj");

// التأكد من وصول id
if (!isset($_GET['id'])) {
    die("رقم الإعلان غير موجود.");
}

$id = (int) $_GET['id'];

// جلب بيانات الإعلان
$result = $conn->query("SELECT * FROM ads WHERE id = $id");
if ($result->num_rows == 0) {
    die("الإعلان غير موجود.");
}
$ad = $result->fetch_assoc();

// لو المستخدم عدل البيانات
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);

    // تحديث البيانات
    $conn->query("UPDATE ads SET title='$title', description='$description' WHERE id=$id");

    $message = "<div class='alert alert-success text-center'>تم تعديل الإعلان بنجاح ✅</div>";

    // تحديث البيانات بعد الحفظ
    $result = $conn->query("SELECT * FROM ads WHERE id = $id");
    $ad = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>تعديل الإعلان</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow-sm">
    <div class="card-header bg-primary text-white">تعديل الإعلان</div>
    <div class="card-body">
      <?php if (isset($message)) echo $message; ?>

      <form method="post">
        <div class="mb-3">
          <label class="form-label">عنوان الإعلان</label>
          <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($ad['title']) ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">وصف الإعلان</label>
          <textarea name="description" class="form-control" rows="4" required><?= htmlspecialchars($ad['description']) ?></textarea>
        </div>
        <button type="submit" class="btn btn-success">حفظ التعديلات</button>
        <a href="profile.php" class="btn btn-secondary">رجوع</a>
      </form>
    </div>
  </div>
</div>

</body>
</html>
