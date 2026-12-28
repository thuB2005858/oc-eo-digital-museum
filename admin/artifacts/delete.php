
<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

// Chỉ cho phép xóa bằng POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Kiểm tra CSRF
if (
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')
) {
    exit('Yêu cầu không hợp lệ. Vui lòng quay lại và thử lại.');
}

// Kiểm tra ID
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: index.php');
    exit;
}

// Chuyển đường dẫn tương đối trong CSDL thành đường dẫn file an toàn
function getArtifactFilePath($relativePath, $allowedPrefix) {

    if (!$relativePath || !str_starts_with($relativePath, $allowedPrefix)) {
        return null;
    }

    $filename = basename($relativePath);

    if ($filename === '.' || $filename === '..') {
        return null;
    }

    return __DIR__ . '/../../' . $allowedPrefix . $filename;
}

$filesToDelete = [];

try {

    // Lấy thông tin hiện vật
    $stmt = $pdo->prepare("
        SELECT thumbnail
        FROM artifacts
        WHERE id = ?
    ");
    $stmt->execute([$id]);

    $artifact = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$artifact) {
        header('Location: index.php');
        exit;
    }

    // Thu thập ảnh đại diện
    if (!empty($artifact['thumbnail'])) {
        $path = getArtifactFilePath(
            $artifact['thumbnail'],
            'assets/uploads/thumbnails/'
        );

        if ($path) {
            $filesToDelete[] = $path;
        }
    }

    // Thu thập ảnh bổ sung
    $stmt = $pdo->prepare("
        SELECT image_path
        FROM artifact_images
        WHERE artifact_id = ?
    ");
    $stmt->execute([$id]);

    $images = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($images as $image) {

        $path = getArtifactFilePath(
            $image['image_path'],
            'assets/images/artifacts/'
        );

        if ($path) {
            $filesToDelete[] = $path;
        }
    }

    // Thu thập mô hình 3D
    $stmt = $pdo->prepare("
        SELECT model_path
        FROM artifact_models
        WHERE artifact_id = ?
    ");
    $stmt->execute([$id]);

    $models = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($models as $model) {

        $path = getArtifactFilePath(
            $model['model_path'],
            'assets/models/artifact/'
        );

        if ($path) {
            $filesToDelete[] = $path;
        }
    }

    // Xóa dữ liệu trong cơ sở dữ liệu
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("
        DELETE FROM artifacts
        WHERE id = ?
    ");

    $stmt->execute([$id]);

    $pdo->commit();

    // Chỉ xóa file sau khi xóa dữ liệu thành công
    foreach (array_unique($filesToDelete) as $file) {
        if (is_file($file)) {
            unlink($file);
        }
    }

    header('Location: index.php?deleted=1');
    exit;

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    exit('Không thể xóa hiện vật. Vui lòng kiểm tra lại hệ thống.');
}
