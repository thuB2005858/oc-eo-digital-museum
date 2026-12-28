
<?php

$page_title = 'Danh sách hiện vật | Bảo tàng số Óc Eo - Ba Thê';

require_once '../config/database.php';
require_once '../includes/header.php';
require_once '../includes/navbar.php';

$base_url = defined('BASE_URL') ? BASE_URL : '/oc-eo-digital-museum/';

// Chuẩn hóa đường dẫn ảnh
function resolveThumbnailUrl($path, $baseUrl) {
    if (empty($path)) return '';

    $cleanPath = ltrim(trim($path), '/');

    if (
        strpos($cleanPath, 'http://') === 0 ||
        strpos($cleanPath, 'https://') === 0
    ) {
        return $cleanPath;
    }

    if (strpos($cleanPath, 'assets/') === 0) {
        return rtrim($baseUrl, '/') . '/' . $cleanPath;
    }

    return rtrim($baseUrl, '/') . '/assets/uploads/thumbnails/' . $cleanPath;
}

// Lấy từ khóa và danh mục được chọn
$keyword = trim($_GET['keyword'] ?? '');
$category_id = $_GET['category_id'] ?? '';

if (!ctype_digit((string)$category_id)) {
    $category_id = '';
}

// Lấy danh sách danh mục
$categoryStmt = $pdo->query("
    SELECT id, category_name
    FROM categories
    ORDER BY category_name ASC
");

$categories = $categoryStmt->fetchAll(PDO::FETCH_ASSOC);

// Truy vấn hiện vật
$sql = "
    SELECT
        artifacts.id,
        artifacts.artifact_name,
        artifacts.description,
        artifacts.historical_period,
        artifacts.material,
        artifacts.discovery_location,
        artifacts.thumbnail,
        categories.category_name
    FROM artifacts
    LEFT JOIN categories
        ON artifacts.category_id = categories.id
    WHERE artifacts.artifact_name LIKE :keyword
";

$params = [
    'keyword' => '%' . $keyword . '%'
];

// Lọc theo danh mục
if ($category_id !== '') {
    $sql .= " AND artifacts.category_id = :category_id";
    $params['category_id'] = (int)$category_id;
}

$sql .= " ORDER BY artifacts.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$artifacts = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<main class="artifacts-page">

    <!-- TIÊU ĐỀ -->
    <section class="artifacts-heading">

        <p class="subtitle">KHÁM PHÁ DI SẢN VĂN HÓA</p>

        <h1>Danh sách hiện vật</h1>

        <p>
            Khám phá những hiện vật mang giá trị lịch sử
            và văn hóa của nền văn hóa Óc Eo - Ba Thê.
        </p>

    </section>

    <section class="artifacts-container">

        <!-- TÌM KIẾM VÀ BỘ LỌC -->
        <form method="GET" class="artifacts-filter">

            <div class="filter-search">

                <input
                    type="text"
                    name="keyword"
                    placeholder="Nhập tên hiện vật cần tìm..."
                    value="<?= htmlspecialchars($keyword) ?>"
                >

            </div>

            <div class="filter-category">

                <select name="category_id">

                    <option value="">Tất cả danh mục</option>

                    <?php foreach ($categories as $category): ?>

                        <option
                            value="<?= (int)$category['id'] ?>"
                            <?= (string)$category_id ===
                                (string)$category['id'] ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($category['category_name']) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <button type="submit" class="filter-btn">
                <span>Tìm kiếm</span>
            </button>

            <a href="artifacts.php" class="reset-filter">
                Xóa bộ lọc
            </a>

        </form>

        <!-- KẾT QUẢ -->
        <div class="artifacts-result">

            <p>
                Tìm thấy
                <strong><?= count($artifacts) ?></strong>
                hiện vật
            </p>

        </div>

        <!-- DANH SÁCH HIỆN VẬT -->
        <div class="artifacts-grid">

            <?php if (count($artifacts) > 0): ?>

                <?php foreach ($artifacts as $artifact): ?>

                    <div class="artifact-card">

                        <div class="artifact-image">

                            <?php
                            $thumb_url = resolveThumbnailUrl(
                                $artifact['thumbnail'] ?? '',
                                $base_url
                            );
                            ?>

                            <?php if (!empty($thumb_url)): ?>

                                <img
                                    src="<?= htmlspecialchars($thumb_url) ?>"
                                    alt="<?= htmlspecialchars($artifact['artifact_name']) ?>"
                                >

                            <?php else: ?>

                                <div class="no-image">
                                    Chưa có hình ảnh
                                </div>

                            <?php endif; ?>

                        </div>

                        <div class="artifact-info">

                            <span class="artifact-category">
                                <?= htmlspecialchars(
                                    $artifact['category_name'] ?? 'Chưa phân loại'
                                ) ?>
                            </span>

                            <h3>
                                <?= htmlspecialchars($artifact['artifact_name']) ?>
                            </h3>

                            <p class="artifact-description">
                                <?= htmlspecialchars(
                                    $artifact['description'] ?? ''
                                ) ?>
                            </p>

                            <a
                                href="artifact-detail.php?id=<?= (int)$artifact['id'] ?>"
                                class="artifact-btn"
                            >
                                Xem chi tiết
                            </a>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="empty-message">
                    <h3>Không tìm thấy hiện vật</h3>
                    <p>
                        Vui lòng thử từ khóa khác hoặc thay đổi danh mục lọc.
                    </p>
                    <a href="artifacts.php" class="reset-filter">
                        Xem tất cả hiện vật
                    </a>
                </div>

            <?php endif; ?>

        </div>

    </section>

</main>

<?php require_once '../includes/footer.php'; ?>
