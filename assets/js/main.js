// ===== DARK MODE =====
const htmlRoot = document.getElementById('html-root');
const darkBtn = document.getElementById('darkModeToggle');
const darkIcon = document.getElementById('darkModeIcon');

function applyTheme(theme) {
    if (!htmlRoot) return;
    htmlRoot.setAttribute('data-theme', theme);
    if (darkIcon) {
        darkIcon.className = theme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
    }
}

// Load saved preference
const savedTheme = localStorage.getItem('theme') || 'light';
applyTheme(savedTheme);

if (darkBtn) {
    darkBtn.addEventListener('click', () => {
        const current = htmlRoot ? htmlRoot.getAttribute('data-theme') : 'light';
        const next = current === 'dark' ? 'light' : 'dark';
        applyTheme(next);
        localStorage.setItem('theme', next);
    });
}

// ===== NAVBAR SCROLL EFFECT =====
window.addEventListener('scroll', () => {
    const navbar = document.getElementById('mainNavbar');
    if (navbar) {
        if (window.scrollY > 50) {
            navbar.style.boxShadow = '0 4px 30px rgba(0,0,0,0.3)';
        } else {
            navbar.style.boxShadow = '0 2px 20px rgba(0,0,0,0.2)';
        }
    }
    // Scroll to top button
    const scrollBtn = document.getElementById('scrollTopBtn');
    if (scrollBtn) {
        if (window.scrollY > 300) {
            scrollBtn.classList.add('show');
        } else {
            scrollBtn.classList.remove('show');
        }
    }
});

// ===== SCROLL TO TOP =====
const scrollTopBtn = document.getElementById('scrollTopBtn');
if (scrollTopBtn) {
    scrollTopBtn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

// ===== HERO SLIDER =====
(function initSlider() {
    const track = document.getElementById('sliderTrack');
    if (!track) return;

    const slides = track.querySelectorAll('.slider-slide');
    const dots = document.querySelectorAll('.slider-dot');
    let current = 0;
    let timer;

    function goTo(idx) {
        if (slides.length === 0) return;
        current = (idx + slides.length) % slides.length;
        track.style.transform = 'translateX(' + (current * 100) + '%)';
        dots.forEach(function(d, i) {
            if (i === current) {
                d.classList.add('active');
            } else {
                d.classList.remove('active');
            }
        });
    }

    var prevBtn = document.getElementById('sliderPrev');
    var nextBtn = document.getElementById('sliderNext');
    
    if (prevBtn) {
        prevBtn.addEventListener('click', function() { 
            goTo(current + 1); 
            resetTimer(); 
        });
    }
    if (nextBtn) {
        nextBtn.addEventListener('click', function() { 
            goTo(current - 1); 
            resetTimer(); 
        });
    }
    
    dots.forEach(function(d, i) {
        d.addEventListener('click', function() { 
            goTo(i); 
            resetTimer(); 
        });
    });

    function resetTimer() {
        if (timer) clearInterval(timer);
        if (slides.length > 1) {
            timer = setInterval(function() { 
                goTo(current + 1); 
            }, 4500);
        }
    }
    
    resetTimer();
    if (slides.length > 0) {
        goTo(0);
    }
})();

// ===== CATEGORY FILTER (events page) =====
(function initFilter() {
    const catBtns = document.querySelectorAll('.cat-filter-btn');
    const cards = document.querySelectorAll('.event-card-wrap');
    const searchInput = document.getElementById('searchInput');
    const dateInput = document.getElementById('dateFilter');

    if (!catBtns.length) return;

    let activeCat = 'all';

    function filterCards() {
        const searchVal = searchInput ? searchInput.value.toLowerCase() : '';
        const dateVal = dateInput ? dateInput.value : '';

        cards.forEach(function(wrap) {
            const cat = wrap.getAttribute('data-cat') || '';
            const title = wrap.getAttribute('data-title') || '';
            const date = wrap.getAttribute('data-date') || '';

            const matchCat = activeCat === 'all' || cat === activeCat;
            const matchSearch = !searchVal || title.includes(searchVal);
            const matchDate = !dateVal || date === dateVal;

            wrap.style.display = (matchCat && matchSearch && matchDate) ? '' : 'none';
        });
    }

    catBtns.forEach(function(btn) {
        btn.addEventListener('click', function() {
            catBtns.forEach(function(b) { 
                b.classList.remove('active'); 
            });
            btn.classList.add('active');
            activeCat = btn.getAttribute('data-cat');
            filterCards();
        });
    });

    if (searchInput) searchInput.addEventListener('input', filterCards);
    if (dateInput) dateInput.addEventListener('change', filterCards);
})();

// ===== CONTACT FORM VALIDATION =====
(function initContactForm() {
    const form = document.getElementById('contactForm');
    if (!form) return;

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const alertSuccess = document.getElementById('alertSuccess');
        const alertError = document.getElementById('alertError');
        
        if (alertSuccess) alertSuccess.classList.add('d-none');
        if (alertError) alertError.classList.add('d-none');

        const name = form.querySelector('#name') ? form.querySelector('#name').value.trim() : '';
        const email = form.querySelector('#email') ? form.querySelector('#email').value.trim() : '';
        const message = form.querySelector('#message') ? form.querySelector('#message').value.trim() : '';
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!name || !email || !message) {
            if (alertError) {
                alertError.textContent = 'يرجى ملء جميع الحقول المطلوبة.';
                alertError.classList.remove('d-none');
            }
            return;
        }
        if (!emailPattern.test(email)) {
            if (alertError) {
                alertError.textContent = 'يرجى إدخال بريد إلكتروني صحيح.';
                alertError.classList.remove('d-none');
            }
            return;
        }
        // Simulate success
        if (alertSuccess) alertSuccess.classList.remove('d-none');
        form.reset();
    });
})();

// ===== ADD TO CALENDAR =====
window.addToCalendar = function(title, date, location) {
    const start = date.replace(/-/g, '');
    const url = 'https://calendar.google.com/calendar/render?action=TEMPLATE&text=' + encodeURIComponent(title) + '&dates=' + start + '/' + start + '&location=' + encodeURIComponent(location);
    window.open(url, '_blank');
};

// ===== SHARE EVENT =====
window.shareEvent = function(title, url) {
    if (navigator.share) {
        navigator.share({ title: title, url: url });
    } else {
        navigator.clipboard.writeText(window.location.href).then(function() {
            alert('تم نسخ رابط الفعالية!');
        });
    }
};

// ===== FADE IN ANIMATION =====
(function initFadeIn() {
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    const elements = document.querySelectorAll('.fade-in-up');
    for (var i = 0; i < elements.length; i++) {
        var el = elements[i];
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    }
})();

console.log('main.js loaded successfully');