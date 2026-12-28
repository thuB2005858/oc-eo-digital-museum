
<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

// Lấy từ khóa tìm kiếm
$keyword = trim($_GET['keyword'] ?? '');

// Lấy danh sách hiện vật
$sql = "
    SELECT
        a.id,
        a.artifact_name,
        a.historical_period,
        a.material,
        a.discovery_location,
        a.thumbnail,
        a.created_at,
        c.category_name
    FROM artifacts a
    LEFT JOIN categories c ON a.category_id = c.id
";

$params = [];

if ($keyword !== '') {
    $sql .= " WHERE a.artifact_name LIKE :keyword";
    $params['keyword'] = '%' . $keyword . '%';
}

$sql .= " ORDER BY a.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$artifacts = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Quản lý hiện vật</title>

    <link rel="stylesheet"
          href="<?= BASE_URL ?>assets/css/admin.css">
</head>

<body>

<div class="admin-layout">

    <!-- Thanh menu -->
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

    <!-- Nội dung chính -->
    <main class="main-content">

        <header class="admin-header">
            <h1>Quản lý hiện vật</h1>

            <p>
                Xin chào,
                <?= htmlspecialchars($_SESSION['admin_username']) ?>
            </p>
        </header>

        <!-- Tiêu đề và nút thêm -->
        <div class="artifact-toolbar">

            <h2>Danh sách hiện vật</h2>

            <a href="create.php" class="btn-add">
                + Thêm hiện vật
            </a>

        </div>

        <!-- Tìm kiếm -->
        <form method="GET" class="search-form">

            <input
                type="text"
                name="keyword"
                placeholder="Nhập tên hiện vật cần tìm..."
                value="<?= htmlspecialchars($keyword) ?>"
            >

            <button type="submit">Tìm kiếm</button>

            <a href="index.php">Làm mới</a>

        </form>

        <!-- Bảng hiện vật -->
        <div class="table-container">

            <table class="artifact-table">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Hình ảnh</th>
                        <th>Tên hiện vật</th>
                        <th>Danh mục</th>
                        <th>Niên đại</th>
                        <th>Chất liệu</th>
                        <th>Địa điểm phát hiện</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (count($artifacts) > 0): ?>

                        <?php foreach ($artifacts as $artifact): ?>

                            <tr>

                                <td>
                                    <?= (int)$artifact['id'] ?>
                                </td>

                                <td>
                                    <?php if (!empty($artifact['thumbnail'])): ?>

                                        <img
                                            src="<?= BASE_URL . htmlspecialchars($artifact['thumbnail']) ?>"
                                            alt="Ảnh hiện vật"
                                            class="artifact-thumbnail"
                                        >

                                    <?php else: ?>

                                        <span>Chưa có ảnh</span>

                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($artifact['artifact_name']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($artifact['category_name'] ?? 'Chưa phân loại') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($artifact['historical_period'] ?? '') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($artifact['material'] ?? '') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($artifact['discovery_location'] ?? '') ?>
                                </td>

                                <td class="action-buttons">

                                    <a href="edit.php?id=<?= (int)$artifact['id'] ?>">
                                        Sửa
                                    </a>

                                    <form action="delete.php" method="POST"
      style="display:inline;"
      onsubmit="return confirm('Bạn có chắc chắn muốn xóa hiện vật này không?')">

    <input type="hidden" name="id"
           value="<?= (int)$artifact['id'] ?>">

    <input type="hidden" name="csrf_token"
           value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

    <button type="submit" class="btn-delete">
        Xóa
    </button>

</form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="8">
                                Chưa có hiện vật nào.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <p class="artifact-count">
            Tổng số hiện vật: <?= count($artifacts) ?>
        </p>

    </main>

</div>

</body>
</html>
