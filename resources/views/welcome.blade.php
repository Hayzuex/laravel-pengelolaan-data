<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sandya Bahy — Portfolio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
    <style>
        /* ===== RESET & BASE ===== */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; font-size: 16px; }
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            color: #fff;
            overflow-x: hidden;
            background: #0a0e27;
        }

        /* ===== ANIMATED GRADIENT BACKGROUND ===== */
        .bg-gradient {
            position: fixed; inset: 0; z-index: -2;
            background: linear-gradient(135deg, #0a0e27 0%, #1a2360 25%, #2a4494 45%, #4a7cc9 65%, #8bb5e0 80%, #c8ddf0 95%);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
        }
        @keyframes gradientShift {
            0%   { background-position: 0% 50%; }
            50%  { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Floating orbs */
        .orb {
            position: fixed; border-radius: 50%; filter: blur(80px); opacity: 0.3; z-index: -1;
            animation: orbFloat 20s ease-in-out infinite;
        }
        .orb-1 { width: 500px; height: 500px; background: #4a7cc9; top: -100px; right: -100px; }
        .orb-2 { width: 400px; height: 400px; background: #6b9fd4; bottom: -80px; left: -80px; animation-delay: -7s; }
        .orb-3 { width: 300px; height: 300px; background: #a8ccee; top: 50%; left: 50%; animation-delay: -14s; }
        @keyframes orbFloat {
            0%, 100% { transform: translate(0, 0) scale(1); }
            25%  { transform: translate(30px, -50px) scale(1.05); }
            50%  { transform: translate(-20px, 20px) scale(0.95); }
            75%  { transform: translate(40px, 30px) scale(1.02); }
        }

        /* ===== NAVBAR ===== */
        .navbar {
            position: fixed; top: 24px; left: 50%; transform: translateX(-50%);
            z-index: 100; display: flex; align-items: center; gap: 0;
            padding: 0 8px;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 50px;
            animation: navSlideDown 1s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            opacity: 0; transform: translateX(-50%) translateY(-30px);
        }
        @keyframes navSlideDown {
            to { opacity: 1; transform: translateX(-50%) translateY(0); }
        }
        .nav-brand {
            font-weight: 700; font-size: 0.95rem; padding: 14px 20px;
            white-space: nowrap; letter-spacing: -0.02em;
        }
        .nav-brand em { font-family: 'Playfair Display', serif; font-style: italic; font-weight: 700; }
        .nav-links { display: flex; gap: 2px; }
        .nav-links a {
            color: rgba(255, 255, 255, 0.7); text-decoration: none;
            font-size: 0.78rem; font-weight: 500; letter-spacing: 0.06em; text-transform: uppercase;
            padding: 14px 18px; border-radius: 50px;
            transition: all 0.3s ease;
        }
        .nav-links a:hover { color: #fff; background: rgba(255, 255, 255, 0.1); }

        /* ===== SECTIONS ===== */
        section { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 120px 40px 80px; position: relative; }

        /* ===== HERO SECTION ===== */
        .hero-container {
            max-width: 1100px; width: 100%; position: relative;
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(30px); -webkit-backdrop-filter: blur(30px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 32px; padding: 80px 72px; overflow: hidden;
        }
        .hero-container::before {
            content: ''; position: absolute; inset: 0; border-radius: 32px;
            background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, transparent 50%);
            pointer-events: none;
        }
        .hero-badge {
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 50px; padding: 8px 20px; font-size: 0.72rem;
            font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase;
            margin-bottom: 32px;
        }
        .hero-badge::before {
            content: ''; width: 6px; height: 6px; border-radius: 50%;
            background: #7dd3fc; animation: pulse 2s ease-in-out infinite;
        }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.3; } }

        .hero-title {
            font-size: clamp(3rem, 7vw, 6rem); font-weight: 800;
            line-height: 0.95; letter-spacing: -0.04em; margin-bottom: 24px;
        }
        .hero-title em {
            font-family: 'Playfair Display', serif; font-style: italic; font-weight: 700;
            background: linear-gradient(135deg, #7dd3fc, #c8ddf0);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .hero-subtitle {
            font-size: 1.1rem; font-weight: 300; color: rgba(255, 255, 255, 0.6);
            max-width: 480px; line-height: 1.7; margin-bottom: 48px;
        }
        .hero-footer {
            display: flex; align-items: flex-end; justify-content: space-between;
            margin-top: 60px; padding-top: 32px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }
        .hero-contact { display: flex; align-items: center; gap: 16px; }
        .hero-contact-icon {
            width: 48px; height: 48px; border-radius: 50%;
            border: 1.5px solid rgba(255, 255, 255, 0.3);
            display: flex; align-items: center; justify-content: center;
            transition: all 0.3s ease; cursor: pointer;
        }
        .hero-contact-icon:hover { background: rgba(255, 255, 255, 0.1); border-color: rgba(255, 255, 255, 0.5); }
        .hero-contact-icon svg { width: 16px; height: 16px; fill: none; stroke: #fff; stroke-width: 2; }
        .hero-contact-text { font-size: 0.82rem; color: rgba(255, 255, 255, 0.5); line-height: 1.6; }
        .hero-copyright { font-size: 0.78rem; color: rgba(255, 255, 255, 0.3); }

        /* Scroll reveal animation classes */
        .reveal {
            opacity: 0; transform: translateY(40px);
            transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .reveal.visible { opacity: 1; transform: translateY(0); }
        .reveal-delay-1 { transition-delay: 0.1s; }
        .reveal-delay-2 { transition-delay: 0.2s; }
        .reveal-delay-3 { transition-delay: 0.3s; }
        .reveal-delay-4 { transition-delay: 0.4s; }

        /* ===== PORTFOLIO SECTION ===== */
        #portfolio { flex-direction: column; gap: 48px; }
        .section-label {
            font-size: 0.72rem; font-weight: 600; letter-spacing: 0.15em;
            text-transform: uppercase; color: rgba(255,255,255,0.4); margin-bottom: 12px;
        }
        .section-heading {
            font-size: clamp(2rem, 4vw, 3.2rem); font-weight: 700;
            letter-spacing: -0.03em; text-align: center; margin-bottom: 16px;
        }
        .section-heading em { font-family: 'Playfair Display', serif; font-style: italic; }

        .portfolio-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 24px; max-width: 1100px; width: 100%;
        }
        .portfolio-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 24px; padding: 32px; position: relative; overflow: hidden;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1); cursor: pointer;
        }
        .portfolio-card:hover {
            transform: translateY(-6px);
            border-color: rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.08);
        }
        .portfolio-card::after {
            content: ''; position: absolute; top: 0; left: 0; right: 0; height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        }
        .card-number {
            font-size: 3.5rem; font-weight: 800; color: rgba(255,255,255,0.05);
            position: absolute; top: 16px; right: 24px; line-height: 1;
        }
        .card-icon {
            width: 48px; height: 48px; border-radius: 16px; margin-bottom: 20px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
        }
        .card-icon-1 { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }
        .card-icon-2 { background: linear-gradient(135deg, #8b5cf6, #6d28d9); }
        .card-icon-3 { background: linear-gradient(135deg, #06b6d4, #0891b2); }
        .card-title { font-size: 1.2rem; font-weight: 600; margin-bottom: 10px; letter-spacing: -0.01em; }
        .card-desc { font-size: 0.88rem; color: rgba(255,255,255,0.5); line-height: 1.6; }
        .card-tags { display: flex; gap: 8px; margin-top: 20px; flex-wrap: wrap; }
        .card-tag {
            font-size: 0.7rem; font-weight: 500; padding: 5px 12px;
            background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1);
            border-radius: 20px; color: rgba(255,255,255,0.5);
        }

        /* ===== ABOUT SECTION ===== */
        #about { flex-direction: column; gap: 48px; }
        .about-container {
            max-width: 900px; width: 100%;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(30px); -webkit-backdrop-filter: blur(30px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 32px; padding: 64px; position: relative; overflow: hidden;
        }
        .about-container::before {
            content: ''; position: absolute; top: -50%; right: -30%; width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(74, 124, 201, 0.15), transparent 70%);
            pointer-events: none;
        }
        .about-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 48px; align-items: start; }
        .about-text { font-size: 1rem; color: rgba(255,255,255,0.6); line-height: 1.8; }
        .about-text strong { color: #fff; font-weight: 600; }
        .stat-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
        .stat-item { text-align: center; }
        .stat-number {
            font-size: 2.5rem; font-weight: 800; letter-spacing: -0.03em;
            background: linear-gradient(135deg, #7dd3fc, #fff);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .stat-label { font-size: 0.78rem; color: rgba(255,255,255,0.4); margin-top: 4px; text-transform: uppercase; letter-spacing: 0.08em; }

        /* ===== CONTACT SECTION ===== */
        #contact { flex-direction: column; gap: 32px; }
        .contact-container {
            max-width: 700px; width: 100%; text-align: center;
        }
        .contact-heading {
            font-size: clamp(2rem, 4vw, 3rem); font-weight: 700;
            letter-spacing: -0.03em; margin-bottom: 16px;
        }
        .contact-heading em { font-family: 'Playfair Display', serif; font-style: italic; }
        .contact-desc { font-size: 1rem; color: rgba(255,255,255,0.5); line-height: 1.7; margin-bottom: 40px; }
        .contact-btn {
            display: inline-flex; align-items: center; gap: 10px;
            background: #fff; color: #0a0e27; border: none;
            padding: 16px 36px; border-radius: 50px;
            font-family: inherit; font-size: 0.95rem; font-weight: 600;
            cursor: pointer; text-decoration: none;
            transition: all 0.3s ease;
        }
        .contact-btn:hover { transform: translateY(-2px); box-shadow: 0 12px 40px rgba(255,255,255,0.15); }
        .contact-btn svg { width: 18px; height: 18px; stroke: #0a0e27; fill: none; stroke-width: 2; }

        .contact-links { display: flex; gap: 16px; justify-content: center; margin-top: 32px; }
        .contact-link {
            width: 48px; height: 48px; border-radius: 50%;
            border: 1px solid rgba(255,255,255,0.15);
            display: flex; align-items: center; justify-content: center;
            color: rgba(255,255,255,0.5); text-decoration: none; font-size: 1.1rem;
            transition: all 0.3s ease;
        }
        .contact-link:hover { border-color: rgba(255,255,255,0.4); color: #fff; background: rgba(255,255,255,0.08); }

        /* ===== FOOTER ===== */
        footer {
            text-align: center; padding: 32px 40px;
            font-size: 0.78rem; color: rgba(255,255,255,0.25);
            border-top: 1px solid rgba(255,255,255,0.05);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            section { padding: 100px 20px 60px; }
            .hero-container { padding: 48px 32px; border-radius: 24px; }
            .hero-footer { flex-direction: column; align-items: flex-start; gap: 24px; }
            .nav-links a { padding: 12px 12px; font-size: 0.7rem; }
            .nav-brand { padding: 12px 16px; font-size: 0.85rem; }
            .about-grid { grid-template-columns: 1fr; }
            .about-container { padding: 40px 28px; }
            .portfolio-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <!-- Animated Background -->
    <div class="bg-gradient"></div>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-brand">Sandya <em>Bahy</em></div>
        <div class="nav-links">
            <a href="#home">Home</a>
            <a href="#portfolio">Portfolio</a>
            <a href="#about">About</a>
            <a href="#contact">Contact</a>
        </div>
    </nav>

    <!-- HERO -->
    <section id="home">
        <div class="hero-container">
            <div class="reveal">
                <div class="hero-badge">Future-Ready Developer</div>
            </div>
            <h1 class="hero-title reveal reveal-delay-1">
                Creative<br><em>Developer</em>
            </h1>
            <p class="hero-subtitle reveal reveal-delay-2">
                Mahasiswa Teknologi Rekayasa Komputer yang berfokus pada pengembangan web modern, IoT, dan solusi digital yang elegan.
            </p>
            <div class="hero-footer reveal reveal-delay-3">
                <div class="hero-contact">
                    <div class="hero-contact-icon">
                        <svg viewBox="0 0 24 24"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
                    </div>
                    <div class="hero-contact-text">
                        Sulthanah Sandya Bahy<br>
                        J0404251136 — TRK / B1
                    </div>
                </div>
                <div class="hero-copyright">&copy; Sandya Bahy 2026</div>
            </div>
        </div>
    </section>

    <!-- PORTFOLIO -->
    <section id="portfolio">
        <div style="text-align: center;">
            <div class="section-label reveal">Selected Works</div>
            <h2 class="section-heading reveal reveal-delay-1">Projects & <em>Experiments</em></h2>
        </div>
        <div class="portfolio-grid">
            <div class="portfolio-card reveal">
                <div class="card-number">01</div>
                <div class="card-icon card-icon-1">🌐</div>
                <h3 class="card-title">Web Pengelolaan Data</h3>
                <p class="card-desc">Aplikasi Laravel untuk mengelola data mahasiswa dengan DataTables interaktif dan editor WYSIWYG Quill.</p>
                <div class="card-tags">
                    <span class="card-tag">Laravel 13</span>
                    <span class="card-tag">DataTables</span>
                    <span class="card-tag">Quill</span>
                </div>
            </div>
            <div class="portfolio-card reveal reveal-delay-1">
                <div class="card-number">02</div>
                <div class="card-icon card-icon-2">📡</div>
                <h3 class="card-title">Deteksi Gempa IoT</h3>
                <p class="card-desc">Sistem deteksi gempa real-time menggunakan sensor MPU6050 dengan koreksi drift adaptif berbasis ESP32.</p>
                <div class="card-tags">
                    <span class="card-tag">ESP32</span>
                    <span class="card-tag">MPU6050</span>
                    <span class="card-tag">IoT</span>
                </div>
            </div>
            <div class="portfolio-card reveal reveal-delay-2">
                <div class="card-number">03</div>
                <div class="card-icon card-icon-3">🔗</div>
                <h3 class="card-title">Jaringan & Infrastruktur</h3>
                <p class="card-desc">Konfigurasi topologi jaringan enterprise menggunakan GNS3 dan MikroTik untuk simulasi infrastruktur kampus.</p>
                <div class="card-tags">
                    <span class="card-tag">GNS3</span>
                    <span class="card-tag">MikroTik</span>
                    <span class="card-tag">Networking</span>
                </div>
            </div>
        </div>
    </section>

    <!-- ABOUT -->
    <section id="about">
        <div style="text-align: center;">
            <div class="section-label reveal">About Me</div>
            <h2 class="section-heading reveal reveal-delay-1">Who <em>Am I</em></h2>
        </div>
        <div class="about-container reveal reveal-delay-2">
            <div class="about-grid">
                <div>
                    <p class="about-text">
                        Saya <strong>Sulthanah Sandya Bahy</strong>, mahasiswa Program Studi Teknologi Rekayasa Komputer di IPB University.
                        <br><br>
                        Memiliki ketertarikan di bidang <strong>web development</strong>, <strong>Internet of Things</strong>, dan <strong>jaringan komputer</strong>. Saya percaya bahwa teknologi yang baik harus fungsional sekaligus estetis.
                        <br><br>
                        Saat ini aktif mengembangkan berbagai project praktikum dan personal yang berfokus pada solusi digital yang bermanfaat.
                    </p>
                </div>
                <div class="stat-grid">
                    <div class="stat-item">
                        <div class="stat-number">5+</div>
                        <div class="stat-label">Projects</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">3+</div>
                        <div class="stat-label">Technologies</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">B1</div>
                        <div class="stat-label">Class</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">TRK</div>
                        <div class="stat-label">Program</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CONTACT -->
    <section id="contact">
        <div class="contact-container">
            <div class="section-label reveal">Get in Touch</div>
            <h2 class="contact-heading reveal reveal-delay-1">Let's <em>Connect</em></h2>
            <p class="contact-desc reveal reveal-delay-2">Tertarik untuk berkolaborasi atau sekadar berdiskusi? Jangan ragu untuk menghubungi saya.</p>
            <div class="reveal reveal-delay-3">
                <a href="mailto:Sandya.bahy@gmail.com" class="contact-btn">
                    <svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                    Kirim Email
                </a>
            </div>
            <div class="contact-links reveal reveal-delay-4">
                <a href="https://github.com/Hayzuex" target="_blank" class="contact-link" title="GitHub">⌘</a>
                <a href="mailto:Sandya.bahy@gmail.com" class="contact-link" title="Email">✉</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 Sulthanah Sandya Bahy — J0404251136 — Teknologi Rekayasa Komputer, IPB University</p>
    </footer>

    <!-- Scroll Reveal Script -->
    <script>
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

        document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

        // Navbar background on scroll
        const navbar = document.querySelector('.navbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 60) {
                navbar.style.background = 'rgba(10, 14, 39, 0.7)';
                navbar.style.borderColor = 'rgba(255, 255, 255, 0.08)';
            } else {
                navbar.style.background = 'rgba(255, 255, 255, 0.08)';
                navbar.style.borderColor = 'rgba(255, 255, 255, 0.12)';
            }
        });

        // Smooth parallax on mouse move (hero only)
        const hero = document.querySelector('.hero-container');
        document.getElementById('home').addEventListener('mousemove', (e) => {
            const rect = hero.getBoundingClientRect();
            const x = (e.clientX - rect.left - rect.width / 2) / rect.width;
            const y = (e.clientY - rect.top - rect.height / 2) / rect.height;
            hero.style.transform = `perspective(1000px) rotateY(${x * 2}deg) rotateX(${-y * 2}deg)`;
        });
        document.getElementById('home').addEventListener('mouseleave', () => {
            hero.style.transform = 'perspective(1000px) rotateY(0deg) rotateX(0deg)';
            hero.style.transition = 'transform 0.5s ease';
        });
        document.getElementById('home').addEventListener('mouseenter', () => {
            hero.style.transition = 'transform 0.1s ease';
        });
    </script>
</body>
</html>
