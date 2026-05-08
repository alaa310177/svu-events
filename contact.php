<?php
$pageTitle = 'اتصل بنا';
require_once 'includes/header.php';

$successMsg = '';
$errorMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!$name || !$email || !$message) {
        $errorMsg = 'يرجى ملء جميع الحقول المطلوبة.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMsg = 'يرجى إدخال بريد إلكتروني صحيح.';
    } else {
        // In production: send email via mail() or SMTP
        $successMsg = 'شكراً لتواصلك معنا! سنرد عليك قريباً.';
    }
}
?>

<div class="py-5" style="background:var(--gradient);">
    <div class="container text-center text-white py-2">
        <h1 class="fw-900 mb-2" style="font-size:2.2rem;font-weight:900;">
            <i class="fas fa-envelope me-2"></i>اتصل بنا
        </h1>
        <p class="opacity-75 mb-0">نحن هنا للإجابة على استفساراتك</p>
    </div>
</div>

<div class="container py-5">
    <div class="row g-5">

        <!-- Contact Form -->
        <div class="col-lg-7 fade-in-up">
            <div class="contact-card">
                <h4 class="fw-700 mb-4" style="color:var(--text-main);">
                    <i class="fas fa-paper-plane me-2 text-warning"></i>أرسل رسالة
                </h4>

                <!-- Alerts -->
                <?php if($successMsg): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?php echo $successMsg; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>

                <?php if($errorMsg): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i><?php echo $errorMsg; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>

                <div id="alertSuccess" class="alert alert-success d-none" role="alert">
                    <i class="fas fa-check-circle me-2"></i>تم إرسال رسالتك بنجاح! سنرد عليك قريباً.
                </div>
                <div id="alertError" class="alert alert-danger d-none" role="alert"></div>

                <form id="contactForm" method="POST" action="contact.php" novalidate>
                    <div class="mb-4">
                        <label for="name" class="form-label">
                            <i class="fas fa-user me-1 text-warning"></i>الاسم الكامل <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="name" name="name" 
                               placeholder="أدخل اسمك الكامل"
                               value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                    </div>
                    <div class="mb-4">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope me-1 text-warning"></i>البريد الإلكتروني <span class="text-danger">*</span>
                        </label>
                        <input type="email" class="form-control" id="email" name="email" 
                               placeholder="example@email.com"
                               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    </div>
                    <div class="mb-4">
                        <label for="subject" class="form-label">
                            <i class="fas fa-tag me-1 text-warning"></i>الموضوع
                        </label>
                        <select class="form-select" id="subject" name="subject">
                            <option value="">اختر الموضوع</option>
                            <option value="inquiry">استفسار عام</option>
                            <option value="event">إضافة فعالية</option>
                            <option value="bug">إبلاغ عن مشكلة</option>
                            <option value="suggestion">اقتراح</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label for="message" class="form-label">
                            <i class="fas fa-comment me-1 text-warning"></i>الرسالة <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control" id="message" name="message" rows="5" 
                                  placeholder="اكتب رسالتك هنا..."><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary-custom w-100 py-3">
                        <i class="fas fa-paper-plane me-2"></i>إرسال الرسالة
                    </button>
                </form>
            </div>
        </div>

        <!-- Contact Info -->
        <div class="col-lg-5 fade-in-up delay-2">
            <h4 class="fw-700 mb-4" style="color:var(--text-main);">
                <i class="fas fa-address-book me-2 text-warning"></i>معلومات التواصل
            </h4>

            <div class="contact-info-item">
                <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                <div>
                    <div class="fw-600" style="color:var(--text-main);font-size:.9rem;">البريد الإلكتروني</div>
                    <a href="mailto:info@svuevents.edu.sy" class="text-decoration-none" style="color:var(--text-muted);font-size:.88rem;">
                        info@svuevents.edu.sy
                    </a>
                </div>
            </div>

            <div class="contact-info-item">
                <div class="contact-icon"><i class="fas fa-phone"></i></div>
                <div>
                    <div class="fw-600" style="color:var(--text-main);font-size:.9rem;">رقم الهاتف</div>
                    <span style="color:var(--text-muted);font-size:.88rem;">+963-11-1234567</span>
                </div>
            </div>

            <div class="contact-info-item">
                <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                <div>
                    <div class="fw-600" style="color:var(--text-main);font-size:.9rem;">العنوان</div>
                    <span style="color:var(--text-muted);font-size:.88rem;">دمشق، سوريا - الجامعة الافتراضية السورية</span>
                </div>
            </div>

            <div class="contact-info-item">
                <div class="contact-icon"><i class="fas fa-clock"></i></div>
                <div>
                    <div class="fw-600" style="color:var(--text-main);font-size:.9rem;">ساعات العمل</div>
                    <span style="color:var(--text-muted);font-size:.88rem;">الأحد - الخميس: 9 صباحاً - 5 مساءً</span>
                </div>
            </div>

            <!-- Social Media -->
            <h5 class="fw-700 mt-4 mb-3" style="color:var(--text-main);">
                <i class="fas fa-share-alt me-2 text-warning"></i>تابعنا على
            </h5>
            <div class="d-flex gap-2 flex-wrap">
                <a href="#" class="btn btn-sm px-3 py-2 rounded-2" style="background:#1877f2;color:white;">
                    <i class="fab fa-facebook-f me-1"></i>فيسبوك
                </a>
                <a href="#" class="btn btn-sm px-3 py-2 rounded-2" style="background:#1da1f2;color:white;">
                    <i class="fab fa-twitter me-1"></i>تويتر
                </a>
                <a href="#" class="btn btn-sm px-3 py-2 rounded-2" style="background:linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);color:white;">
                    <i class="fab fa-instagram me-1"></i>إنستغرام
                </a>
                <a href="#" class="btn btn-sm px-3 py-2 rounded-2" style="background:#ff0000;color:white;">
                    <i class="fab fa-youtube me-1"></i>يوتيوب
                </a>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
