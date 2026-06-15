// Mobile menu toggle
const navToggle = document.querySelector('.nav-toggle');
const navLinks = document.querySelector('.nav-links');

if (navToggle) {
    navToggle.addEventListener('click', () => {
        navLinks.classList.toggle('active');
        if (navLinks.classList.contains('active')) {
            navLinks.style.display = 'flex';
            navLinks.style.flexDirection = 'column';
            navLinks.style.position = 'absolute';
            navLinks.style.top = '80px';
            navLinks.style.left = '0';
            navLinks.style.width = '100%';
            navLinks.style.background = 'rgba(10,10,10,0.95)';
            navLinks.style.backdropFilter = 'blur(10px)';
            navLinks.style.padding = '20px';
            navLinks.style.borderRadius = '20px';
        } else {
            navLinks.style.display = '';
        }
    });
}

// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            if (navLinks.classList.contains('active')) {
                navLinks.classList.remove('active');
                navLinks.style.display = '';
            }
        }
    });
});

// Stats counter animation with GSAP
const observerOptions = {
    threshold: 0.5,
    rootMargin: '0px'
};

const statsObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const statNumbers = entry.target.querySelectorAll('.stat-number');
            statNumbers.forEach(stat => {
                const target = parseInt(stat.getAttribute('data-count'));
                let count = 0;
                const duration = 2000;
                const increment = target / (duration / 16);
                
                function updateCounter() {
                    count += increment;
                    if (count < target) {
                        stat.textContent = Math.floor(count);
                        requestAnimationFrame(updateCounter);
                    } else {
                        stat.textContent = target;
                    }
                }
                updateCounter();
            });
            statsObserver.unobserve(entry.target);
        }
    });
}, observerOptions);

const aboutSection = document.querySelector('#about');
if (aboutSection) statsObserver.observe(aboutSection);

// Portfolio lightbox functionality
const lightbox = document.getElementById('lightbox');
const lightboxVideo = document.querySelector('.lightbox-video');
const closeLightbox = document.querySelector('.close-lightbox');

document.querySelectorAll('.portfolio-item').forEach(item => {
    item.addEventListener('click', () => {
        const videoUrl = item.getAttribute('data-video');
        if (lightboxVideo) {
            const source = lightboxVideo.querySelector('source');
            source.src = videoUrl;
            lightboxVideo.load();
            lightbox.classList.add('active');
            lightboxVideo.play();
        }
    });
});

if (closeLightbox) {
    closeLightbox.addEventListener('click', () => {
        lightbox.classList.remove('active');
        if (lightboxVideo) lightboxVideo.pause();
    });
}

lightbox?.addEventListener('click', (e) => {
    if (e.target === lightbox) {
        lightbox.classList.remove('active');
        if (lightboxVideo) lightboxVideo.pause();
    }
});

// Initialize Swiper for testimonials
const swiper = new Swiper('.testimonials-swiper', {
    loop: true,
    autoplay: {
        delay: 5000,
        disableOnInteraction: false,
    },
    pagination: {
        el: '.swiper-pagination',
        clickable: true,
    },
    navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
    },
    breakpoints: {
        640: { slidesPerView: 1 },
        768: { slidesPerView: 2 },
        1024: { slidesPerView: 2 },
    }
});

// Navbar scroll effect with GSAP
let lastScroll = 0;
const navbar = document.querySelector('.floating-nav');

window.addEventListener('scroll', () => {
    const currentScroll = window.pageYOffset;
    
    if (currentScroll > 100) {
        gsap.to(navbar, {
            background: 'rgba(10, 10, 10, 0.98)',
            boxShadow: '0 10px 30px rgba(0,0,0,0.3)',
            duration: 0.3
        });
    } else {
        gsap.to(navbar, {
            background: 'rgba(10, 10, 10, 0.95)',
            boxShadow: '0 10px 30px rgba(0,0,0,0.2)',
            duration: 0.3
        });
    }
    
    lastScroll = currentScroll;
});

// Form submission handling with AJAX
const contactForm = document.getElementById('contactForm');
if (contactForm) {
    contactForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(contactForm);
        const statusDiv = document.getElementById('formStatus');
        
        try {
            const response = await fetch('contact.php', {
                method: 'POST',
                body: formData
            });
            statusDiv.innerHTML = '<span style="color: #228B22;">✓ Message sent successfully!</span>';
            contactForm.reset();
            setTimeout(() => {
                statusDiv.innerHTML = '';
            }, 3000);
        } catch (error) {
            statusDiv.innerHTML = '<span style="color: #DC143C;">✗ Error sending message. Please try again.</span>';
        }
    });
}

// Newsletter form submission
const newsletterForm = document.getElementById('newsletterForm');
if (newsletterForm) {
    newsletterForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(newsletterForm);
        
        try {
            const response = await fetch('subscribe.php', {
                method: 'POST',
                body: formData
            });
            alert('✓ Successfully subscribed to our newsletter!');
            newsletterForm.reset();
        } catch (error) {
            alert('✗ Error subscribing. Please try again.');
        }
    });
}

// GSAP Scroll Animations
gsap.registerPlugin(ScrollTrigger);

// Animate service cards on scroll
gsap.utils.toArray('.service-card').forEach((card, i) => {
    gsap.from(card, {
        scrollTrigger: {
            trigger: card,
            start: 'top 80%',
            toggleActions: 'play none none reverse'
        },
        opacity: 0,
        y: 50,
        duration: 0.8,
        delay: i * 0.1
    });
});

// Animate awareness cards
gsap.utils.toArray('.awareness-card').forEach((card, i) => {
    gsap.from(card, {
        scrollTrigger: {
            trigger: card,
            start: 'top 80%',
            toggleActions: 'play none none reverse'
        },
        opacity: 0,
        scale: 0.8,
        duration: 0.6,
        delay: i * 0.1
    });
});

// Parallax effect on hero
window.addEventListener('scroll', () => {
    const scrolled = window.pageYOffset;
    const heroImage = document.querySelector('.hero-bg-image');
    if (heroImage && scrolled < window.innerHeight) {
        heroImage.style.transform = `translateY(${scrolled * 0.5}px)`;
    }
});

// Console branding
console.log('%c VISIO — Stories That Inspire Change ', 'background: linear-gradient(135deg, #8B0000, #006400, #00008B); color: white; font-size: 16px; padding: 10px; border-radius: 5px;');
console.log('%c Premium Creative Media & Videography Brand', 'color: #DC143C; font-size: 12px;');