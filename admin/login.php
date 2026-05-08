<?php
session_start();
if (isset($_SESSION['admin'])) { header('Location: dashboard.php'); exit; }

require_once '../db.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND password = MD5(?)");
    $stmt->execute([$u, $p]);
    $admin = $stmt->fetch();
    if ($admin) {
        $_SESSION['admin'] = $admin['username'];
        header('Location: dashboard.php'); exit;
    } else {
        $error = 'اسم المستخدم أو كلمة المرور غير صحيحة.';
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl" id="html-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - لوحة التحكم</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Cairo', sans-serif;
            background: linear-gradient(135deg, #1a3c5e 0%, #0f2540 100%);
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            padding: 1rem;
        }
        .login-card {
            background: white; border-radius: 20px;
            padding: 2.5rem; width: 100%; max-width: 420px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .login-logo {
            width: 70px; height: 70px;
            background: linear-gradient(135deg,#1a3c5e,#2d6a9f);
            border-radius: 18px; display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1.5rem; font-size: 1.8rem; color: #f0a500;
            border: 3px solid #f0a500;
        }
        .form-control { border-radius: 10px; padding: .65rem 1rem; border: 1px solid #e2e8f0; }
        .form-control:focus { border-color: #1a3c5e; box-shadow: 0 0 0 3px rgba(26,60,94,.1); }
        .btn-login {
            background: linear-gradient(135deg,#1a3c5e,#2d6a9f); color: white;
            border: none; border-radius: 10px; padding: .75rem;
            font-weight: 700; font-size: 1rem; width: 100%;
            transition: all .3s;
        }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(26,60,94,.3); }
    </style>
</head>
<body>
<div class="login-card">
    <div class="login-logo"><i class="fas fa-shield-alt"></i></div>
    <h3 class="text-center fw-900 mb-1" style="color:#1a3c5e;font-weight:900;">لوحة التحكم</h3>
    <p class="text-center text-muted mb-4" style="font-size:.9rem;">دليل فعاليات الجامعة الافتراضية</p>

    <?php if($error): ?>
    <div class="alert alert-danger py-2" style="font-size:.9rem;">
        <i class="fas fa-exclamation-circle me-1"></i><?php echo $error; ?>
    </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label fw-600">اسم المستخدم</label>
            <div class="input-group">
                <span class="input-group-text" style="border-radius:10px 0 0 10px;background:#f8fafc;border-color:#e2e8f0;">
                    <i class="fas fa-user text-muted"></i>
                </span>
                <input type="text" name="username" class="form-control" 
                       placeholder="admin" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
                       style="border-radius:0 10px 10px 0;" required>
            </div>
        </div>
        <div class="mb-4">
            <label class="form-label fw-600">كلمة المرور</label>
            <div class="input-group">
                <span class="input-group-text" style="border-radius:10px 0 0 10px;background:#f8fafc;border-color:#e2e8f0;">
                    <i class="fas fa-lock text-muted"></i>
                </span>
                <input type="password" name="password" class="form-control" 
                       placeholder="••••••" style="border-radius:0 10px 10px 0;" required>
            </div>
        </div>
        <button type="submit" class="btn-login">
            <i class="fas fa-sign-in-alt me-2"></i>تسجيل الدخول
        </button>
    </form>
    <div class="text-center mt-4">
        <a href="../index.php" class="text-decoration-none text-muted" style="font-size:.88rem;">
            <i class="fas fa-arrow-right me-1"></i>العودة للموقع
        </a>
    </div>
    <div class="mt-3 p-3 rounded-2" style="background:#f0f7ff;border:1px solid #d1e3f8;font-size:.82rem;color:#1a3c5e;">
        <i class="fas fa-info-circle me-1"></i>
        المستخدم: <strong>admin</strong> | كلمة المرور: <strong>admin</strong>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
