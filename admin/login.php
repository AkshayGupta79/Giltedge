<?php
/**
 * GILT EDGE ARCHITECTS — ADMIN PANEL LOGIN
 */

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}
require_once __DIR__ . '/../config/database.php';

// Redirect if already logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: index.php");
    exit();
}

$error_message = "";
$success_message = "";

if (isset($_GET['timeout'])) {
    $error_message = "Your session expired due to inactivity. Please log in again.";
}

$failedAttempts = $_SESSION['login_failed_attempts'] ?? 0;
$lockoutUntil   = $_SESSION['login_lockout_until'] ?? 0;

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!verifyCsrfToken()) {
        $error_message = "Security token expired or invalid request. Please reload and try again.";
    } elseif ($lockoutUntil > time()) {
        $remaining = ceil(($lockoutUntil - time()) / 60);
        $error_message = "Too many failed attempts. Login is locked for {$remaining} minute(s).";
    } else {
        $login_input = trim($_POST['login_input'] ?? '');
        $password    = trim($_POST['password'] ?? '');

        if (empty($login_input) || empty($password)) {
            $error_message = "Please fill in all credentials.";
        } else {
            $database = new Database();
            $db = $database->getConnection();

            if ($db) {
                try {
                    $stmt = $db->prepare("SELECT * FROM tbl_admin WHERE username = :u OR email = :e LIMIT 1");
                    $stmt->execute([
                        ':u' => $login_input,
                        ':e' => $login_input
                    ]);
                    $admin = $stmt->fetch();

                    if ($admin && password_verify($password, $admin['password'])) {
                        // Reset failed attempts & regenerate session ID to prevent fixation
                        session_regenerate_id(true);
                        unset($_SESSION['login_failed_attempts'], $_SESSION['login_lockout_until']);

                        $_SESSION['admin_logged_in'] = true;
                        $_SESSION['admin_id']        = $admin['id'];
                        $_SESSION['admin_username']  = $admin['username'];
                        $_SESSION['admin_email']     = $admin['email'];
                        $_SESSION['admin_role']      = $admin['role'] ?? 'Super Admin';
                        $_SESSION['last_activity']   = time();

                        // Initialize fresh CSRF token
                        getCsrfToken();

                        header("Location: index.php");
                        exit();
                    } else {
                        $failedAttempts++;
                        $_SESSION['login_failed_attempts'] = $failedAttempts;
                        if ($failedAttempts >= 5) {
                            usleep(1500000); // 1.5 second throttle delay
                        }
                        if ($failedAttempts >= 10) {
                            $_SESSION['login_lockout_until'] = time() + (15 * 60); // 15-minute lock
                            $error_message = "Too many failed attempts. Login locked for 15 minutes.";
                        } else {
                            $error_message = "Invalid username/email or password.";
                        }
                    }
                } catch (Exception $e) {
                    error_log("Admin login error: " . $e->getMessage());
                    $error_message = "A secure authentication error occurred. Please try again.";
                }
            } else {
                $error_message = "Could not connect to database server.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GILT EDGE ARCHITECTS — Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-ivory: #FBF9F5;
            --bg-dark: #141413;
            --text-heading: #0F0F0E;
            --accent-terracotta: #C26D47;
            --accent-terracotta-hover: #A85A36;
            --border-subtle: rgba(26, 25, 24, 0.12);
        }
        body {
            background-color: var(--bg-ivory);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            background: #FFFFFF;
            border-radius: 20px;
            border: 1px solid var(--border-subtle);
            box-shadow: 0 20px 40px rgba(0,0,0,0.06);
            width: 100%;
            max-width: 440px;
            padding: 44px 36px;
        }
        .brand-title {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--text-heading);
            letter-spacing: 0.05em;
            margin-bottom: 4px;
        }
        .brand-subtitle {
            font-size: 0.725rem;
            font-weight: 600;
            letter-spacing: 0.2em;
            color: var(--accent-terracotta);
            text-transform: uppercase;
            margin-bottom: 28px;
        }
        .form-control {
            border-radius: 10px;
            padding: 12px 16px;
            border: 1px solid var(--border-subtle);
            font-size: 0.9rem;
        }
        .form-control:focus {
            border-color: var(--accent-terracotta);
            box-shadow: 0 0 0 3px rgba(194, 109, 71, 0.15);
        }
        .btn-login {
            background-color: var(--accent-terracotta);
            color: #FFFFFF;
            border: none;
            border-radius: 10px;
            padding: 14px;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            width: 100%;
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            background-color: var(--accent-terracotta-hover);
            color: #FFFFFF;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(194, 109, 71, 0.3);
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="text-center">
        <div class="brand-title">GILT EDGE</div>
        <div class="brand-subtitle">ARCHITECTS • ADMIN PANEL</div>
    </div>

    <?php if (!empty($error_message)): ?>
        <div class="alert alert-danger py-2 px-3 small rounded-3 mb-4">
            <i class="fa-solid fa-circle-exclamation me-1"></i> <?= htmlspecialchars($error_message); ?>
        </div>
    <?php endif; ?>

    <form action="login.php" method="POST">
        <?= csrfField(); ?>
        <div class="mb-3">
            <label class="form-label small fw-semibold text-muted">Username or Email</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="fa-regular fa-user text-muted"></i></span>
                <input type="text" name="login_input" class="form-control border-start-0" placeholder="Enter username or email" value="<?= htmlspecialchars($_POST['login_input'] ?? ''); ?>" required autocomplete="username">
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label small fw-semibold text-muted">Password</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-lock text-muted"></i></span>
                <input type="password" name="password" class="form-control border-start-0" placeholder="••••••••" required autocomplete="current-password">
            </div>
        </div>

        <button type="submit" class="btn-login mb-3">
            SIGN IN TO DASHBOARD <i class="fa-solid fa-arrow-right ms-2"></i>
        </button>
    </form>

    <div class="text-center mt-4">
        <a href="../" class="text-muted text-decoration-none small">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Main Website
        </a>
    </div>
</div>

</body>
</html>
