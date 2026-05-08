<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl" id="html-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' | ' : ''; ?>دليل فعاليات الجامعة الافتراضية</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&family=Tajawal:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <link href="assets/css/styles.css" rel="stylesheet">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNavbar">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
            <div class="logo-icon">
                <i class="fas fa-university"></i>
            </div>
            <div>
                <div class="brand-title">SVU Events</div>
                <div class="brand-sub">دليل الفعاليات</div>
            </div>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?php echo $currentPage=='index.php'?'active':''; ?>" href="index.php">
                        <i class="fas fa-home me-1"></i>الرئيسية
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $currentPage=='events.php'?'active':''; ?>" href="events.php">
                        <i class="fas fa-calendar-alt me-1"></i>الفعاليات
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $currentPage=='about.php'?'active':''; ?>" href="about.php">
                        <i class="fas fa-info-circle me-1"></i>عن الدليل
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $currentPage=='contact.php'?'active':''; ?>" href="contact.php">
                        <i class="fas fa-envelope me-1"></i>اتصل بنا
                    </a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-outline-light rounded-pill" id="darkModeToggle" title="الوضع الليلي">
                    <i class="fas fa-moon" id="darkModeIcon"></i>
                </button>
                <a href="admin/login.php" class="btn btn-warning btn-sm rounded-pill fw-bold px-3">
                    <i class="fas fa-lock me-1"></i>لوحة التحكم
                </a>
            </div>
        </div>
    </div>
</nav>

<div style="padding-top: 76px;"></div>
