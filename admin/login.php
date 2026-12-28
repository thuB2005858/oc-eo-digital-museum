
<?php

session_start();

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare(
        "SELECT * FROM admins WHERE username = :username"
    );

    $stmt->execute([
        'username' => $username
    ]);

    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($password, $admin['password'])) {

        session_regenerate_id(true);

        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];

        header('Location: ' . BASE_URL . '../admin/dashboard.php');
        exit;

    } else {
        $error = 'Tên đăng nhập hoặc mật khẩu không chính xác!';
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập quản trị</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/admin.css">
</head>
<body>

<div class="login-container">

    <h1>Bảo tàng số Óc Eo</h1>
    <h2>Đăng nhập quản trị</h2>

    <?php if ($error): ?>
        <p class="error-message">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <div class="form-group">
            <label>Tên đăng nhập</label>
            <input
                type="text"
                name="username"
                required
            >
        </div>

        <div class="form-group">
            <label>Mật khẩu</label>
            <input
                type="password"
                name="password"
                required
            >
        </div>

        <button type="submit">Đăng nhập</button>

    </form>

</div>

</body>
</html>
