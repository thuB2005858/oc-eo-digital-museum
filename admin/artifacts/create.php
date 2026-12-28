<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$error = '';
$success = '';

// Lấy danh sách danh mục
$stmt = $pdo->query(
    "SELECT id, category_name FROM categories ORDER BY category_name ASC"
);
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Tạo thư mục nếu chưa tồn tại
$thumbnailDir = __DIR__ . '/../../assets/uploads/thumbnails/';
$imageDir = __DIR__ . '/../../assets/images/artifacts/';
$modelDir = __DIR__ . '/../../assets/models/artifact/';

foreach ([$thumbnailDir, $imageDir, $modelDir] as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

// Hàm giải thích mã lỗi upload của PHP
function getUploadErrorMessage($errorCode, $maxLabel = '') {
    switch ($errorCode) {
        case UPLOAD_ERR_INI_SIZE:
            return "File vượt quá giới hạn upload_max_filesize trong php.ini (hiện tại là " . ini_get('upload_max_filesize') . ").";
        case UPLOAD_ERR_FORM_SIZE:
            return "File vượt quá giới hạn của biểu mẫu ($maxLabel).";
        case UPLOAD_ERR_PARTIAL:
            return "File chỉ được tải lên một phần, vui lòng thử lại.";
        case UPLOAD_ERR_NO_TMP_DIR:
            return "Thiếu thư mục tạm (tmp) trên máy chủ.";
        case UPLOAD_ERR_CANT_WRITE:
            return "Không thể ghi file vào ổ đĩa.";
        default:
            return "Có lỗi xảy ra khi tải file lên (Mã lỗi: $errorCode).";
    }
}

// Hàm tải ảnh
function uploadImage($file, $folder, $allowedTypes = ['image/jpeg', 'image/png', 'image/webp']) {
    if (
        !isset($file['tmp_name']) ||
        $file['error'] === UPLOAD_ERR_NO_FILE
    ) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception(getUploadErrorMessage($file['error'], '5MB'));
    }

    if ($file['size'] >150*1024 * 1024) {
        throw new Exception('Ảnh không được vượt quá 5MB.');
    }

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);

    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!in_array($mime, $allowedTypes, true)) {
        throw new Exception('Định dạng ảnh không hợp lệ.');
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];

    if (!move_uploaded_file($file['tmp_name'], $folder . $filename)) {
        throw new Exception('Không thể lưu ảnh.');
    }

    return $filename;
}

