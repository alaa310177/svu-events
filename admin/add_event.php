<?php
session_start();
if (!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
require_once '../db.php';

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category    = trim($_POST['category'] ?? '');
    $location    = trim($_POST['location'] ?? '');
    $event_date  = trim($_POST['event_date'] ?? '');
    $image       = trim($_POST['image'] ?? '');

    if (!$title || !$category || !$event_date) {
        $error = 'يرجى ملء جميع الحقول المطلوبة.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO events (title, description, category, location, event_date, image) VALUES (?,?,?,?,?,?)");
        $stmt->execute([$title, $description, $category, $location, $event_date, $image]);
        $success = 'تمت إضافة الفعالية بنجاح!';
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة فعالية - لوحة التحكم</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>
        * { box-sizing:border-box; }
        body { font-family:'Cairo',sans-serif; background:#f1f5f9; color:#1e293b; }
        .admin-sidebar { width:260px;background:linear-gradient(180deg,#0f2540,#1a3c5e);min-height:100vh;position:fixed;top:0;right:0;z-index:100;padding:1.5rem 0; }
        .admin-main { margin-right:260px; padding:2rem; min-height:100vh; }
        .sidebar-logo { padding:0 1.5rem 1.5rem;border-bottom:1px solid rgba(255,255,255,0.1);margin-bottom:1rem; }
        .sidebar-logo h5 { color:white;font-weight:900;margin:0;font-size:1rem; }
        .sidebar-logo p { color:rgba(255,255,255,0.5);font-size:.75rem;margin:0; }
        .sidebar-nav a { display:flex;align-items:center;gap:.75rem;padding:.7rem 1.5rem;color:rgba(255,255,255,0.7);text-decoration:none;font-size:.9rem;font-weight:600;transition:all .2s;border-right:3px solid transparent; }
        .sidebar-nav a:hover, .sidebar-nav a.active { background:rgba(255,255,255,0.08);color:#f0a500;border-right-color:#f0a500; }
        .sidebar-nav a i { width:18px;text-align:center; }
        .admin-topbar { background:white;border-radius:12px;padding:1rem 1.5rem;display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;box-shadow:0 2px 12px rgba(0,0,0,.06);border:1px solid #e2e8f0; }
        .form-card { background:white;border-radius:12px;border:1px solid #e2e8f0;box-shadow:0 2px 12px rgba(0,0,0,.05);padding:2rem; }
        .form-control, .form-select { border-radius:10px;border:1px solid #e2e8f0;font-family:'Cairo',sans-serif;padding:.65rem 1rem; }
        .form-control:focus, .form-select:focus { border-color:#1a3c5e;box-shadow:0 0 0 3px rgba(26,60,94,.1); }
        .form-label { font-weight:700;color:#334155;font-size:.9rem; }
        .btn-submit { background:linear-gradient(135deg,#1a3c5e,#2d6a9f);color:white;border:none;border-radius:10px;padding:.75rem 2rem;font-weight:700;font-family:'Cairo',sans-serif;transition:all .3s; }
        .btn-submit:hover { transform:translateY(-2px);box-shadow:0 8px 24px rgba(26,60,94,.25);color:white; }
        @media(max-width:768px){.admin-sidebar{display:none;}.admin-main{margin-right:0;padding:1rem;}}
    </style>
</head>
<body>
<div class="admin-sidebar">
    <div class="sidebar-logo">
        <div class="d-flex align-items-center gap-2">
            <div style="width:36px;height:36px;background:rgba(240,165,0,0.2);border-radius:8px;display:flex;align-items:center;justify-content:center;border:2px solid #f0a500;">
                <i class="fas fa-university" style="color:#f0a500;font-size:1rem;"></i>
            </div>
            <div><h5>SVU Events</h5><p>لوحة التحكم</p></div>
        </div>
    </div>
    <nav class="sidebar-nav">
        <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i>لوحة التحكم</a>
        <a href="add_event.php" class="active"><i class="fas fa-plus-circle"></i>إضافة فعالية</a>
        <a href="../index.php" target="_blank"><i class="fas fa-globe"></i>عرض الموقع</a>
        <div style="border-top:1px solid rgba(255,255,255,0.1);margin:1rem 0;"></div>
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i>تسجيل الخروج</a>
    </nav>
</div>

<div class="admin-main">
    <div class="admin-topbar">
        <div>
            <h5 class="mb-0 fw-700">إضافة فعالية جديدة</h5>
            <p class="mb-0 text-muted" style="font-size:.8rem;">أدخل بيانات الفعالية الجديدة</p>
        </div>
        <a href="dashboard.php" class="btn btn-sm btn-outline-secondary" style="border-radius:8px;">
            <i class="fas fa-arrow-right me-1"></i>العودة
        </a>
    </div>

    <?php if($success): ?>
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
        <a href="dashboard.php" class="btn btn-sm btn-success ms-3">عرض الفعاليات</a>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
    <?php if($error): ?>
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <div class="form-card">
        <form method="POST">
            <div class="row g-4">
                <div class="col-12">
                    <label class="form-label"><i class="fas fa-heading me-1 text-warning"></i>عنوان الفعالية <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" placeholder="أدخل عنوان الفعالية" 
                           value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fas fa-tags me-1 text-warning"></i>التصنيف <span class="text-danger">*</span></label>
                    <select name="category" class="form-select" required>
                        <option value="">اختر التصنيف</option>
                        <option value="ثقافة"  <?php echo (($_POST['category'] ?? '')==='ثقافة')?'selected':''; ?>>ثقافة</option>
                        <option value="رياضة"  <?php echo (($_POST['category'] ?? '')==='رياضة')?'selected':''; ?>>رياضة</option>
                        <option value="موسيقى" <?php echo (($_POST['category'] ?? '')==='موسيقى')?'selected':''; ?>>موسيقى</option>
                        <option value="عائلي"  <?php echo (($_POST['category'] ?? '')==='عائلي')?'selected':''; ?>>عائلي</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fas fa-calendar me-1 text-warning"></i>تاريخ الفعالية <span class="text-danger">*</span></label>
                    <input type="date" name="event_date" class="form-control" 
                           value="<?php echo htmlspecialchars($_POST['event_date'] ?? ''); ?>" required>
                </div>
                <div class="col-12">
                    <label class="form-label"><i class="fas fa-map-marker-alt me-1 text-warning"></i>المكان</label>
                    <input type="text" name="location" class="form-control" placeholder="أدخل مكان الفعالية"
                           value="<?php echo htmlspecialchars($_POST['location'] ?? ''); ?>">
                </div>
                <div class="col-12">
                    <label class="form-label"><i class="fas fa-image me-1 text-warning"></i>رابط الصورة (URL)</label>
                    <input type="url" name="image" class="form-control" placeholder="https://example.com/image.jpg"
                           value="<?php echo htmlspecialchars($_POST['image'] ?? ''); ?>"
                           id="imageUrl">
                    <div class="mt-2" id="imgPreview" style="display:none;">
                        <img id="previewImg" src="" alt="معاينة" style="height:120px;border-radius:8px;border:2px solid #e2e8f0;object-fit:cover;">
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label"><i class="fas fa-align-right me-1 text-warning"></i>وصف الفعالية</label>
                    <textarea name="description" class="form-control" rows="5" 
                              placeholder="أدخل وصفاً تفصيلياً للفعالية..."><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                </div>
                <div class="col-12 d-flex gap-3">
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-plus me-2"></i>إضافة الفعالية
                    </button>
                    <a href="dashboard.php" class="btn btn-outline-secondary" style="border-radius:10px;padding:.65rem 1.5rem;">إلغاء</a>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('imageUrl').addEventListener('input', function() {
    const val = this.value;
    const prev = document.getElementById('imgPreview');
    const img  = document.getElementById('previewImg');
    if (val) { img.src = val; prev.style.display = 'block'; }
    else { prev.style.display = 'none'; }
});
</script>
</body>
</html>
