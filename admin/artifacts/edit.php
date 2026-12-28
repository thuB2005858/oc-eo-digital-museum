
<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

// ========================================
// KIỂM TRA ID
// ========================================

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: index.php');
    exit;
}

// ========================================
// CSRF TOKEN
// ========================================

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = '';
$success = isset($_GET['updated']) ? 'Cập nhật hiện vật thành công!' : '';

// ========================================
// LẤY THÔNG TIN HIỆN VẬT
// ========================================

$stmt = $pdo->prepare("SELECT * FROM artifacts WHERE id = ?");
$stmt->execute([$id]);
$artifact = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$artifact) {
    exit('Không tìm thấy hiện vật.');
}

// Lấy danh mục
$stmt = $pdo->query("
    SELECT id, category_name
    FROM categories
    ORDER BY category_name ASC
");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Lấy mô hình 3D
$stmt = $pdo->prepare("
    SELECT *
    FROM artifact_models
    WHERE artifact_id = ?
    ORDER BY id DESC
    LIMIT 1
");
$stmt->execute([$id]);
$modelData = $stmt->fetch(PDO::FETCH_ASSOC);

// ========================================
// THƯ MỤC LƯU FILE
// ========================================

$thumbnailDir = __DIR__ . '/../../assets/uploads/thumbnails/';
$modelDir = __DIR__ . '/../../assets/models/artifact/';

foreach ([$thumbnailDir, $modelDir] as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

// ========================================
// HÀM TẢI ẢNH
// ========================================

function uploadEditImage($file, $folder)
{
    if (
        !isset($file['tmp_name']) ||
        $file['error'] === UPLOAD_ERR_NO_FILE
    ) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Có lỗi khi tải ảnh lên.');
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        throw new Exception('Ảnh không được vượt quá 5MB.');
    }

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);

    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($extensions[$mime])) {
        throw new Exception('Chỉ chấp nhận ảnh JPG, PNG hoặc WEBP.');
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];

    if (!move_uploaded_file($file['tmp_name'], $folder . $filename)) {
        throw new Exception('Không thể lưu ảnh.');
    }

    return $filename;
}

// ========================================
// HÀM TẢI MÔ HÌNH 3D
// ========================================

function uploadEditModel($file, $folder)
{
    if (
        !isset($file['tmp_name']) ||
        $file['error'] === UPLOAD_ERR_NO_FILE
    ) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Có lỗi khi tải mô hình 3D lên.');
    }

    if ($file['size'] > 150 * 1024 * 1024) {
        throw new Exception('Mô hình 3D không được vượt quá 150MB.');
    }

    $extension = strtolower(
        pathinfo($file['name'], PATHINFO_EXTENSION)
    );

    if ($extension !== 'glb') {
        throw new Exception('Chỉ chấp nhận mô hình định dạng GLB.');
    }

    $filename = bin2hex(random_bytes(16)) . '.glb';

    if (!move_uploaded_file($file['tmp_name'], $folder . $filename)) {
        throw new Exception('Không thể lưu mô hình 3D.');
    }

    return $filename;
}