// Hàm tải mô hình 3D (Tối đa 150MB)
function uploadModel($file, $folder) {
    if (!isset($file['tmp_name']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception(getUploadErrorMessage($file['error'], '150MB'));
    }

    $maxModelSize = 150 * 1024 * 1024; // 150MB
    if ($file['size'] > $maxModelSize) {
        throw new Exception('Mô hình 3D không được vượt quá 150MB.');
    }

    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if ($extension !== 'glb') {
        throw new Exception('Chỉ chấp nhận mô hình định dạng GLB.');
    }

    $filename = bin2hex(random_bytes(16)) . '.glb';

    if (!move_uploaded_file($file['tmp_name'], $folder . $filename)) {
        throw new Exception('Không thể lưu mô hình 3D.');
    }

    return $filename;
}

// Xử lý biểu mẫu
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $uploadedFiles = [];

    try {
        // Bắt trường hợp file quá lớn làm PHP tự động xóa sạch $_POST và $_FILES
        if (empty($_POST) && empty($_FILES) && isset($_SERVER['CONTENT_LENGTH']) && $_SERVER['CONTENT_LENGTH'] > 0) {
            throw new Exception(
                'Tổng dung lượng gửi lên vượt quá giới hạn post_max_size trong php.ini (hiện tại là ' . ini_get('post_max_size') . ').'
            );
        }

        $artifactName = trim($_POST['artifact_name'] ?? '');
        $categoryId = $_POST['category_id'] ?? '';
        $description = trim($_POST['description'] ?? '');
        $historicalPeriod = trim($_POST['historical_period'] ?? '');
        $material = trim($_POST['material'] ?? '');
        $discoveryLocation = trim($_POST['discovery_location'] ?? '');

        if ($artifactName === '') {
            throw new Exception('Vui lòng nhập tên hiện vật.');
        }

        if ($categoryId !== '' && !ctype_digit((string)$categoryId)) {
            throw new Exception('Danh mục không hợp lệ.');
        }

        if ($categoryId !== '') {
            $check = $pdo->prepare("SELECT id FROM categories WHERE id = ?");
            $check->execute([$categoryId]);

            if (!$check->fetch()) {
                throw new Exception('Danh mục không tồn tại.');
            }
        }

        $pdo->beginTransaction();

        // Tải ảnh đại diện
        $thumbnail = uploadImage(
            $_FILES['thumbnail'] ?? [],
            $thumbnailDir
        );

        if ($thumbnail !== null) {
            $uploadedFiles[] = $thumbnailDir . $thumbnail;
        }

        // Tải mô hình 3D
        $model = uploadModel(
            $_FILES['model_3d'] ?? [],
            $modelDir
        );

        if ($model !== null) {
            $uploadedFiles[] = $modelDir . $model;
        }

        // Thêm thông tin hiện vật
        $stmt = $pdo->prepare("
            INSERT INTO artifacts (
                category_id,
                artifact_name,
                description,
                historical_period,
                material,
                discovery_location,
                thumbnail
            ) VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $categoryId !== '' ? $categoryId : null,
            $artifactName,
            $description,
            $historicalPeriod,
            $material,
            $discoveryLocation,
            $thumbnail ? 'assets/uploads/thumbnails/' . $thumbnail : null
        ]);

        $artifactId = $pdo->lastInsertId();

        // Lưu mô hình 3D
        if ($model !== null) {
            $stmt = $pdo->prepare("
                INSERT INTO artifact_models (
                    artifact_id,
                    model_path,
                    model_format
                ) VALUES (?, ?, 'glb')
            ");

            $stmt->execute([
                $artifactId,
                'assets/models/artifact/' . $model
            ]);
        }

        $pdo->commit();

        $success = 'Thêm hiện vật thành công!';

    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        foreach ($uploadedFiles as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }

        $error = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm hiện vật</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/admin.css">
</head>

<body>

<div class="admin-layout">

    <aside class="sidebar">
        <h2>Bảo tàng số Óc Eo</h2>

        <nav>
            <a href="../dashboard.php">Tổng quan</a>
            <a href="index.php" class="active">Quản lý hiện vật</a>
            <a href="../categories/index.php">Danh mục</a>
            <a href="../users/index.php">Tài khoản</a>
            <a href="../logout.php">Đăng xuất</a>
        </nav>
    </aside>

    <main class="main-content">

        <header class="admin-header">
            <h1>Thêm hiện vật</h1>
            <p>Xin chào, <?= htmlspecialchars($_SESSION['admin_username']) ?></p>
        </header>

            <p>
        <a href="index.php" class="back-link">
            ← Quay lại danh sách hiện vật
        </a>
    </p>

        <?php if ($error): ?>
            <p class="error-message">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

       <?php if ($success): ?>
    <p class="success-message">
        <?= htmlspecialchars($success) ?>
    </p>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data"
      class="artifact-create-form">
            <div class="form-group">
                <label>Tên hiện vật *</label>
                <input type="text" name="artifact_name" required>
            </div>

            <div class="form-group">
                <label>Danh mục</label>
                <select name="category_id">
                    <option value="">-- Chọn danh mục --</option>

                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int)$category['id'] ?>">
                            <?= htmlspecialchars($category['category_name']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="form-group">
                <label>Niên đại</label>
                <input type="text" name="historical_period">
            </div>

            <div class="form-group">
                <label>Chất liệu</label>
                <input type="text" name="material">
            </div>

            <div class="form-group">
                <label>Địa điểm phát hiện</label>
                <input type="text" name="discovery_location">
            </div>

            <div class="form-group">
                <label>Mô tả</label>
                <textarea name="description" rows="5"></textarea>
            </div>

            <div class="form-group">
                <label>Ảnh đại diện (JPG, PNG, WEBP – tối đa 5MB)</label>
                <input type="file" name="thumbnail" accept=".jpg,.jpeg,.png,.webp">
            </div>

            <div class="form-group">
                <label>Mô hình 3D (GLB – tối đa 150MB)</label>
                <input type="file" name="model_3d" accept=".glb">
            </div>

            <button type="submit">Lưu hiện vật</button>

        </form>

    </main>

</div>

</body>
</html>