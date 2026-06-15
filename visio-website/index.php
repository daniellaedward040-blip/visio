<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="description" content="VISIO — Creative media and videography brand. Stories that inspire change through powerful visual storytelling.">
    <meta name="author" content="VISIO">
    <title>VISIO — Stories That Inspire Change</title>
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&family=Playfair+Display:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Swiper -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- 3D Canvas Background -->
<canvas id="bg-canvas"></canvas>

<!-- Floating Navbar - Glassmorphism -->
<nav class="floating-nav glass-nav">
    <div class="nav-container">
        <div class="logo">
            <span class="logo-text">VISIO</span>
            <div class="logo-glow"></div>
        </div>
        <div class="nav-links">
            <a href="#home" class="nav-link">Home</a>
            <a href="#about" class="nav-link">About</a>
            <a href="#awareness" class="nav-link">Awareness</a>
            <a href="#services" class="nav-link">Services</a>
            <a href="#portfolio" class="nav-link">Portfolio</a>
            <a href="#testimonials" class="nav-link">Stories</a>
            <a href="#contact" class="nav-link">Contact</a>
        </div>
        <div class="nav-toggle">
            <i class="fas fa-bars"></i>
        </div>
    </div>
    <div class="nav-glow-line"></div>
</nav>

<main>
    <!-- Hero Section with 3D Parallax -->
    <section id="home" class="hero">
        <div class="hero-bg-wrapper">
            <img src="assets/images/hero-bg.jpg" alt="VISIO Hero" class="hero-bg-image parallax-bg">
            <div class="hero-overlay-gradient"></div>
        </div>
        
        <!-- Floating Orbs for 3D Effect -->
        <div class="floating-orb orb-1"></div>
        <div class="floating-orb orb-2"></div>
        <div class="floating-orb orb-3"></div>
        
        <div class="hero-content" data-aos="fade-up" data-aos-duration="1200">
            <div class="hero-badge glass-badge">
                <span class="badge-pulse"></span>
                Creative Media & Videography
            </div>
            <h1 class="hero-title glow-text">VISIO — Stories That Inspire Change</h1>
            <p class="hero-subtitle">Powerful visual storytelling that sparks awareness, drives education, and creates positive social impact across the globe.</p>
            <div class="hero-buttons">
                <a href="#portfolio" class="btn btn-primary glass-btn">
                    <span>Explore</span>
                    <i class="fas fa-arrow-right"></i>
                    <div class="btn-glow"></div>
                </a>
                <a href="#portfolio" class="btn btn-outline glass-btn-outline">
                    <span>Watch Our Work</span>
                    <i class="fas fa-play"></i>
                </a>
            </div>
        </div>
        
        <div class="hero-scroll-indicator">
            <span>Scroll</span>
            <i class="fas fa-chevron-down"></i>
            <div class="scroll-line"></div>
        </div>
    </section>

    <!-- About Section - Glassmorphism Cards -->
    <section id="about" class="about">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <div class="section-tag glass-tag">
                    <i class="fas fa-star"></i>
                    Our Essence
                </div>
                <h2 class="gradient-text">Where Stories Become Movements</h2>
                <p class="section-subtitle">VISIO blends cinematic artistry with purpose-driven messaging to craft narratives that resonate deeply and inspire action.</p>
            </div>
            <div class="about-grid">
                <div class="about-text" data-aos="fade-right">
                    <p>Founded with a mission to elevate voices and shed light on under-told stories, VISIO is more than a production company — we are architects of empathy. Through high-end videography, documentary-style PSAs, and immersive campaigns, we transform complex social issues into compelling visual journeys.</p>
                    <p>Our approach combines journalistic integrity, creative direction, and emotional resonance. Every frame is intentional, every cut serves the story, and every project aims to leave a lasting imprint on hearts and minds.</p>
                    <div class="stats-grid">
                        <div class="stat-item glass-card-3d" data-glow>
                            <span class="stat-number" data-count="120">0</span>
                            <span class="stat-label">Impact Projects</span>
                            <div class="stat-glow"></div>
                        </div>
                        <div class="stat-item glass-card-3d" data-glow>
                            <span class="stat-number" data-count="45">0</span>
                            <span class="stat-label">Global Awards</span>
                            <div class="stat-glow"></div>
                        </div>
                        <div class="stat-item glass-card-3d" data-glow>
                            <span class="stat-number" data-count="30">0</span>
                            <span class="stat-label">Million+ Views</span>
                            <div class="stat-glow"></div>
                        </div>
                    </div>
                </div>
                <div class="about-visual" data-aos="fade-left">
                    <div class="glass-card-3d cinematic-card">
                        <div class="card-icon">
                            <i class="fas fa-camera-retro"></i>
                            <div class="icon-glow"></div>
                        </div>
                        <h3>Cinematic Ethos</h3>
                        <p>Every project is treated as a cinematic experience, blending luxury aesthetics with raw authenticity.</p>
                        <div class="card-shine"></div>
                    </div>
                    <div class="glass-card-3d purpose-card">
                        <div class="card-icon">
                            <i class="fas fa-heart"></i>
                            <div class="icon-glow"></div>
                        </div>
                        <h3>Purpose Driven</h3>
                        <p>We partner with NGOs, foundations, and change-makers to amplify messages that matter.</p>
                        <div class="card-shine"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Awareness Section - 3D Hover Cards -->
    <section id="awareness" class="awareness">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <div class="section-tag glass-tag">
                    <i class="fas fa-heart"></i>
                    Awareness Campaigns
                </div>
                <h2>Visual Voices for Change</h2>
                <p class="section-subtitle">Highlighting critical social issues through breathtaking imagery and narrative power.</p>
            </div>
            <div class="awareness-grid">
                <div class="awareness-card-3d" data-tilt data-aos="zoom-in">
                    <div class="card-3d-inner">
                        <div class="awareness-img"><i class="fas fa-hands-helping"></i></div>
                        <h3>Mental Health Matters</h3>
                        <p>Destigmatizing conversations through vulnerable storytelling and documentary pieces.</p>
                        <div class="card-3d-glow"></div>
                    </div>
                </div>
                <div class="awareness-card-3d" data-tilt data-aos="zoom-in" data-aos-delay="100">
                    <div class="card-3d-inner">
                        <div class="awareness-img"><i class="fas fa-globe-americas"></i></div>
                        <h3>Climate Chronicles</h3>
                        <p>Showcasing communities on the frontlines of climate change with visceral visuals.</p>
                        <div class="card-3d-glow"></div>
                    </div>
                </div>
                <div class="awareness-card-3d" data-tilt data-aos="zoom-in" data-aos-delay="200">
                    <div class="card-3d-inner">
                        <div class="awareness-img"><i class="fas fa-venus-mars"></i></div>
                        <h3>Equity & Inclusion</h3>
                        <p>Celebrating diversity and challenging systemic barriers through powerful PSAs.</p>
                        <div class="card-3d-glow"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section - 3D Flip Cards -->
    <section id="services" class="services">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <div class="section-tag glass-tag">
                    <i class="fas fa-cog"></i>
                    What We Do
                </div>
                <h2 class="gradient-text">Creative Services</h2>
                <p class="section-subtitle">End-to-end production from concept to screen, tailored for maximum impact.</p>
            </div>
            <div class="services-grid">
                <div class="service-card-3d" data-aos="flip-left">
                    <div class="card-3d-front">
                        <i class="fas fa-video"></i>
                        <h3>Videography</h3>
                        <p>Cinematic storytelling with industry-leading cameras</p>
                    </div>
                    <div class="card-3d-back">
                        <i class="fas fa-camera"></i>
                        <p>4K/8K Production | Cinema Cameras | Professional Lighting</p>
                    </div>
                    <div class="card-3d-glow"></div>
                </div>
                <div class="service-card-3d" data-aos="flip-left" data-aos-delay="50">
                    <div class="card-3d-front">
                        <i class="fas fa-bullhorn"></i>
                        <h3>PSA Production</h3>
                        <p>Emotionally resonant public service announcements</p>
                    </div>
                    <div class="card-3d-back">
                        <i class="fas fa-heart"></i>
                        <p>Impact-Driven | Wide Distribution | Social Change</p>
                    </div>
                    <div class="card-3d-glow"></div>
                </div>
                <div class="service-card-3d" data-aos="flip-left" data-aos-delay="100">
                    <div class="card-3d-front">
                        <i class="fas fa-pen-fancy"></i>
                        <h3>Content Creation</h3>
                        <p>Strategic, scroll-stopping content for digital platforms</p>
                    </div>
                    <div class="card-3d-back">
                        <i class="fas fa-chart-line"></i>
                        <p>Social Media | Viral Strategy | Brand Storytelling</p>
                    </div>
                    <div class="card-3d-glow"></div>
                </div>
                <div class="service-card-3d" data-aos="flip-left" data-aos-delay="150">
                    <div class="card-3d-front">
                        <i class="fas fa-cut"></i>
                        <h3>Video Editing</h3>
                        <p>Precision editing with color grading and sound design</p>
                    </div>
                    <div class="card-3d-back">
                        <i class="fas fa-sliders-h"></i>
                        <p>Color Grading | VFX | Sound Design | DAW Mastering</p>
                    </div>
                    <div class="card-3d-glow"></div>
                </div>
                <div class="service-card-3d" data-aos="flip-left" data-aos-delay="200">
                    <div class="card-3d-front">
                        <i class="fas fa-lightbulb"></i>
                        <h3>Creative Direction</h3>
                        <p>Visionary leadership from pre-production to final delivery</p>
                    </div>
                    <div class="card-3d-back">
                        <i class="fas fa-eye"></i>
                        <p>Concept Development | Scriptwriting | Art Direction</p>
                    </div>
                    <div class="card-3d-glow"></div>
                </div>
                <div class="service-card-3d" data-aos="flip-left" data-aos-delay="250">
                    <div class="card-3d-front">
                        <i class="fas fa-chart-line"></i>
                        <h3>Social Awareness Campaigns</h3>
                        <p>Integrated strategies to amplify social impact narratives</p>
                    </div>
                    <div class="card-3d-back">
                        <i class="fas fa-globe"></i>
                        <p>Global Reach | Multi-Platform | Impact Measurement</p>
                    </div>
                    <div class="card-3d-glow"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Portfolio Showcase - 3D Gallery -->
    <section id="portfolio" class="portfolio">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <div class="section-tag glass-tag">
                    <i class="fas fa-play"></i>
                    Our Work
                </div>
                <h2>Cinematic Showcase</h2>
                <p class="section-subtitle">Hover to preview, click to watch — immersive stories that move.</p>
            </div>
            <div class="portfolio-gallery-3d">
                <div class="portfolio-item-3d" data-video="assets/videos/showreel.mp4" data-aos="fade-up">
                    <div class="portfolio-3d-inner">
                        <div class="portfolio-thumb-3d">
                            <i class="fas fa-play-circle"></i>
                            <img src="assets/images/port1.jpg" alt="Project 1">
                            <div class="thumb-glow"></div>
                        </div>
                        <div class="portfolio-info-3d">
                            <h4>Voices of Resilience</h4>
                            <p>Documentary / PSA</p>
                        </div>
                    </div>
                </div>
                <div class="portfolio-item-3d" data-video="assets/videos/showreel.mp4" data-aos="fade-up" data-aos-delay="100">
                    <div class="portfolio-3d-inner">
                        <div class="portfolio-thumb-3d">
                            <i class="fas fa-play-circle"></i>
                            <img src="assets/images/port2.jpg" alt="Project 2">
                            <div class="thumb-glow"></div>
                        </div>
                        <div class="portfolio-info-3d">
                            <h4>Echoes of Change</h4>
                            <p>Awareness Campaign</p>
                        </div>
                    </div>
                </div>
                <div class="portfolio-item-3d" data-video="assets/videos/showreel.mp4" data-aos="fade-up" data-aos-delay="200">
                    <div class="portfolio-3d-inner">
                        <div class="portfolio-thumb-3d">
                            <i class="fas fa-play-circle"></i>
                            <img src="assets/images/port3.jpg" alt="Project 3">
                            <div class="thumb-glow"></div>
                        </div>
                        <div class="portfolio-info-3d">
                            <h4>Unveiled</h4>
                            <p>Short Film</p>
                        </div>
                    </div>
                </div>
                <div class="portfolio-item-3d" data-video="assets/videos/showreel.mp4" data-aos="fade-up" data-aos-delay="300">
                    <div class="portfolio-3d-inner">
                        <div class="portfolio-thumb-3d">
                            <i class="fas fa-play-circle"></i>
                            <img src="assets/images/port4.jpg" alt="Project 4">
                            <div class="thumb-glow"></div>
                        </div>
                        <div class="portfolio-info-3d">
                            <h4>New Horizons</h4>
                            <p>Commercial / Brand Story</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Lightbox -->
    <div id="lightbox" class="lightbox glass-lightbox">
        <span class="close-lightbox">&times;</span>
        <video class="lightbox-video" controls>
            <source src="" type="video/mp4">
        </video>
    </div>

    <!-- Testimonials - 3D Slider -->
    <section id="testimonials" class="testimonials">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <div class="section-tag glass-tag">
                    <i class="fas fa-quote-left"></i>
                    Voices of Trust
                </div>
                <h2>What Partners Say</h2>
                <p class="section-subtitle">Real stories from organizations we've amplified.</p>
            </div>
            <div class="swiper testimonials-swiper-3d" data-aos="fade-up">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="testimonial-card-3d glass-card-3d">
                            <i class="fas fa-quote-left"></i>
                            <p>VISIO brought our mission to life with unparalleled artistry. The PSA reached millions and shifted public perception.</p>
                            <div class="testimonial-author">
                                <h4>— Elena Marquez</h4>
                                <span>Global Health Org</span>
                            </div>
                            <div class="card-glow"></div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="testimonial-card-3d glass-card-3d">
                            <i class="fas fa-quote-left"></i>
                            <p>Their storytelling is both elegant and urgent. A true creative partner in social impact.</p>
                            <div class="testimonial-author">
                                <h4>— David Chen</h4>
                                <span>The Climate Fund</span>
                            </div>
                            <div class="card-glow"></div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="testimonial-card-3d glass-card-3d">
                            <i class="fas fa-quote-left"></i>
                            <p>Working with VISIO felt like co-creating a movement. Every frame intentional, every emotion raw.</p>
                            <div class="testimonial-author">
                                <h4>— Sarah Williams</h4>
                                <span>WomenRise</span>
                            </div>
                            <div class="card-glow"></div>
                        </div>
                    </div>
                </div>
                <div class="swiper-pagination"></div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </div>
    </section>

    <!-- Contact Section - Glass Form -->
    <section id="contact" class="contact">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <div class="section-tag glass-tag">
                    <i class="fas fa-envelope"></i>
                    Start a Conversation
                </div>
                <h2 class="gradient-text">Let's Create Impact</h2>
                <p class="section-subtitle">Reach out for collaborations, inquiries, or just to say hello.</p>
            </div>
            <div class="contact-grid">
                <div class="contact-form-wrapper" data-aos="fade-right">
                    <form action="contact.php" method="POST" class="floating-form glass-form" id="contactForm">
                        <div class="input-group glass-input">
                            <i class="fas fa-user"></i>
                            <input type="text" name="name" placeholder="Full Name" required>
                            <div class="input-glow"></div>
                        </div>
                        <div class="input-group glass-input">
                            <i class="fas fa-envelope"></i>
                            <input type="email" name="email" placeholder="Email Address" required>
                            <div class="input-glow"></div>
                        </div>
                        <div class="input-group glass-input">
                            <i class="fas fa-pencil-alt"></i>
                            <textarea name="message" rows="5" placeholder="Tell us about your project..."></textarea>
                            <div class="input-glow"></div>
                        </div>
                        <button type="submit" class="btn btn-primary glass-btn-full">
                            <span>Send Message</span>
                            <i class="fas fa-paper-plane"></i>
                            <div class="btn-glow"></div>
                        </button>
                        <p class="form-status" id="formStatus"></p>
                    </form>
                </div>
                <div class="contact-info" data-aos="fade-left">
                    <div class="info-card-3d glass-card-3d">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <h4>Email Us</h4>
                            <p>hello@visio.studio</p>
                        </div>
                        <div class="card-glow"></div>
                    </div>
                    <div class="info-card-3d glass-card-3d">
                        <i class="fab fa-instagram"></i>
                        <div>
                            <h4>Follow Us</h4>
                            <p>@visio.creative</p>
                        </div>
                        <div class="card-glow"></div>
                    </div>
                    <div class="info-card-3d glass-card-3d">
                        <i class="fab fa-linkedin-in"></i>
                        <div>
                            <h4>Connect</h4>
                            <p>VISIO Media</p>
                        </div>
                        <div class="card-glow"></div>
                    </div>
                    <div class="newsletter-3d glass-card-3d">
                        <h4>Subscribe to Newsletter</h4>
                        <form action="subscribe.php" method="POST" class="inline-newsletter" id="newsletterForm">
                            <input type="email" name="news_email" placeholder="Your email" required>
                            <button type="submit"><i class="fas fa-arrow-right"></i></button>
                        </form>
                        <div class="card-glow"></div>
                    </div>
                    <div class="social-icons-3d">
                        <a href="#" class="social-icon-3d glass-card-3d"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-icon-3d glass-card-3d"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-icon-3d glass-card-3d"><i class="fab fa-vimeo-v"></i></a>
                        <a href="#" class="social-icon-3d glass-card-3d"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<footer class="footer glass-footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-logo">
                <span>VISIO</span>
                <div class="logo-line"></div>
                <p>Stories That Inspire Change</p>
            </div>
            <div class="footer-links">
                <a href="#home">Home</a>
                <a href="#about">About</a>
                <a href="#services">Services</a>
                <a href="#contact">Contact</a>
            </div>
            <div class="footer-copy">
                &copy; 2025 VISIO — Creative Media & Videography. All rights reserved.
            </div>
        </div>
    </div>
</footer>

<!-- Scripts -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/vanilla-tilt@1.8.0/dist/vanilla-tilt.min.js"></script>
<script src="assets/js/main.js"></script>
<script>
    AOS.init({ duration: 800, once: true, offset: 100 });
    
    // Initialize 3D Tilt
    VanillaTilt.init(document.querySelectorAll("[data-tilt]"), {
        max: 15,
        speed: 400,
        glare: true,
        "max-glare": 0.5,
    });
</script>
</body>
</html>