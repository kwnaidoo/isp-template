// Initialize AOS
AOS.init({
    duration: 1000,
    easing: 'ease-in-out',
    once: true,
    offset: 100
});

// Initialize Swiper
const heroSwiper = new Swiper('.heroSwiper', {
    loop: true,
    speed: 800,
    autoplay: {
        delay: 5000,
        disableOnInteraction: false,
        pauseOnMouseEnter: true,
    },
    slidesPerView: 1,
    spaceBetween: 0,
    observer: true,
    observeParents: true,
    pagination: {
        el: '.swiper-pagination',
        clickable: true,
    },
    navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
    },
    on: {
        init: function() {
            // Fix height on init
            this.el.style.height = '100vh';
        },
        slideChange: function() {
            // Ensure consistent height on slide change
            this.el.style.height = '100vh';
        }
    }
});

// Mobile Menu Toggle
const mobileMenuBtn = document.getElementById('mobileMenuBtn');
const mobileMenu = document.getElementById('mobileMenu');
const menuOpen = document.getElementById('menuOpen');
const menuClose = document.getElementById('menuClose');

mobileMenuBtn.addEventListener('click', () => {
    mobileMenu.classList.toggle('hidden');
    menuOpen.classList.toggle('hidden');
    menuClose.classList.toggle('hidden');
});

// Close mobile menu when clicking on a link
document.querySelectorAll('#mobileMenu a').forEach(link => {
    link.addEventListener('click', () => {
        mobileMenu.classList.add('hidden');
        menuOpen.classList.remove('hidden');
        menuClose.classList.add('hidden');
    });
});

// Provider Tabs
const providerTabs = document.querySelectorAll('.provider-tab');
const providerContents = document.querySelectorAll('.provider-content');

providerTabs.forEach(tab => {
    tab.addEventListener('click', () => {
        const provider = tab.dataset.provider;

        // Remove active class from all tabs
        providerTabs.forEach(t => {
            t.classList.remove('active', 'border-primary', 'shadow-lg');
            t.classList.add('border-gray-200', 'shadow-md');
        });

        // Add active class to clicked tab
        tab.classList.add('active', 'border-primary', 'shadow-lg');
        tab.classList.remove('border-gray-200', 'shadow-md');

        // Hide all content
        providerContents.forEach(content => {
            content.classList.add('hidden');
            content.classList.remove('active');
        });

        // Show selected content
        const activeContent = document.querySelector(`.provider-content[data-provider="${provider}"]`);
        if (activeContent) {
            activeContent.classList.remove('hidden');
            activeContent.classList.add('active');
        }
    });
});

// Hero provider blocks — activate the correct tab then scroll to #internet
document.querySelectorAll('a[data-goto-provider]').forEach(function(link) {
    link.addEventListener('click', function(e) {
        e.preventDefault();
        var provider = this.dataset.gotoProvider;

        // Activate the matching provider tab
        var targetTab = document.querySelector('.provider-tab[data-provider="' + provider + '"]');
        if (targetTab) targetTab.click();

        // Scroll to #internet
        var internetSection = document.querySelector('#internet');
        if (internetSection) {
            var navbarHeight = 72;
            var targetPosition = internetSection.getBoundingClientRect().top + window.pageYOffset - navbarHeight;
            window.scrollTo({ top: targetPosition, behavior: 'smooth' });
        }
    });
});

// Smooth Scroll for navigation links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const href = this.getAttribute('href');
        if (!href || !href.startsWith('#')) return;
        e.preventDefault();
        const target = document.querySelector(href);

        if (target) {
            const navbarHeight = 72; // Approximate navbar height
            const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - navbarHeight;

            window.scrollTo({
                top: targetPosition,
                behavior: 'smooth'
            });
        }
    });
});

