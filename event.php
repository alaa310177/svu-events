<?php
require_once 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { header('Location: events.php'); exit; }

$stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
$stmt->execute([$id]);
$ev = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$ev) { header('Location: events.php'); exit; }

$pageTitle = $ev['title'];
require_once 'includes/header.php';

// Related events
$rel = $pdo->prepare("SELECT * FROM events WHERE category = ? AND id != ? ORDER BY RAND() LIMIT 3");
$rel->execute([$ev['category'], $id]);
$related = $rel->fetchAll(PDO::FETCH_ASSOC);

$catColors = ['ثقافة'=>'badge-ثقافة','رياضة'=>'badge-رياضة','موسيقى'=>'badge-موسيقى','عائلي'=>'badge-عائلي'];
$catIcons  = ['ثقافة'=>'fa-palette','رياضة'=>'fa-futbol','موسيقى'=>'fa-music','عائلي'=>'fa-users'];
?>

<!-- Detail Hero -->
<div class="detail-hero">
    <img src="<?php echo htmlspecialchars($ev['image'] ?: 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=1200'); ?>" 
         alt="<?php echo htmlspecialchars($ev['title']); ?>">
    <div class="detail-hero-overlay">
        <div class="text-white">
            <span class="badge <?php echo $catColors[$ev['category']] ?? 'badge-default'; ?> mb-2 px-3 py-2">
                <i class="fas <?php echo $catIcons[$ev['category']] ?? 'fa-star'; ?> me-1"></i>
                <?php echo htmlspecialchars($ev['category']); ?>
            </span>
            <h1 class="fw-900 mb-1" style="font-size:2rem;font-weight:900;text-shadow:0 2px 8px rgba(0,0,0,.5)">
                <?php echo htmlspecialchars($ev['title']); ?>
            </h1>
        </div>
    </div>
</div>

