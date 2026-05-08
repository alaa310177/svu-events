<?php
$pageTitle = 'الفعاليات';
require_once 'db.php';
require_once 'includes/header.php';

$category = isset($_GET['category']) ? $_GET['category'] : '';
$search   = isset($_GET['search'])   ? $_GET['search']   : '';
$date     = isset($_GET['date'])     ? $_GET['date']     : '';

$sql    = "SELECT * FROM events WHERE 1=1";
$params = [];

if ($category) { $sql .= " AND category = ?"; $params[] = $category; }
if ($search)   { $sql .= " AND title LIKE ?"; $params[] = "%$search%"; }
if ($date)     { $sql .= " AND event_date = ?"; $params[] = $date; }

$sql .= " ORDER BY event_date ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);

$catColors = ['ثقافة'=>'badge-ثقافة','رياضة'=>'badge-رياضة','موسيقى'=>'badge-موسيقى','عائلي'=>'badge-عائلي'];
$catIcons  = ['ثقافة'=>'fa-palette','رياضة'=>'fa-futbol','موسيقى'=>'fa-music','عائلي'=>'fa-users'];
?>

<!-- Page Header -->
<div class="py-5 mb-4" style="background:var(--gradient);">
    <div class="container text-center text-white">
        <h1 class="fw-900 mb-2" style="font-size:2.2rem;font-weight:900;">
            <i class="fas fa-calendar-alt me-2"></i>الفعاليات
        </h1>
        <p class="opacity-75 mb-0">اكتشف جميع فعاليات الجامعة الافتراضية في مكان واحد</p>
        <nav aria-label="breadcrumb" class="mt-3">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="index.php" class="text-warning text-decoration-none">الرئيسية</a></li>
                <li class="breadcrumb-item active text-white">الفعاليات</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container pb-5">

    <!-- Search & Filter Bar -->
    <div class="search-bar mb-4">
        <form method="GET" action="events.php">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label"><i class="fas fa-search me-1"></i>البحث</label>
                    <input type="text" name="search" class="form-control" 
                           placeholder="ابحث عن فعالية..." 
                           value="<?php echo htmlspecialchars($search); ?>"
                           id="searchInput">
                </div>
                <div class="col-md-3">
                    <label class="form-label"><i class="fas fa-tags me-1"></i>التصنيف</label>
                    <select name="category" class="form-select">
                        <option value="">جميع التصنيفات</option>
                        <option value="ثقافة"   <?php echo $category==='ثقافة'?'selected':'';?>>ثقافة</option>
                        <option value="رياضة"   <?php echo $category==='رياضة'?'selected':'';?>>رياضة</option>
                        <option value="موسيقى"  <?php echo $category==='موسيقى'?'selected':'';?>>موسيقى</option>
                        <option value="عائلي"   <?php echo $category==='عائلي'?'selected':'';?>>عائلي</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label"><i class="fas fa-calendar me-1"></i>التاريخ</label>
                    <input type="date" name="date" class="form-control" 
                           value="<?php echo htmlspecialchars($date); ?>"
                           id="dateFilter">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary-custom w-100">
                        <i class="fas fa-search me-1"></i>بحث
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Category Quick Filters -->
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="events.php" class="cat-btn cat-filter-btn <?php echo !$category?'active':''; ?>" data-cat="all">
            <i class="fas fa-th-large"></i> الكل
        </a>
        <a href="events.php?category=ثقافة" class="cat-btn cat-filter-btn <?php echo $category==='ثقافة'?'active':''; ?>" data-cat="ثقافة">
            <i class="fas fa-palette"></i> ثقافة
        </a>
        <a href="events.php?category=رياضة" class="cat-btn cat-filter-btn <?php echo $category==='رياضة'?'active':''; ?>" data-cat="رياضة">
            <i class="fas fa-futbol"></i> رياضة
        </a>
        <a href="events.php?category=موسيقى" class="cat-btn cat-filter-btn <?php echo $category==='موسيقى'?'active':''; ?>" data-cat="موسيقى">
            <i class="fas fa-music"></i> موسيقى
        </a>
        <a href="events.php?category=عائلي" class="cat-btn cat-filter-btn <?php echo $category==='عائلي'?'active':''; ?>" data-cat="عائلي">
            <i class="fas fa-users"></i> عائلي
        </a>
    </div>

    <!-- Results Count -->
    <div class="mb-3 text-muted" style="font-size:.9rem;">
        <i class="fas fa-list-ul me-1"></i>
        <?php echo count($events); ?> فعالية
        <?php if($category): ?> في تصنيف <strong><?php echo htmlspecialchars($category); ?></strong><?php endif; ?>
        <?php if($search): ?> تطابق "<strong><?php echo htmlspecialchars($search); ?></strong>"<?php endif; ?>
    </div>

    <!-- Events Grid -->
    <?php if(empty($events)): ?>
    <div class="text-center py-5">
        <div style="font-size:4rem;opacity:.3;"><i class="fas fa-calendar-times"></i></div>
        <h4 class="mt-3 text-muted">لا توجد فعاليات</h4>
        <p class="text-muted">جرب تغيير معايير البحث أو التصفية</p>
        <a href="events.php" class="btn btn-primary-custom mt-2">عرض جميع الفعاليات</a>
    </div>
    <?php else: ?>
    <div class="row g-4" id="eventsGrid">
        <?php foreach($events as $i => $ev): ?>
        <div class="col-lg-4 col-md-6 event-card-wrap fade-in-up delay-<?php echo ($i%4)+1; ?>"
             data-cat="<?php echo htmlspecialchars($ev['category']); ?>"
             data-title="<?php echo mb_strtolower(htmlspecialchars($ev['title'])); ?>"
             data-date="<?php echo htmlspecialchars($ev['event_date']); ?>">
            <div class="event-card">
                <div class="card-img-wrap">
                    <img src="<?php echo htmlspecialchars($ev['image'] ?: 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=400'); ?>" 
                         alt="<?php echo htmlspecialchars($ev['title']); ?>"
                         loading="lazy">
                    <span class="card-cat-badge badge text-white <?php echo $catColors[$ev['category']] ?? 'badge-default'; ?>">
                        <i class="fas <?php echo $catIcons[$ev['category']] ?? 'fa-star'; ?> me-1"></i>
                        <?php echo htmlspecialchars($ev['category']); ?>
                    </span>
                </div>
                <div class="card-body-inner">
                    <h5 class="card-event-title"><?php echo htmlspecialchars($ev['title']); ?></h5>
                    <div class="card-meta mb-1">
                        <i class="fas fa-calendar-alt me-1"></i>
                        <?php echo date('d/m/Y', strtotime($ev['event_date'])); ?>
                    </div>
                    <div class="card-meta mb-2">
                        <i class="fas fa-map-marker-alt me-1"></i>
                        <?php echo htmlspecialchars($ev['location']); ?>
                    </div>
                    <p class="card-desc"><?php echo htmlspecialchars($ev['description']); ?></p>
                    <a href="event.php?id=<?php echo $ev['id']; ?>" class="btn btn-primary-custom btn-sm w-100">
                        <i class="fas fa-eye me-1"></i>التفاصيل
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

</div>

<?php require_once 'includes/footer.php'; ?>
