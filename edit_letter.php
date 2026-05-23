<?php
include "connection.php";

$message = "";
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    die("ناسم مکتوب ID!");
}

// د مکتوب ډاټا اخیستل
$stmt = $conn->prepare("SELECT * FROM letters WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$letter = $result->fetch_assoc();

if (!$letter) {
    die("مکتوب ونه موندل شو!");
}

// د اپډیټ پروسه
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    $letter_number = $_POST['letter_number'];
    $title         = $_POST['title'];
    $source        = $_POST['source'];
    $letter_date_he   = $_POST['letter_date_he'];
    $letter_date_sh   = $_POST['letter_date_sh'];

    // فایل اپلوډ
    $file_path = $letter['file_path'];
    if (!empty($_FILES['file']['name']) && $_FILES['file']['error'] == 0) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $file_path = $targetDir . time() . "_" . basename($_FILES["file"]["name"]);
        if (!move_uploaded_file($_FILES["file"]["tmp_name"], $file_path)) {
            $file_path = $letter['file_path']; // که اپلوډ ناکام شو، موجود فایل پاتې شي
        }
    }

    $stmt = $conn->prepare("UPDATE letters SET letter_number=?, title=?, source=?, letter_date_he=?, letter_date_sh=?,  file_path=? WHERE id=?");
    $stmt->bind_param("ssssssi", $letter_number, $title, $source, $letter_date_he, $letter_date_sh, $file_path, $id);

    if ($stmt->execute()) {
        header("Location: add_letter.php?msg=updated");
        exit;
    } else {
        $message = "<div class='alert alert-danger text-center'>❌ ستونزه پېښه شوه: " . $stmt->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="ps" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>د مکتوب ایډیټ</title>
  <link rel="stylesheet" href="bootstrap-5.3.7-dist/css/bootstrap.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { font-family: "Noto Nastaliq Urdu", serif; background-color: #f8f9fa; }
    .form-section { background: #fff; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); padding: 25px; margin-top: 40px; }
    .form-label { font-size: 1.1rem; font-weight: bold; }
    h4.section-title { font-weight: bold; color: #0d6efd; }
  </style>
</head>
<body>

<div class="container">
  <?= $message ?>
  <div class="form-section">
    <h4 class="section-title text-center">✏️ د مکتوب ایډیټ</h4>
    <hr>
    <form method="POST" enctype="multipart/form-data" action="">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">د مکتوب شمېره</label>
          <input type="text" name="letter_number" class="form-control" value="<?= htmlspecialchars($letter['letter_number']) ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">د مکتوب عنوان</label>
          <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($letter['title']) ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">د مکتوب مرجع</label>
          <input type="text" name="source" class="form-control" value="<?= htmlspecialchars($letter['source']) ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label">د مکتوب ه ق نېټه</label>
          <input type="text" name="letter_date_he"  class="form-control" value="<?= htmlspecialchars($letter['letter_date_he']) ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">د مکتوب ه ش نېټه</label>
          <input type="text" name="letter_date_sh" class="form-control" value="<?= htmlspecialchars($letter['letter_date_sh']) ?>" required>
        </div>
      </div>

      <div class="mt-3">
        <label class="form-label">د مکتوب فایل (که نوي فایل پورته کول غواړې)</label>
        <input type="file" name="file" class="form-control">
        <?php if (!empty($letter['file_path'])): ?>
          <p class="mt-2">موجود فایل: 
            <a href="<?= $letter['file_path'] ?>" target="_blank" class="btn btn-sm btn-outline-primary">
              <i class="bi bi-file-earmark-pdf"></i> کتل
            </a>
          </p>
        <?php endif; ?>
      </div>

      <div class="text-center">
        <button type="submit" name="update" class="btn btn-warning mt-3 px-4">
          <i class="bi bi-save"></i> <b>ذخیره کول</b>
        </button>
        <a href="add_letter.php" class="btn btn-secondary mt-3 px-4">
          <i class="bi bi-arrow-left"></i> بېرته
        </a>
      </div>
    </form>
  </div>
</div>

</body>
</html>