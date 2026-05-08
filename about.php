<?php
$pageTitle = 'عن الدليل';
require_once 'db.php';
require_once 'includes/header.php';
?>

<div class="py-5" style="background:var(--gradient);">
    <div class="container text-center text-white py-2">
        <h1 class="fw-900 mb-2" style="font-size:2.2rem;font-weight:900;">
            <i class="fas fa-info-circle me-2"></i>عن الدليل
        </h1>
        <p class="opacity-75 mb-0">تعرف على رسالتنا ورؤيتنا لإثراء الحياة الجامعية</p>
    </div>
</div>

<div class="container py-5">

    <!-- About Section -->
    <div class="row g-5 align-items-center mb-5">
        <div class="col-lg-6 fade-in-up">
            <span class="section-badge"><i class="fas fa-university me-1"></i>من نحن</span>
            <h2 class="section-title mt-2 mb-3">دليل فعاليات الجامعة الافتراضية السورية</h2>
            <p style="color:var(--text-muted);line-height:2;font-size:1rem;">
                دليل الفعاليات هو منصة رقمية شاملة تهدف إلى تجميع وعرض جميع الأنشطة والفعاليات 
                التي تنظمها الجامعة الافتراضية السورية، لتكون مرجعاً موحداً لطلابها وأعضاء هيئة 
                التدريس والمهتمين من خارج الجامعة.
            </p>
            <p style="color:var(--text-muted);line-height:2;font-size:1rem;">
                نسعى إلى تعزيز الحياة الجامعية وتشجيع المشاركة الفعالة في الأنشطة الثقافية 
                والرياضية والاجتماعية، مما يُسهم في بناء مجتمع جامعي متماسك ومتفاعل.
            </p>
            <div class="row g-3 mt-2">
                <div class="col-6">
                    <div class="p-3 text-center rounded-2" style="background:var(--body-bg);border:1px solid var(--border);">
                        <div class="fw-900" style="font-size:1.8rem;color:var(--accent);">2024</div>
                        <div class="text-muted" style="font-size:.85rem;">سنة الإطلاق</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-3 text-center rounded-2" style="background:var(--body-bg);border:1px solid var(--border);">
                        <div class="fw-900" style="font-size:1.8rem;color:var(--accent);">100+</div>
                        <div class="text-muted" style="font-size:.85rem;">فعالية سنوياً</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6 fade-in-up delay-2">
            <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=600" 
                 alt="عن الجامعة" class="img-fluid rounded-3" 
                 style="box-shadow:var(--shadow-hover);border:3px solid rgba(240,165,0,0.2);">
        </div>
    </div>

    <!-- Vision & Mission -->
    <div class="row g-4 mb-5">
        <div class="col-md-4 fade-in-up delay-1">
            <div class="text-center p-4 rounded-3" style="background:var(--card-bg);border:1px solid var(--border);box-shadow:var(--shadow);height:100%;">
                <div style="width:70px;height:70px;background:rgba(240,165,0,0.1);border-radius:20px;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;border:2px solid rgba(240,165,0,0.3);">
                    <i class="fas fa-eye" style="color:var(--accent);font-size:1.8rem;"></i>
                </div>
                <h5 class="fw-700 mb-3" style="color:var(--text-main);">الرؤية</h5>
                <p style="color:var(--text-muted);line-height:1.9;">
                    أن نكون المرجع الأول والأشمل لفعاليات الجامعة الافتراضية السورية، ونموذجاً يُحتذى به في التوثيق الرقمي للحياة الجامعية.
                </p>
            </div>
        </div>
        <div class="col-md-4 fade-in-up delay-2">
            <div class="text-center p-4 rounded-3" style="background:var(--card-bg);border:1px solid var(--border);box-shadow:var(--shadow);height:100%;">
                <div style="width:70px;height:70px;background:rgba(26,60,94,0.1);border-radius:20px;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;border:2px solid rgba(26,60,94,0.3);">
                    <i class="fas fa-bullseye" style="color:var(--primary);font-size:1.8rem;"></i>
                </div>
                <h5 class="fw-700 mb-3" style="color:var(--text-main);">الرسالة</h5>
                <p style="color:var(--text-muted);line-height:1.9;">
                    توفير منصة تفاعلية سهلة الاستخدام تُمكّن الطلاب وأعضاء هيئة التدريس من الاطلاع على جميع فعاليات الجامعة والمشاركة فيها.
                </p>
            </div>
        </div>
        <div class="col-md-4 fade-in-up delay-3">
            <div class="text-center p-4 rounded-3" style="background:var(--card-bg);border:1px solid var(--border);box-shadow:var(--shadow);height:100%;">
                <div style="width:70px;height:70px;background:rgba(16,185,129,0.1);border-radius:20px;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;border:2px solid rgba(16,185,129,0.3);">
                    <i class="fas fa-heart" style="color:#10b981;font-size:1.8rem;"></i>
                </div>
                <h5 class="fw-700 mb-3" style="color:var(--text-main);">القيم</h5>
                <p style="color:var(--text-muted);line-height:1.9;">
                    الشفافية، الشمولية، سهولة الوصول، والابتكار في تقديم المحتوى الجامعي بصورة رقمية عصرية وجذابة.
                </p>
            </div>
        </div>
    </div>

    <!-- Team -->
    <div class="text-center mb-4">
        <span class="section-badge"><i class="fas fa-users me-1"></i>الفريق</span>
        <h2 class="section-title mt-1">فريق العمل</h2>
        <div class="section-divider mx-auto"></div>
    </div>
    <div class="row g-4 mb-5">
        <?php
        $team = [
            ['name'=>'د. باسل الخطيب','role'=>'المشرف على المشروع','icon'=>'fa-chalkboard-teacher','color'=>'#8b5cf6'],
            ['name'=>'فريق التطوير','role'=>'مطورو الواجهة والخلفية','icon'=>'fa-code','color'=>'#10b981'],
            ['name'=>'فريق التصميم','role'=>'مصممو واجهة المستخدم','icon'=>'fa-palette','color'=>'#f59e0b'],
            ['name'=>'فريق المحتوى','role'=>'محرري ومنسقي الفعاليات','icon'=>'fa-pen-nib','color'=>'#ef4444'],
        ];
        foreach($team as $m): ?>
        <div class="col-lg-3 col-md-6 fade-in-up">
            <div class="team-card">
                <div class="team-avatar" style="background:<?php echo $m['color']; ?>22;border-color:<?php echo $m['color']; ?>;">
                    <i class="fas <?php echo $m['icon']; ?>" style="color:<?php echo $m['color']; ?>;"></i>
                </div>
                <h6 class="fw-700 mb-1" style="color:var(--text-main);"><?php echo $m['name']; ?></h6>
                <p class="text-muted mb-3" style="font-size:.85rem;"><?php echo $m['role']; ?></p>
                <div class="d-flex justify-content-center gap-2">
                    <span class="social-btn" style="background:var(--body-bg);"><i class="fab fa-linkedin-in" style="color:var(--text-muted);font-size:.8rem;"></i></span>
                    <span class="social-btn" style="background:var(--body-bg);"><i class="fab fa-twitter" style="color:var(--text-muted);font-size:.8rem;"></i></span>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Event Submission Policies -->
    <div class="p-4 rounded-3 fade-in-up" style="background:var(--card-bg);border:1px solid var(--border);box-shadow:var(--shadow);">
        <h4 class="fw-700 mb-4" style="color:var(--text-main);">
            <i class="fas fa-file-alt me-2 text-warning"></i>سياسات تقديم الفعاليات
        </h4>
        <div class="row g-4">
            <div class="col-md-6">
                <h6 class="fw-700 mb-2" style="color:var(--primary);">
                    <i class="fas fa-check-circle me-1 text-success"></i>شروط القبول
                </h6>
                <ul style="color:var(--text-muted);line-height:2;padding-right:1.2rem;">
                    <li>أن تكون الفعالية مرتبطة بالجامعة الافتراضية السورية</li>
                    <li>تقديم وصف واضح وشامل للفعالية</li>
                    <li>توفير بيانات صحيحة عن التاريخ والمكان</li>
                    <li>الالتزام بالقيم والأخلاقيات الجامعية</li>
                </ul>
            </div>
            <div class="col-md-6">
                <h6 class="fw-700 mb-2" style="color:var(--primary);">
                    <i class="fas fa-clock me-1 text-warning"></i>مواعيد التقديم
                </h6>
                <ul style="color:var(--text-muted);line-height:2;padding-right:1.2rem;">
                    <li>يُقدَّم الطلب قبل 7 أيام من موعد الفعالية</li>
                    <li>تُراجع الطلبات خلال 48 ساعة</li>
                    <li>يُبلَّغ مقدم الطلب بالقرار عبر البريد الإلكتروني</li>
                    <li>يمكن الاستئناف خلال 3 أيام من رفض الطلب</li>
                </ul>
            </div>
        </div>
    </div>

</div>

<?php require_once 'includes/footer.php'; ?>
