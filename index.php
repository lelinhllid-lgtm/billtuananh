<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tạo CCCD</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f4f6f9;
    }
    .card {
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.08);
      border: none;
      border-radius: 12px;
    }
    .form-label {
      font-weight: 600;
    }
    .form-control::placeholder {
      color: #bbb;
      font-style: italic;
    }
  </style>
</head>
<body>
<?php
  date_default_timezone_set('Asia/Ho_Chi_Minh');
  function generateRandomCCCD() {
    $cccd = rand(1, 9);
    for ($i = 0; $i < 11; $i++) $cccd .= rand(0, 9);
    return $cccd;
  }
  $randomCCCD = $_POST['socccd'] ?? generateRandomCCCD();
  $uploadedImagePath = '';

  if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['anhthe']) && $_FILES['anhthe']['error'] === UPLOAD_ERR_OK) {
    $fileTmp = $_FILES['anhthe']['tmp_name'];
    $fileType = mime_content_type($fileTmp);
    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/jpg', 'image/gif'];
    if (in_array($fileType, $allowedTypes)) {
      $uploadDir = __DIR__ . '/uploads/';
      if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
      $filename = time() . '_' . basename($_FILES['anhthe']['name']);
      $targetFile = $uploadDir . $filename;
      if (move_uploaded_file($fileTmp, $targetFile)) {
        $uploadedImagePath = 'uploads/' . $filename;
      }
    }
  }
?>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card">
        <div class="card-header bg-primary text-white text-center fw-bold">
          TẠO CĂN CƯỚC CÔNG DÂN GIẢ LẬP
        </div>
        <div class="card-body">
          <form action="" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
              <label for="name" class="form-label">Họ và tên</label>
              <input type="text" class="form-control" id="name" name="name" placeholder="Nguyễn Văn A" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
            </div>
            <div class="mb-3">
              <label for="anhthe" class="form-label">Tải ảnh thẻ</label>
              <input type="file" class="form-control" id="anhthe" name="anhthe" accept="image/*" required>
            </div>
            <div class="row">
              <div class="col-md-6 mb-3">
                <label for="sex" class="form-label">Giới tính</label>
                <select class="form-select" id="sex" name="sex">
                  <option value="Nam" <?= ($_POST['sex'] ?? '') === 'Nam' ? 'selected' : '' ?>>Nam</option>
                  <option value="Nữ" <?= ($_POST['sex'] ?? '') === 'Nữ' ? 'selected' : '' ?>>Nữ</option>
                </select>
              </div>
              <div class="col-md-6 mb-3">
                <label for="birthday" class="form-label">Ngày sinh</label>
                <input type="text" class="form-control" id="birthday" name="birthday" placeholder="12/12/2000" value="<?= htmlspecialchars($_POST['birthday'] ?? '') ?>" required>
              </div>
            </div>
            <div class="row">
              <div class="col-md-6 mb-3">
                <label for="socccd" class="form-label">Số CCCD</label>
                <input type="text" class="form-control" id="socccd" name="socccd" placeholder="012345678901" value="<?= htmlspecialchars($randomCCCD) ?>" required>
              </div>
              <div class="col-md-6 mb-3">
                <label for="quequan" class="form-label">Quê quán</label>
                <input type="text" class="form-control" id="quequan" name="quequan" placeholder="Hà Nội" value="<?= htmlspecialchars($_POST['quequan'] ?? '') ?>" required>
              </div>
            </div>
            <div class="mb-3">
              <label for="thuongtru" class="form-label">Địa chỉ thường trú (Dòng 1)</label>
              <input type="text" class="form-control" id="thuongtru" name="thuongtru" placeholder="Số nhà, đường..." value="<?= htmlspecialchars($_POST['thuongtru'] ?? '') ?>" required>
            </div>
            <div class="mb-3">
              <label for="thuongtru2" class="form-label">Địa chỉ thường trú (Dòng 2)</label>
              <input type="text" class="form-control" id="thuongtru2" name="thuongtru2" placeholder="Phường/Xã, Quận/Huyện, Tỉnh/TP..." value="<?= htmlspecialchars($_POST['thuongtru2'] ?? '') ?>">
            </div>
            <div class="mb-3">
              <label for="ngaycap" class="form-label">Ngày cấp</label>
              <input type="text" class="form-control" id="ngaycap" name="ngaycap" placeholder="01/01/2024" value="<?= htmlspecialchars($_POST['ngaycap'] ?? '') ?>" required>
            </div>
            <div class="d-grid">
              <button type="submit" class="btn btn-primary">Tạo CCCD</button>
            </div>
          </form>

          <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && $uploadedImagePath): ?>
            <hr class="my-4">
            <h5 class="text-center">Kết quả:</h5>
            <div class="text-center">
              <img src="test/edit-image.php?<?= http_build_query($_POST + ['anhthe' => $uploadedImagePath]) ?>" class="img-fluid rounded mb-3">
              <img src="test/mat-sau.php?<?= http_build_query($_POST + ['anhthe' => $uploadedImagePath]) ?>" class="img-fluid rounded">
            </div>
          <?php endif; ?>

        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