// Scroll to Top Button
const scrollTopBtn = document.createElement('button');
scrollTopBtn.innerHTML = `
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
    </svg>
`;
scrollTopBtn.className = 'fixed bottom-6 right-6 z-40 w-12 h-12 bg-gradient-to-br from-primary to-primary-dark text-white rounded-full shadow-lg opacity-0 invisible transition-all duration-300 hover:scale-110 flex items-center justify-center';
scrollTopBtn.id = 'scrollTopBtn';
document.body.appendChild(scrollTopBtn);

window.addEventListener('scroll', () => {
    if (window.pageYOffset > 300) {
        scrollTopBtn.classList.remove('opacity-0', 'invisible');
        scrollTopBtn.classList.add('opacity-100', 'visible');
    } else {
        scrollTopBtn.classList.add('opacity-0', 'invisible');
        scrollTopBtn.classList.remove('opacity-100', 'visible');
    }
});

scrollTopBtn.addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
});

// Form submission
const forms = document.querySelectorAll('form');
forms.forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.textContent;

        submitBtn.textContent = 'Sending...';
        submitBtn.disabled = true;

        // Simulate form submission
        setTimeout(() => {
            submitBtn.textContent = 'Sent!';
            submitBtn.classList.remove('bg-primary', 'hover:bg-primary-dark');
            submitBtn.classList.add('bg-green-500');

            this.reset();

            setTimeout(() => {
                submitBtn.textContent = originalText;
                submitBtn.classList.add('bg-primary', 'hover:bg-primary-dark');
                submitBtn.classList.remove('bg-green-500');
                submitBtn.disabled = false;
            }, 3000);
        }, 1500);
    });
});

// Add active state to navigation on scroll
window.addEventListener('scroll', () => {
    const sections = document.querySelectorAll('section[id]');
    const scrollY = window.pageYOffset;

    sections.forEach(current => {
        const sectionHeight = current.offsetHeight;
        const sectionTop = current.offsetTop - 100;
        const sectionId = current.getAttribute('id');

        if (scrollY > sectionTop && scrollY <= sectionTop + sectionHeight) {
            document.querySelectorAll('nav a').forEach(link => {
                link.classList.remove('text-primary-light');
                if (link.getAttribute('href') === `#${sectionId}`) {
                    link.classList.add('text-primary-light');
                }
            });
        }
    });
});

// Parallax effect for hero background images - disabled to prevent conflicts with Swiper
// Uncomment if you want parallax effect, but it may cause height issues
/*
let ticking = false;

window.addEventListener('scroll', () => {
    if (!ticking) {
        window.requestAnimationFrame(() => {
            const scrolled = window.pageYOffset;
            const activeSlide = document.querySelector('.swiper-slide-active .absolute.inset-0 img');

            if (activeSlide && scrolled < window.innerHeight) {
                activeSlide.style.transform = `translateY(${scrolled * 0.3}px)`;
            }

            ticking = false;
        });

        ticking = true;
    }
});
*/

// Intersection Observer for fade-in animations
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('opacity-100', 'translate-y-0');
            entry.target.classList.remove('opacity-0', 'translate-y-10');
        }
    });
}, observerOptions);

// Observe elements for animation
document.querySelectorAll('[data-aos]').forEach(el => {
    observer.observe(el);
});

// Wire "Get Started" buttons with product name and provider query params
document.querySelectorAll('.provider-content').forEach(function(providerDiv) {
    var provider = providerDiv.dataset.provider;
    providerDiv.querySelectorAll('.bg-white.rounded-2xl').forEach(function(card) {
        var speedEl = card.querySelector('h3');
        var priceEl = card.querySelector('.text-5xl');
        var btn     = card.querySelector('a[href="#contact"]');
        if (speedEl && priceEl && btn) {
            var productName = speedEl.textContent.trim() + ' - R' + priceEl.textContent.trim() + '/month';
            btn.href = 'contact.php?productName=' + encodeURIComponent(productName) + '&provider=' + encodeURIComponent(provider);
        }
    });
});

console.log('Tailwind ISP Website initialized successfully!');
