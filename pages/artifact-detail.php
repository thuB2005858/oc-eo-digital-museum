<?php

$page_title = 'Chi tiết hiện vật | Bảo tàng số Óc Eo - Ba Thê';

require_once '../config/database.php';

// Lấy ID hiện vật từ URL
$artifact_id = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
);

// Kiểm tra ID hợp lệ
if (!$artifact_id || $artifact_id <= 0) {
    http_response_code(404);
    exit('Không tìm thấy hiện vật.');
}

// 1. Lấy thông tin hiện vật
$sql = "
    SELECT
        artifacts.*,
        categories.category_name
    FROM artifacts
    LEFT JOIN categories
        ON artifacts.category_id = categories.id
    WHERE artifacts.id = :id
    LIMIT 1
";

$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $artifact_id]);
$artifact = $stmt->fetch();

if (!$artifact) {
    http_response_code(404);
    exit('Hiện vật không tồn tại.');
}

// 2. Lấy danh sách hình ảnh từ bảng artifact_images
$image_sql = "
    SELECT image_path
    FROM artifact_images
    WHERE artifact_id = :artifact_id
    ORDER BY id ASC
";
$image_stmt = $pdo->prepare($image_sql);
$image_stmt->execute(['artifact_id' => $artifact_id]);
$images = $image_stmt->fetchAll();

// 3. Lấy mô hình 3D từ bảng artifact_models
$model_sql = "
    SELECT model_path, model_format
    FROM artifact_models
    WHERE artifact_id = :artifact_id
    ORDER BY id DESC
    LIMIT 1
";
$model_stmt = $pdo->prepare($model_sql);
$model_stmt->execute(['artifact_id' => $artifact_id]);
$model_data = $model_stmt->fetch();

// Gọi header và navbar để lấy hằng số BASE_URL
require_once '../includes/header.php';
require_once '../includes/navbar.php';

$base_url = defined('BASE_URL') ? BASE_URL : '/oc-eo-digital-museum/';

// Hàm chuẩn hóa đường dẫn file
function resolveAssetUrl($path, $baseUrl, $defaultFolder = '') {
    if (empty($path)) return '';
    
    $cleanPath = ltrim(trim($path), '/');
    
    if (strpos($cleanPath, 'http://') === 0 || strpos($cleanPath, 'https://') === 0) {
        return $cleanPath;
    }
    
    if (strpos($cleanPath, 'assets/') === 0) {
        return rtrim($baseUrl, '/') . '/' . $cleanPath;
    }
    if (strpos($cleanPath, 'uploads/') === 0) {
        return rtrim($baseUrl, '/') . '/assets/' . $cleanPath;
    }
    
    $folder = trim($defaultFolder, '/');
    return rtrim($baseUrl, '/') . '/' . ($folder ? $folder . '/' : '') . $cleanPath;
}

// Chuẩn bị danh sách ảnh hiển thị (ưu tiên artifact_images, dự phòng thumbnail)
$display_images = [];
if (!empty($images)) {
    foreach ($images as $img) {
        if (!empty($img['image_path'])) {
            $display_images[] = resolveAssetUrl($img['image_path'], $base_url, 'assets/uploads/artifacts');
        }
    }
} elseif (!empty($artifact['thumbnail'])) {
    $display_images[] = resolveAssetUrl($artifact['thumbnail'], $base_url, 'assets/uploads/thumbnails');
}

// Chuẩn bị đường dẫn mô hình 3D từ bảng artifact_models (khớp thư mục assets/models/artifact)
$full_model_url = !empty($model_data['model_path'])
    ? resolveAssetUrl($model_data['model_path'], $base_url, 'assets/models/artifact')
    : '';

?>

<main class="artifact-detail-page">

    <div class="detail-container">

        <!-- Đường dẫn điều hướng -->
        <a href="artifacts.php" class="back-link">
            ← Quay lại danh sách hiện vật
        </a>

        <div class="detail-content">

            <!-- Khu vực hình ảnh -->
            <div class="detail-gallery">

                <?php if (!empty($display_images)): ?>

                    <?php foreach ($display_images as $img_url): ?>
                        <img
                            src="<?= htmlspecialchars($img_url) ?>"
                            alt="<?= htmlspecialchars($artifact['artifact_name']) ?>"
                            onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'detail-no-image\'>Không tìm thấy file ảnh tại:<br><small><?= htmlspecialchars($img_url) ?></small></div>';"
                        >
                    <?php endforeach; ?>

                <?php else: ?>

                    <div class="detail-no-image">
                        Chưa có hình ảnh hiện vật
                    </div>

                <?php endif; ?>

            </div>

            <!-- Thông tin hiện vật -->
            <div class="detail-info">

                <span class="detail-category">
                    <?= htmlspecialchars($artifact['category_name'] ?? 'Chưa phân loại') ?>
                </span>

                <h1>
                    <?= htmlspecialchars($artifact['artifact_name']) ?>
                </h1>

                <div class="detail-description">
                    <?= nl2br(
                        htmlspecialchars($artifact['description'] ?? 'Chưa có thông tin mô tả.')
                    ) ?>
                </div>

                <div class="detail-metadata">

                    <div class="metadata-item">
                        <span>Niên đại</span>
                        <strong>
                            <?= htmlspecialchars(
                                !empty($artifact['historical_period']) ? $artifact['historical_period'] : 'Chưa xác định'
                            ) ?>
                        </strong>
                    </div>

                    <div class="metadata-item">
                        <span>Chất liệu</span>
                        <strong>
                            <?= htmlspecialchars(
                                !empty($artifact['material']) ? $artifact['material'] : 'Chưa xác định'
                            ) ?>
                        </strong>
                    </div>

                    <div class="metadata-item">
                        <span>Địa điểm phát hiện</span>
                        <strong>
                            <?= htmlspecialchars(
                                !empty($artifact['discovery_location']) ? $artifact['discovery_location'] : 'Chưa xác định'
                            ) ?>
                        </strong>
                    </div>

                </div>

            </div>

        </div>

        <!-- Khu vực mô hình 3D -->
        <section class="detail-3d-section">

            <h2>Khám phá hiện vật 3D</h2>

            <p>
                Xoay và phóng to mô hình để quan sát hiện vật từ nhiều góc độ.
            </p>

            <?php if (!empty($full_model_url)): ?>

                <div
                    id="artifact-3d-viewer"
                    class="model-viewer"
                    data-model="<?= htmlspecialchars($full_model_url) ?>">

                    <p style="padding: 20px; text-align: center;">Đang tải mô hình 3D...</p>

                </div>

                <script type="importmap">
                {
                    "imports": {
                        "three": "https://unpkg.com/three@0.160.0/build/three.module.js",
                        "three/addons/": "https://unpkg.com/three@0.160.0/examples/jsm/"
                    }
                }
                </script>

                <script
                    type="module"
                    src="<?= htmlspecialchars(rtrim($base_url, '/')) ?>/assets/js/artifact-viewer.js">
                </script>

            <?php else: ?>

                <div
                    class="model-viewer"
                    style="height: 300px !important; display: flex; align-items: center; justify-content: center; color: #665c4c;">
                    <p>Hiện vật này chưa có dữ liệu mô hình 3D.</p>
                </div>

            <?php endif; ?>

        </section>

    </div>

</main>

<?php require_once '../includes/footer.php'; ?>