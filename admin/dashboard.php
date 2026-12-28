
<?php

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/includes/auth.php';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang quản trị - Bảo tàng số Óc Eo</title>

    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/admin.css">
</head>

<body>

<div class="admin-layout">

    <aside class="sidebar">
        <h2>Bảo tàng số Óc Eo</h2>

        <nav>
            <a href="dashboard.php" class="active">Tổng quan</a>
            <a href="artifacts/index.php">Quản lý hiện vật</a>
            <a href="categories/index.php">Danh mục</a>
            <a href="users/index.php">Tài khoản</a>
            <a href="logout.php">Đăng xuất</a>
        </nav>
    </aside>

    <main class="main-content">

        <header class="admin-header">
            <h1>Trang tổng quan</h1>

            <p>
                Xin chào,
                <?= htmlspecialchars($_SESSION['admin_username']) ?>
            </p>
        </header>

        <section class="welcome-section">
            <h2>Chào mừng đến trang quản trị!</h2>

            <p>
                Tại đây, bạn có thể quản lý thông tin hiện vật,
                danh mục và các dữ liệu của Bảo tàng số Óc Eo.
            </p>
        </section>

        <section class="dashboard-cards">

            <div class="dashboard-card">
                <h3>Hiện vật</h3>
                <p>Quản lý thông tin hiện vật khảo cổ.</p>
                <a href="artifacts/index.php">Quản lý hiện vật</a>
            </div>

            <div class="dashboard-card">
                <h3>Danh mục</h3>
                <p>Quản lý các nhóm hiện vật.</p>
                <a href="categories/index.php">Quản lý danh mục</a>
            </div>

            <div class="dashboard-card">
                <h3>Tài khoản</h3>
                <p>Quản lý tài khoản quản trị.</p>
                <a href="users/index.php">Quản lý tài khoản</a>
            </div>

        </section>

    </main>

</div>

</body>
</html>
