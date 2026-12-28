
<?php
require_once __DIR__ . '/../config/app.php';

$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        <?= htmlspecialchars($page_title ?? APP_NAME) ?>
    </title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&family=Pacifico&display=swap" rel="stylesheet">

    <!-- CSS chính -->
    <link rel="stylesheet"
          href="<?= BASE_URL ?>assets/css/style.css">

    <!-- CSS trang danh sách hiện vật -->
    <?php if ($current_page === 'artifacts.php'): ?>
        <link rel="stylesheet"
              href="<?= BASE_URL ?>assets/css/artifacts.css">
    <?php endif; ?>

</head>

<body>