<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">الرئيسية</a></li>
            <li class="breadcrumb-item"><a href="events.php" class="text-decoration-none">الفعاليات</a></li>
            <li class="breadcrumb-item active"><?php echo mb_substr(htmlspecialchars($ev['title']),0,30); ?>...</li>
        </ol>
    </nav>

    <div class="row g-4">
        <!-- Main Content -->
        <div class="col-lg-8">
            <div class="detail-body">
                <h2 class="fw-800 mb-4" style="font-weight:800;color:var(--text-main);">
                    <?php echo htmlspecialchars($ev['title']); ?>
                </h2>
                
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="p-3 rounded-2" style="background:var(--body-bg);border:1px solid var(--border);">
                            <div class="text-warning mb-1"><i class="fas fa-calendar-alt fa-lg"></i></div>
                            <div class="fw-600" style="font-size:.8rem;color:var(--text-muted);">التاريخ</div>
                            <div class="fw-700" style="color:var(--text-main);">
                                <?php echo date('d/m/Y', strtotime($ev['event_date'])); ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded-2" style="background:var(--body-bg);border:1px solid var(--border);">
                            <div class="text-warning mb-1"><i class="fas fa-map-marker-alt fa-lg"></i></div>
                            <div class="fw-600" style="font-size:.8rem;color:var(--text-muted);">المكان</div>
                            <div class="fw-700" style="color:var(--text-main);"><?php echo htmlspecialchars($ev['location']); ?></div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded-2" style="background:var(--body-bg);border:1px solid var(--border);">
                            <div class="text-warning mb-1"><i class="fas fa-tag fa-lg"></i></div>
                            <div class="fw-600" style="font-size:.8rem;color:var(--text-muted);">التصنيف</div>
                            <div class="fw-700" style="color:var(--text-main);"><?php echo htmlspecialchars($ev['category']); ?></div>
                        </div>
                    </div>
                </div>

                <h5 class="fw-700 mb-3" style="color:var(--text-main);">
                    <i class="fas fa-align-right me-2 text-warning"></i>وصف الفعالية
                </h5>
                <p style="color:var(--text-main);line-height:2;font-size:1.05rem;">
                    <?php echo nl2br(htmlspecialchars($ev['description'])); ?>
                </p>

                <!-- Action Buttons -->
                <div class="d-flex gap-2 flex-wrap mt-4 pt-3" style="border-top:1px solid var(--border)">
                    <button class="btn btn-primary-custom" 
                            onclick="addToCalendar('<?php echo addslashes($ev['title']); ?>','<?php echo $ev['event_date']; ?>','<?php echo addslashes($ev['location']); ?>')">
                        <i class="fas fa-calendar-plus me-2"></i>أضف للتقويم
                    </button>
                    <button class="btn btn-accent" 
                            onclick="shareEvent('<?php echo addslashes($ev['title']); ?>','<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>')">
                        <i class="fas fa-share-alt me-2"></i>شارك الفعالية
                    </button>
                    <button class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#registerModal">
                        <i class="fas fa-ticket-alt me-2"></i>تسجيل للحضور
                    </button>
                    <a href="events.php" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-right me-2"></i>الفعاليات
                    </a>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="detail-body mb-4" style="margin-top:0;">
                <h6 class="fw-700 mb-3" style="color:var(--text-main);">
                    <i class="fas fa-share-nodes me-2 text-warning"></i>شارك على
                </h6>
                <div class="d-flex gap-2">
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode('http://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']); ?>" 
                       target="_blank" class="btn btn-sm flex-fill" style="background:#1877f2;color:white;border-radius:8px;">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://twitter.com/intent/tweet?text=<?php echo urlencode($ev['title']); ?>&url=<?php echo urlencode('http://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']); ?>" 
                       target="_blank" class="btn btn-sm flex-fill" style="background:#1da1f2;color:white;border-radius:8px;">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="https://wa.me/?text=<?php echo urlencode($ev['title'].' - '.('http://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'])); ?>" 
                       target="_blank" class="btn btn-sm flex-fill" style="background:#25d366;color:white;border-radius:8px;">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Events -->
    <?php if(!empty($related)): ?>
    <div class="mt-5">
        <h4 class="fw-800 mb-4" style="font-weight:800;color:var(--text-main);">
            <i class="fas fa-th me-2 text-warning"></i>فعاليات ذات صلة
        </h4>
        <div class="row g-4">
            <?php foreach($related as $r): ?>
            <div class="col-md-4">
                <div class="event-card">
                    <div class="card-img-wrap">
                        <img src="<?php echo htmlspecialchars($r['image'] ?: 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=400'); ?>" 
                             alt="<?php echo htmlspecialchars($r['title']); ?>" loading="lazy">
                        <span class="card-cat-badge badge text-white <?php echo $catColors[$r['category']] ?? 'badge-default'; ?>">
                            <?php echo htmlspecialchars($r['category']); ?>
                        </span>
                    </div>
                    <div class="card-body-inner">
                        <h6 class="card-event-title"><?php echo htmlspecialchars($r['title']); ?></h6>
                        <div class="card-meta mb-2">
                            <i class="fas fa-calendar-alt me-1"></i><?php echo htmlspecialchars($r['event_date']); ?>
                        </div>
                        <a href="event.php?id=<?php echo $r['id']; ?>" class="btn btn-primary-custom btn-sm w-100">التفاصيل</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Register Modal -->
<div class="modal fade" id="registerModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background:var(--card-bg);border:1px solid var(--border);border-radius:16px;">
            <div class="modal-header" style="border-color:var(--border);">
                <h5 class="modal-title fw-700" style="color:var(--text-main);">
                    <i class="fas fa-ticket-alt me-2 text-warning"></i>
                    تسجيل للحضور: <?php echo htmlspecialchars(mb_substr($ev['title'],0,30)); ?>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">الاسم الكامل</label>
                    <input type="text" class="form-control" placeholder="أدخل اسمك الكامل">
                </div>
                <div class="mb-3">
                    <label class="form-label">البريد الإلكتروني</label>
                    <input type="email" class="form-control" placeholder="أدخل بريدك الإلكتروني">
                </div>
                <div class="mb-3">
                    <label class="form-label">رقم الهاتف (اختياري)</label>
                    <input type="tel" class="form-control" placeholder="رقم الهاتف">
                </div>
            </div>
            <div class="modal-footer" style="border-color:var(--border);">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-primary-custom" data-bs-dismiss="modal" 
                        onclick="alert('تم تسجيلك بنجاح! سيصلك تأكيد على بريدك الإلكتروني.')">
                    <i class="fas fa-check me-1"></i>تأكيد التسجيل
                </button>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
