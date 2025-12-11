<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
$lockFile = __DIR__ . '/installed.lock';
$message = '';
$messageType = '';
$step = isset($_GET['step']) ? (int)$_GET['step'] : 1;
if (file_exists($lockFile)) {
    die("
    <div style='font-family: sans-serif; text-align: center; margin-top: 50px;'>
        <h1 style='color: #444;'>Taska is already installed!</h1>
        <p>Please remove <code>public/installer/installed.lock</code> if you want to reinstall.</p>
        <a href='../login' style='color: blue;'>Go to Login</a>
    </div>");
}
$requirements = [
    'PHP Version >= 7.4' => version_compare(PHP_VERSION, '7.4.0', '>='),
    'PDO Extension' => extension_loaded('pdo'),
    'Config Directory Writable' => is_writable('../../config'),
];
$canProceed = !in_array(false, $requirements);
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $step === 2) {
    try {
        $db_host = $_POST['db_host'];
        $db_name = $_POST['db_name'];
        $db_user = $_POST['db_user'];
        $db_pass = $_POST['db_pass'];
        $admin_user = $_POST['admin_user'];
        $admin_email = $_POST['admin_email'];
        $admin_pass = $_POST['admin_pass'];
        $dsn = "mysql:host=$db_host;charset=utf8mb4";
        $options = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION];
        $pdo = new PDO($dsn, $db_user, $db_pass, $options);
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo->exec("USE `$db_name`");
        $sqlFile = __DIR__ . '/install.sql';
        $sql = file_get_contents($sqlFile);
        $pdo->exec($sql);
        $hashedPass = password_hash($admin_pass, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("INSERT INTO taska_users (username, email, password, role) VALUES (?, ?, ?, 'admin')");
        $stmt->execute([$admin_user, $admin_email, $hashedPass]);
        $configContent = "<?php\n\n";
        $configContent .= "define('_DBHOST', '$db_host');\n";
        $configContent .= "define('_DBNAME', '$db_name');\n";
        $configContent .= "define('_DBUNAME', '$db_user');\n";
        $configContent .= "define('_DBPASS', '$db_pass');\n";
        $configContent .= "define('_PREFIX', 'taska_');\n";
        file_put_contents('../../config/database.php', $configContent);
        file_put_contents($lockFile, 'INSTALLED ON ' . date('Y-m-d H:i:s'));
        $step = 3;
    } catch (Exception $e) {
        $message = "Error: " . $e->getMessage();
        $messageType = 'danger';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taska Installer</title>
    <!-- استایل‌های پروژه اصلی -->
    <link rel="stylesheet" href="../assets/css/vendor/bootstrap/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="../assets/css/guest.css">
    <link rel="stylesheet" href="../assets/css/vendor/boxicons/css/boxicons.min.css">
    <style>
        .req-item { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .req-item:last-child { border-bottom: none; }
        .text-success { color: #2ecc71 !important; }
        .text-danger { color: #e74c3c !important; }
        .install-title { text-align: center; margin-bottom: 2rem; }
        .install-title i { font-size: 3rem; background: -webkit-linear-gradient(#e73c7e, #23a6d5); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .glass-card {
            position: relative;
            z-index: 1;
            background: rgba(255, 255, 255, 0.05);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 3rem;
            width: 100%;
            max-width: 600px;
            color: white;
            max-height: 90vh;
            overflow-y: auto;
        }
        .glass-card::-webkit-scrollbar {
            width: 8px;
        }
        .glass-card::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.02);
            border-radius: 10px;
            margin: 10px 0;
        }
        .glass-card::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 10px;
        }
        .glass-card::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.3);
        }
    </style>
</head>
<body>
    <ul class="circles"><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li></ul>
    <div class="glass-card" style="max-width: 600px;">
        <div class="install-title">
            <i class='bx bxs-rocket'></i>
            <h2 class="fw-bold mt-2">Taska Installer</h2>
            <p class="text-white-50">Setup Wizard</p>
        </div>
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?> mb-4"><?php echo $message; ?></div>
        <?php endif; ?>
        <?php if ($step === 1): ?>
            <!-- Step 1: Requirements -->
            <h5 class="mb-3 border-bottom border-light border-opacity-25 pb-2">Step 1: Requirements</h5>
            <div class="mb-4">
                <?php foreach($requirements as $label => $result): ?>
                    <div class="req-item text-white">
                        <span><?php echo $label; ?></span>
                        <?php if($result): ?>
                            <i class='bx bx-check-circle text-success fs-5'></i>
                        <?php else: ?>
                            <i class='bx bx-x-circle text-danger fs-5'></i>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php if($canProceed): ?>
                <a href="?step=2" class="btn btn-login w-100">Next Step <i class='bx bx-right-arrow-alt'></i></a>
            <?php else: ?>
                <button disabled class="btn btn-secondary w-100 opacity-50">Please fix issues above</button>
            <?php endif; ?>
        <?php elseif ($step === 2): ?>
            <!-- Step 2: Database & Admin Form -->
            <form method="POST">
                <h5 class="mb-3 text-warning"><i class='bx bxs-data'></i> Database Info</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-white-50 small">DB Host</label>
                        <input type="text" name="db_host" class="form-control" value="localhost" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-white-50 small">DB Name</label>
                        <input type="text" name="db_name" class="form-control" value="taska" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-white-50 small">DB User</label>
                        <input type="text" name="db_user" class="form-control" value="root" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-white-50 small">DB Pass</label>
                        <input type="password" name="db_pass" class="form-control" placeholder="(Empty if none)">
                    </div>
                </div>
                <h5 class="mb-3 mt-4 text-info"><i class='bx bxs-user-badge'></i> Admin Account</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-white-50 small">Username</label>
                        <input type="text" name="admin_user" class="form-control" value="admin" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-white-50 small">Email</label>
                        <input type="email" name="admin_email" class="form-control" required>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label text-white-50 small">Password</label>
                        <input type="text" name="admin_pass" class="form-control" required minlength="6">
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-login w-100">Install Taska <i class='bx bx-check-circle'></i></button>
                </div>
            </form>
        <?php elseif ($step === 3): ?>
            <!-- Step 3: Success -->
            <div class="text-center">
                <div class="mb-4">
                    <i class='bx bx-check-circle text-success' style="font-size: 80px;"></i>
                </div>
                <h3 class="text-white mb-3">Installation Successful!</h3>
                <p class="text-white-50 mb-4">Taska has been installed. Please delete the <code>installer</code> folder for security.</p>
                <a href="../login" class="btn btn-login w-100">Go to Login</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>