// ========================================
// XỬ LÝ CẬP NHẬT
// ========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $newFiles = [];
    $oldFiles = [];

    try {

        // Kiểm tra CSRF
        if (!hash_equals(
            $_SESSION['csrf_token'],
            $_POST['csrf_token'] ?? ''
        )) {
            throw new Exception('Yêu cầu không hợp lệ. Vui lòng tải lại trang.');
        }

        // Lấy dữ liệu biểu mẫu
        $artifactName = trim($_POST['artifact_name'] ?? '');
        $categoryId = $_POST['category_id'] ?? '';
        $description = trim($_POST['description'] ?? '');
        $historicalPeriod = trim($_POST['historical_period'] ?? '');
        $material = trim($_POST['material'] ?? '');
        $discoveryLocation = trim($_POST['discovery_location'] ?? '');

        if ($artifactName === '') {
            throw new Exception('Vui lòng nhập tên hiện vật.');
        }

        if (
            $categoryId !== '' &&
            !ctype_digit((string)$categoryId)
        ) {
            throw new Exception('Danh mục không hợp lệ.');
        }

        if ($categoryId !== '') {
            $check = $pdo->prepare(
                "SELECT id FROM categories WHERE id = ?"
            );

            $check->execute([$categoryId]);

            if (!$check->fetch()) {
                throw new Exception('Danh mục không tồn tại.');
            }
        }

        $pdo->beginTransaction();

        // Tải ảnh mới
        $newThumbnail = uploadEditImage(
            $_FILES['thumbnail'] ?? [],
            $thumbnailDir
        );

        if ($newThumbnail !== null) {
            $newFiles[] = $thumbnailDir . $newThumbnail;
        }

        // Tải mô hình 3D mới
        $newModel = uploadEditModel(
            $_FILES['model_3d'] ?? [],
            $modelDir
        );

        if ($newModel !== null) {
            $newFiles[] = $modelDir . $newModel;
        }

        // Giữ ảnh cũ nếu không chọn ảnh mới
        $thumbnailPath = $artifact['thumbnail'];

        if ($newThumbnail !== null) {

            $thumbnailPath = 'assets/uploads/thumbnails/' . $newThumbnail;

            if (!empty($artifact['thumbnail'])) {
                $oldFiles[] = $thumbnailDir .
                    basename($artifact['thumbnail']);
            }
        }

        // Cập nhật thông tin hiện vật
        $stmt = $pdo->prepare("
            UPDATE artifacts
            SET
                category_id = ?,
                artifact_name = ?,
                description = ?,
                historical_period = ?,
                material = ?,
                discovery_location = ?,
                thumbnail = ?
            WHERE id = ?
        ");

        $stmt->execute([
            $categoryId !== '' ? $categoryId : null,
            $artifactName,
            $description,
            $historicalPeriod,
            $material,
            $discoveryLocation,
            $thumbnailPath,
            $id
        ]);

        // Cập nhật hoặc thêm mô hình 3D
        if ($newModel !== null) {

            $modelPath = 'assets/models/artifact/' . $newModel;

            if ($modelData) {

                $stmt = $pdo->prepare("
                    UPDATE artifact_models
                    SET
                        model_path = ?,
                        model_format = 'glb'
                    WHERE id = ?
                ");

                $stmt->execute([
                    $modelPath,
                    $modelData['id']
                ]);

                $oldFiles[] = $modelDir .
                    basename($modelData['model_path']);

            } else {

                $stmt = $pdo->prepare("
                    INSERT INTO artifact_models (
                        artifact_id,
                        model_path,
                        model_format
                    )
                    VALUES (?, ?, 'glb')
                ");

                $stmt->execute([
                    $id,
                    $modelPath
                ]);
            }
        }

        $pdo->commit();

        // Xóa file cũ sau khi cập nhật thành công
        foreach ($oldFiles as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }

        header('Location: edit.php?id=' . $id . '&updated=1');
        exit;

    } catch (Throwable $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        // Xóa file mới nếu cập nhật thất bại
        foreach ($newFiles as $file) {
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

    <title>Sửa hiện vật | Bảo tàng số Óc Eo</title>

    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/admin.css">
</head>

<body>

<div class="admin-layout">

    <!-- SIDEBAR -->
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

    <!-- NỘI DUNG -->
    <main class="main-content">

        <header class="admin-header">

            <h1>Sửa hiện vật</h1>

            <p>
                Xin chào,
                <?= htmlspecialchars($_SESSION['admin_username']) ?>
            </p>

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

        <!-- FORM SỬA HIỆN VẬT -->
        <form
            method="POST"
            enctype="multipart/form-data"
            class="artifact-create-form"
        >

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"
            >

            <h2 class="form-section-title">
                Thông tin hiện vật
            </h2>

            <div class="form-group">

                <label>Tên hiện vật *</label>

                <input
                    type="text"
                    name="artifact_name"
                    value="<?= htmlspecialchars($artifact['artifact_name']) ?>"
                    placeholder="Nhập tên hiện vật..."
                    required
                >

            </div>

            <div class="form-group">

                <label>Danh mục</label>

                <select name="category_id">

                    <option value="">-- Chọn danh mục --</option>

                    <?php foreach ($categories as $category): ?>

                        <option
                            value="<?= (int)$category['id'] ?>"
                            <?= (string)$artifact['category_id'] ===
                                (string)$category['id'] ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($category['category_name']) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="form-group">

                <label>Niên đại</label>

                <input
                    type="text"
                    name="historical_period"
                    value="<?= htmlspecialchars($artifact['historical_period'] ?? '') ?>"
                    placeholder="Ví dụ: Thế kỷ II - III SCN"
                >

            </div>

            <div class="form-group">

                <label>Chất liệu</label>

                <input
                    type="text"
                    name="material"
                    value="<?= htmlspecialchars($artifact['material'] ?? '') ?>"
                    placeholder="Ví dụ: Đá, gốm, vàng..."
                >

            </div>

            <div class="form-group">

                <label>Địa điểm phát hiện</label>

                <input
                    type="text"
                    name="discovery_location"
                    value="<?= htmlspecialchars($artifact['discovery_location'] ?? '') ?>"
                    placeholder="Nhập địa điểm phát hiện..."
                >

            </div>

            <div class="form-group">

                <label>Mô tả hiện vật</label>

                <textarea
                    name="description"
                    rows="6"
                    placeholder="Nhập thông tin mô tả hiện vật..."
                ><?= htmlspecialchars($artifact['description'] ?? '') ?></textarea>

            </div>

            <h2 class="form-section-title">
                Hình ảnh hiện vật
            </h2>

            <div class="form-group">

                <label>Ảnh đại diện hiện tại</label>

                <?php if (!empty($artifact['thumbnail'])): ?>

                    <img
                        src="<?= BASE_URL . htmlspecialchars($artifact['thumbnail']) ?>"
                        alt="Ảnh hiện vật"
                    >

                <?php else: ?>

                    <p>Chưa có ảnh đại diện.</p>

                <?php endif; ?>

                <label>Chọn ảnh đại diện mới</label>

                <input
                    type="file"
                    name="thumbnail"
                    accept=".jpg,.jpeg,.png,.webp"
                >

                <small>
                    Để trống nếu muốn giữ ảnh hiện tại.
                    Chấp nhận JPG, PNG, WEBP. Tối đa 5MB.
                </small>

            </div>

            <h2 class="form-section-title">
                Mô hình 3D
            </h2>

            <div class="form-group">

                <label>Mô hình 3D hiện tại</label>

                <?php if ($modelData): ?>

                    <p>
                        <strong>Đã có mô hình:</strong>
                        <?= htmlspecialchars(basename($modelData['model_path'])) ?>
                    </p>

                <?php else: ?>

                    <p>Hiện vật chưa có mô hình 3D.</p>

                <?php endif; ?>

                <label>Chọn mô hình 3D mới</label>

                <input
                    type="file"
                    name="model_3d"
                    accept=".glb"
                >

                <small>
                    Chỉ chấp nhận định dạng GLB.
                    Để trống nếu muốn giữ mô hình hiện tại.
                    Tối đa 150MB.
                </small>

            </div>

            <div class="form-actions">

                <button type="submit">
                    Lưu thay đổi
                </button>

                <a href="index.php" class="btn-cancel">
                    Hủy
                </a>

            </div>

        </form>

    </main>

</div>

</body>
</html>
