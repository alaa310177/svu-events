<?php
$pageTitle = 'الرئيسية';
require_once 'db.php';
require_once 'includes/header.php';

// Fetch featured events (this week)
$featured = $pdo->query("SELECT * FROM events ORDER BY event_date ASC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

// Fetch latest events
$latest = $pdo->query("SELECT * FROM events ORDER BY id DESC LIMIT 6")->fetchAll(PDO::FETCH_ASSOC);

$catColors = ['ثقافة'=>'badge-ثقافة','رياضة'=>'badge-رياضة','موسيقى'=>'badge-موسيقى','عائلي'=>'badge-عائلي'];
$catIcons  = ['ثقافة'=>'fa-palette','رياضة'=>'fa-futbol','موسيقى'=>'fa-music','عائلي'=>'fa-users'];

$totalEvents = $pdo->query("SELECT COUNT(*) FROM events")->fetchColumn();
?>

<!-- ===== HERO ===== -->
<section class="hero-section">
    <div class="container py-5">
        <div class="row align-items-center g-4">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="hero-badge"><i class="fas fa-star me-1"></i>الجامعة الافتراضية السورية</div>
                <h1 class="hero-title">
                    اكتشف <span>فعاليات</span><br>الجامعة الافتراضية
                </h1>
                <p class="hero-subtitle mt-3">
                    دليلك الشامل لكل الأنشطة الثقافية، الرياضية، الفنية والاجتماعية في الجامعة الافتراضية السورية.
                </p>
                <div class="d-flex gap-3 flex-wrap mt-4">
                                    <div class="hero-img-wrap">
                    <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=600" 
                         alt="فعاليات الجامعة" class="img-fluid" style="max-height:380px;width:100%;object-fit:cover;">

                   

                    </div>
                </div>
                <div class="hero-stats">
                    <div class="stat-item">
                        <div class="stat-num"><?php echo $totalEvents; ?>+</div>
                        <div class="stat-label">فعالية</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-num">4</div>
                        <div class="stat-label">تصنيف</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-num">∞</div>
                        <div class="stat-label">تجارب</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-block">
                 <div class="fw-900" style="font-size:1.8rem;color:var(--accent);" >
                        
                       <ul><b>الطلاب المشاركين</b></ul>
                       <ul><p>alaa_310177  ----- آلاء المصري </p></ul>
                       <ul><p>Evana_308731 ----- إيفانا النجاد</p></ul>
                       <ul>إيهاب</ul>
                       <ul>محمد</ul>
                       

                    </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== FEATURED SLIDER ===== -->
<section class="slider-section py-5">
    <div class="container">
        <div class="text-center mb-4">
            <span class="section-badge text-white border-warning bg-transparent" style="border-color:rgba(240,165,0,0.5)!important">
                <i class="fas fa-fire me-1"></i>مميزة
            </span>
            <h2 class="section-title text-white mt-1">فعاليات بارزة هذا الأسبوع</h2>
        </div>
        <?php if(!empty($featured)): ?>
        <div class="slider-wrap">
            <div class="slider-track" id="sliderTrack">
                <?php foreach($featured as $ev): ?>
                <div class="slider-slide">
                    <img src="<?php echo htmlspecialchars($ev['image'] ?: 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=600'); ?>" 
                         alt="<?php echo htmlspecialchars($ev['title']); ?>">
                    <div class="slider-overlay">
                        <div class="slider-content">
                            <span class="badge <?php echo $catColors[$ev['category']] ?? 'badge-default'; ?> mb-2">
                                <?php echo htmlspecialchars($ev['category']); ?>
                            </span>
                            <h3><?php echo htmlspecialchars($ev['title']); ?></h3>
                            <p class="mb-2 opacity-75">
                                <i class="fas fa-calendar-alt me-2"></i><?php echo htmlspecialchars($ev['event_date']); ?>
                                &nbsp;&nbsp;<i class="fas fa-map-marker-alt me-2"></i><?php echo htmlspecialchars($ev['location']); ?>
                            </p>
                            <a href="event.php?id=<?php echo $ev['id']; ?>" class="btn btn-accent btn-sm rounded-pill">
                                التفاصيل <i class="fas fa-arrow-left me-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <button class="slider-btn slider-prev" id="sliderPrev"><i class="fas fa-chevron-right"></i></button>
            <button class="slider-btn slider-next" id="sliderNext"><i class="fas fa-chevron-left"></i></button>
        </div>
        <div class="slider-dots">
            <?php for($i=0;$i<count($featured);$i++): ?>
            <button class="slider-dot <?php echo $i===0?'active':''; ?>"></button>
            <?php endfor; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- ===== QUICK CATEGORIES ===== -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-4">
            <span class="section-badge"><i class="fas fa-th-large me-1"></i>اكتشف</span>
            <h2 class="section-title mt-1">تصفح حسب التصنيف</h2>
            <div class="section-divider mx-auto"></div>
        </div>
        <div class="row g-3 justify-content-center">
            <?php
            $categories = [
                ['name'=>'ثقافة','icon'=>'fa-palette','color'=>'#8b5cf6','count'=>null],
                ['name'=>'رياضة','icon'=>'fa-futbol','color'=>'#10b981','count'=>null],
                ['name'=>'موسيقى','icon'=>'fa-music','color'=>'#f59e0b','count'=>null],
                ['name'=>'عائلي','icon'=>'fa-users','color'=>'#ef4444','count'=>null],
            ];
            foreach($categories as $cat):
                $count = $pdo->prepare("SELECT COUNT(*) FROM events WHERE category=?");
                $count->execute([$cat['name']]);
                $cnt = $count->fetchColumn();
            ?>
            <div class="col-6 col-md-3">
                <a href="events.php?category=<?php echo urlencode($cat['name']); ?>" class="text-decoration-none">
                    <div class="text-center p-4 rounded-3 border fade-in-up" 
                         style="background:var(--card-bg);border-color:var(--border)!important;transition:all .3s;"
                         onmouseover="this.style.borderColor='<?php echo $cat['color']; ?>'!important;this.style.transform='translateY(-5px)'"
                         onmouseout="this.style.borderColor='';this.style.transform=''">
                        <div style="width:60px;height:60px;background:<?php echo $cat['color']; ?>22;border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;border:2px solid <?php echo $cat['color']; ?>33;">
                            <i class="fas <?php echo $cat['icon']; ?>" style="color:<?php echo $cat['color']; ?>;font-size:1.6rem;"></i>
                        </div>
                        <h5 class="fw-800 mb-1" style="color:var(--text-main);font-weight:800;"><?php echo $cat['name']; ?></h5>
                        <span class="badge rounded-pill" style="background:<?php echo $cat['color']; ?>22;color:<?php echo $cat['color']; ?>;border:1px solid <?php echo $cat['color']; ?>44;">
                            <?php echo $cnt; ?> فعاليات
                        </span>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===== LATEST EVENTS ===== -->
<section class="py-5" style="background:var(--body-bg)">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <span class="section-badge"><i class="fas fa-clock me-1"></i>جديد</span>
                <h2 class="section-title mt-1">أحدث الفعاليات</h2>
            </div>
            <a href="events.php" class="btn btn-primary-custom">
                عرض الكل <i class="fas fa-arrow-left me-1"></i>
            </a>
        </div>
        <div class="row g-4">
            <?php foreach($latest as $i => $ev): ?>
            <div class="col-lg-4 col-md-6 fade-in-up delay-<?php echo ($i%4)+1; ?>">
                <div class="event-card">
                    <div class="card-img-wrap">
                        <img src="<?php echo htmlspecialchars($ev['image'] ?: 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=400'); ?>" 
                             alt="<?php echo htmlspecialchars($ev['title']); ?>">
                        <span class="card-cat-badge badge text-white <?php echo $catColors[$ev['category']] ?? 'badge-default'; ?>">
                            <i class="fas <?php echo $catIcons[$ev['category']] ?? 'fa-star'; ?> me-1"></i>
                            <?php echo htmlspecialchars($ev['category']); ?>
                        </span>
                    </div>
                    <div class="card-body-inner">
                        <h5 class="card-event-title"><?php echo htmlspecialchars($ev['title']); ?></h5>
                        <div class="card-meta mb-1">
                            <i class="fas fa-calendar-alt me-1"></i><?php echo htmlspecialchars($ev['event_date']); ?>
                        </div>
                        <div class="card-meta mb-2">
                            <i class="fas fa-map-marker-alt me-1"></i><?php echo htmlspecialchars($ev['location']); ?>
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
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
