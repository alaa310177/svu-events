<?php
session_start();
if (!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
require_once '../db.php';

$events = $pdo->query("SELECT * FROM events ORDER BY event_date DESC")->fetchAll(PDO::FETCH_ASSOC);
$total  = count($events);
$cats   = $pdo->query("SELECT category, COUNT(*) as cnt FROM events GROUP BY category")->fetchAll(PDO::FETCH_ASSOC);

$catColors = ['ثقافة'=>'#8b5cf6','رياضة'=>'#10b981','موسيقى'=>'#f59e0b','عائلي'=>'#ef4444'];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - دليل الفعاليات</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { font-family:'Cairo',sans-serif; background:#f1f5f9; color:#1e293b; }
        .admin-sidebar {
            width: 260px; background:linear-gradient(180deg,#0f2540,#1a3c5e);
            min-height:100vh; position:fixed; top:0; right:0; z-index:100;
            padding: 1.5rem 0;
        }
        .admin-main { margin-right:260px; padding:2rem; min-height:100vh; }
        .sidebar-logo { padding:0 1.5rem 1.5rem; border-bottom:1px solid rgba(255,255,255,0.1); margin-bottom:1rem; }
        .sidebar-logo h5 { color:white; font-weight:900; margin:0; font-size:1rem; }
        .sidebar-logo p { color:rgba(255,255,255,0.5); font-size:.75rem; margin:0; }
        .sidebar-nav a {
            display:flex; align-items:center; gap:.75rem;
            padding:.7rem 1.5rem; color:rgba(255,255,255,0.7);
            text-decoration:none; font-size:.9rem; font-weight:600;
            transition:all .2s; border-right:3px solid transparent;
        }
        .sidebar-nav a:hover, .sidebar-nav a.active {
            background:rgba(255,255,255,0.08); color:#f0a500;
            border-right-color:#f0a500;
        }
        .sidebar-nav a i { width:18px; text-align:center; }
        .admin-topbar {
            background:white; border-radius:12px; padding:1rem 1.5rem;
            display:flex; justify-content:space-between; align-items:center;
            margin-bottom:1.5rem; box-shadow:0 2px 12px rgba(0,0,0,.06);
            border:1px solid #e2e8f0;
        }
        .stat-card {
            background:white; border-radius:12px; padding:1.25rem 1.5rem;
            border:1px solid #e2e8f0; box-shadow:0 2px 12px rgba(0,0,0,.05);
        }
        .stat-icon { width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.3rem; }
        .table-card {
            background:white; border-radius:12px; border:1px solid #e2e8f0;
            box-shadow:0 2px 12px rgba(0,0,0,.05); overflow:hidden;
        }
        .table-header { padding:1rem 1.5rem; border-bottom:1px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center; }
        .table thead th { background:#f8fafc; color:#64748b; font-size:.8rem; font-weight:700; text-transform:uppercase; letter-spacing:.05em; border:none; padding:.75rem 1rem; }
        .table tbody td { padding:.85rem 1rem; vertical-align:middle; border-color:#f1f5f9; font-size:.9rem; }
        .table tbody tr:hover { background:#f8fafc; }
        .badge-cat { padding:4px 10px; border-radius:50px; font-size:.75rem; font-weight:700; }
        .btn-sm { border-radius:8px; font-size:.8rem; }
        .search-input { border-radius:8px; border:1px solid #e2e8f0; padding:.45rem .9rem; font-family:'Cairo',sans-serif; }
        .search-input:focus { border-color:#1a3c5e; box-shadow:0 0 0 3px rgba(26,60,94,.1); outline:none; }
        @media(max-width:768px){
            .admin-sidebar { display:none; }
            .admin-main { margin-right:0; padding:1rem; }
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="admin-sidebar">
    <div class="sidebar-logo">
        <div class="d-flex align-items-center gap-2">
            <div style="width:36px;height:36px;background:rgba(240,165,0,0.2);border-radius:8px;display:flex;align-items:center;justify-content:center;border:2px solid #f0a500;">
                <i class="fas fa-university" style="color:#f0a500;font-size:1rem;"></i>
            </div>
            <div>
                <h5>SVU Events</h5>
                <p>لوحة التحكم</p>
            </div>
        </div>
    </div>
    <nav class="sidebar-nav">
        <a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i>لوحة التحكم</a>
        <a href="add_event.php"><i class="fas fa-plus-circle"></i>إضافة فعالية</a>
        <a href="../index.php" target="_blank"><i class="fas fa-globe"></i>عرض الموقع</a>
        <div style="border-top:1px solid rgba(255,255,255,0.1);margin:1rem 0;"></div>
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i>تسجيل الخروج</a>
    </nav>
    <div style="position:absolute;bottom:1rem;width:100%;padding:0 1.5rem;font-size:.75rem;color:rgba(255,255,255,0.4);text-align:center;">
        مرحباً، <strong style="color:rgba(255,255,255,0.7);"><?php echo htmlspecialchars($_SESSION['admin']); ?></strong>
    </div>
</div>

<!-- Main Content -->
<div class="admin-main">
    <!-- Topbar -->
    <div class="admin-topbar">
        <div>
            <h5 class="mb-0 fw-700" style="color:#1e293b;">لوحة التحكم</h5>
            <p class="mb-0 text-muted" style="font-size:.8rem;">إدارة فعاليات الجامعة الافتراضية</p>
        </div>
        <div class="d-flex gap-2">
            <a href="add_event.php" class="btn btn-sm" style="background:linear-gradient(135deg,#1a3c5e,#2d6a9f);color:white;border-radius:8px;padding:.45rem 1rem;">
                <i class="fas fa-plus me-1"></i>فعالية جديدة
            </a>
            <a href="logout.php" class="btn btn-sm btn-outline-danger" style="border-radius:8px;">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </div>

    <!-- Stats -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#1a3c5e22;"><i class="fas fa-calendar-alt" style="color:#1a3c5e;"></i></div>
                    <div>
                        <div style="font-size:1.5rem;font-weight:900;color:#1a3c5e;"><?php echo $total; ?></div>
                        <div style="font-size:.8rem;color:#64748b;">إجمالي الفعاليات</div>
                    </div>
                </div>
            </div>
        </div>
        <?php foreach($cats as $cat): ?>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:<?php echo ($catColors[$cat['category']] ?? '#6366f1'); ?>22;">
                        <i class="fas fa-tag" style="color:<?php echo ($catColors[$cat['category']] ?? '#6366f1'); ?>;"></i>
                    </div>
                    <div>
                        <div style="font-size:1.5rem;font-weight:900;color:<?php echo ($catColors[$cat['category']] ?? '#6366f1'); ?>;"><?php echo $cat['cnt']; ?></div>
                        <div style="font-size:.8rem;color:#64748b;"><?php echo htmlspecialchars($cat['category']); ?></div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Events Table -->
    <div class="table-card">
        <div class="table-header">
            <h6 class="mb-0 fw-700" style="color:#1e293b;">
                <i class="fas fa-list me-2 text-primary"></i>قائمة الفعاليات
            </h6>
            <input type="text" class="search-input" id="tableSearch" placeholder="ابحث في الجدول..." style="width:220px;">
        </div>
        <div class="table-responsive">
            <table class="table mb-0" id="eventsTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>الصورة</th>
                        <th>العنوان</th>
                        <th>التصنيف</th>
                        <th>التاريخ</th>
                        <th>المكان</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($events as $i => $ev): ?>
                    <tr>
                        <td class="text-muted"><?php echo $ev['id']; ?></td>
                        <td>
                            <img src="<?php echo htmlspecialchars($ev['image'] ?: 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=60'); ?>" 
                                 alt="" style="width:48px;height:36px;object-fit:cover;border-radius:6px;">
                        </td>
                        <td class="fw-600"><?php echo htmlspecialchars(mb_substr($ev['title'],0,35)); ?><?php echo strlen($ev['title'])>35?'...':''; ?></td>
                        <td>
                            <span class="badge badge-cat text-white" 
                                  style="background:<?php echo $catColors[$ev['category']] ?? '#6366f1'; ?>">
                                <?php echo htmlspecialchars($ev['category']); ?>
                            </span>
                        </td>
                        <td><?php echo date('d/m/Y',strtotime($ev['event_date'])); ?></td>
                        <td style="color:#64748b;font-size:.85rem;"><?php echo htmlspecialchars(mb_substr($ev['location'],0,25)); ?></td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="../event.php?id=<?php echo $ev['id']; ?>" target="_blank" 
                                   class="btn btn-sm btn-outline-primary" title="عرض">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="edit_event.php?id=<?php echo $ev['id']; ?>" 
                                   class="btn btn-sm btn-outline-warning" title="تعديل">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="delete_event.php?id=<?php echo $ev['id']; ?>" 
                                   class="btn btn-sm btn-outline-danger" title="حذف"
                                   onclick="return confirm('هل أنت متأكد من حذف هذه الفعالية؟')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($events)): ?>
                    <tr><td colspan="7" class="text-center py-4 text-muted">لا توجد فعاليات بعد</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Table search
document.getElementById('tableSearch').addEventListener('input', function() {
    const val = this.value.toLowerCase();
    document.querySelectorAll('#eventsTable tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(val) ? '' : 'none';
    });
});
</script>
</body>
</html>
