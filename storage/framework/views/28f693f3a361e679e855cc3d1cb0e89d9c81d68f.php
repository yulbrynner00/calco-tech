<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CALCO - Solutions Digitales Innovantes</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&family=Orbitron:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background:rgba(10, 10, 10, 0.72);
            color: #ffffff;
            overflow-x: hidden;
        }

        /* Navbar améliorée - Style de la première page */
        .navbar {
            background: rgba(10, 15, 10, 0.95);
            backdrop-filter: blur(20px);
            padding: 1rem 0;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            transition: all 0.3s ease;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .navbar.scrolled {
            background: rgba(10, 15, 10, 0.98);
            padding: 0.5rem 0;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 800;
            background: linear-gradient(135deg, #00ff41 0%, #00cc33 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .navbar-brand:hover {
            transform: scale(1.05);
        }

        .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.9);
            font-weight: 500;
            margin: 0 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .navbar-nav .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #00ff41 0%, #00cc33 100%);
            transition: left 0.3s ease;
            z-index: -1;
        }

        .navbar-nav .nav-link:hover::before,
        .navbar-nav .nav-link.active::before {
            left: 0;
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            color: white;
            transform: translateY(-2px);
        }

        .navbar-toggler {
            border: none;
            padding: 0.25rem 0.5rem;
            color: white;
        }

        .navbar-toggler:focus {
            box-shadow: none;
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 0.9%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='m4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        /* Mobile Menu */
        .navbar-collapse {
            background: rgba(10, 15, 10, 0.98);
            backdrop-filter: blur(20px);
            border-radius: 15px;
            margin-top: 1rem;
            padding: 1rem;
        }

        @media (max-width: 991px) {
            .navbar-nav .nav-link {
                margin: 0.25rem 0;
                text-align: center;
            }
        }

        /* Hero Section révolutionnaire */
        .hero-section {
            min-height: 100vh;
            background: linear-gradient(135deg,rgb(2, 17, 2) 0%,rgba(0, 51, 0, 0.82) 50%,rgba(0, 13, 0, 0.67) 100%);
            position: relative;
            display: flex;
            align-items: center;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 80%, rgba(0, 255, 65, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(0, 204, 51, 0.1) 0%, transparent 50%),
                linear-gradient(45deg, transparent 49%, rgba(0, 255, 65, 0.03) 50%, transparent 51%);
            animation: heroBackground 10s ease-in-out infinite;
        }

        @keyframes  heroBackground {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-family: 'Orbitron', monospace;
            font-size: 5rem;
            font-weight: 900;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #00ff41 0%, #ffffff 50%, #00cc33 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 0 50px rgba(0, 255, 65, 0.3);
            animation: titleGlow 3s ease-in-out infinite alternate;
            line-height: 1.1;
        }

        @keyframes  titleGlow {
            0% { 
                filter: brightness(1);
                transform: scale(1);
            }
            100% { 
                filter: brightness(1.2);
                transform: scale(1.02);
            }
        }

        .hero-subtitle {
            font-size: 1.8rem;
            font-weight: 300;
            margin-bottom: 2rem;
            color: #00ff41;
            opacity: 0.9;
            animation: fadeInUp 1s ease-out 0.2s both;
            text-shadow: 0 0 20px rgba(0, 255, 65, 0.3);
        }

        .hero-description {
            font-size: 1.2rem;
            margin-bottom: 3rem;
            opacity: 0.8;
            animation: fadeInUp 1s ease-out 0.4s both;
            line-height: 1.8;
            position: relative;
        }

        .hero-description::before {
            content: '"';
            font-size: 4rem;
            color: #00ff41;
            position: absolute;
            left: -30px;
            top: -20px;
            opacity: 0.3;
        }

        /* 3D Hero Image */
        .hero-3d-container {
            perspective: 1000px;
            transform-style: preserve-3d;
        }

        .hero-3d-element {
            width: 400px;
            height: 400px;
            position: relative;
            transform-style: preserve-3d;
            animation: rotate3D 20s linear infinite;
            margin: 0 auto;
        }

        .hero-3d-face {
            position: absolute;
            width: 400px;
            height: 400px;
            background: linear-gradient(135deg, rgba(0, 255, 65, 0.1) 0%, rgba(0, 204, 51, 0.1) 100%);
            border: 2px solid rgba(0, 255, 65, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 8rem;
            color: rgba(0, 255, 65, 0.2);
            backdrop-filter: blur(10px);
        }

        .hero-3d-face:nth-child(1) { transform: rotateY(0deg) translateZ(200px); }
        .hero-3d-face:nth-child(2) { transform: rotateY(90deg) translateZ(200px); }
        .hero-3d-face:nth-child(3) { transform: rotateY(180deg) translateZ(200px); }
        .hero-3d-face:nth-child(4) { transform: rotateY(270deg) translateZ(200px); }

        @keyframes  rotate3D {
            0% { transform: rotateX(0deg) rotateY(0deg); }
            100% { transform: rotateX(360deg) rotateY(360deg); }
        }

        /* Services Section ultra-moderne */
        .services-section {
            padding: 150px 0;
            background:rgba(13, 22, 8, 0.93);
            position: relative;
            overflow: hidden;
        }

        .services-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                linear-gradient(45deg, transparent 49%, rgba(0, 255, 65, 0.02) 50%, transparent 51%),
                radial-gradient(circle at 30% 70%, rgba(0, 255, 65, 0.05) 0%, transparent 70%);
        }

        .section-title {
            font-family: 'Orbitron', monospace;
            font-size: 3.5rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 4rem;
            background: linear-gradient(135deg, #00ff41 0%, #ffffff 50%, #00cc33 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: relative;
            text-shadow: 0 0 30px rgba(0, 255, 65, 0.3);
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -20px;
            left: 50%;
            width: 100px;
            height: 3px;
            background: linear-gradient(135deg, #00ff41 0%, #00cc33 100%);
            transform: translateX(-50%);
            border-radius: 2px;
            box-shadow: 0 0 20px rgba(0, 255, 65, 0.5);
        }

        .service-card {
            background: rgba(0, 20, 0, 0.3);
            border: 1px solid rgba(0, 255, 65, 0.2);
            border-radius: 25px;
            padding: 3rem;
            margin-bottom: 2rem;
            transition: all 0.5s ease;
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(15px);
            transform: translateY(20px);
            opacity: 0;
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(0, 255, 65, 0.1), transparent);
            transform: rotate(45deg);
            transition: all 0.5s ease;
            opacity: 0;
        }

        .service-card:hover {
            transform: translateY(-20px) scale(1.02);
            border-color: #00ff41;
            box-shadow: 
                0 30px 60px rgba(0, 255, 65, 0.2),
                inset 0 0 30px rgba(0, 255, 65, 0.1);
        }

        .service-card:hover::before {
            opacity: 1;
            animation: shimmer 1.5s ease-in-out;
        }

        @keyframes  shimmer {
            0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
            100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
        }

        .service-icon {
            font-size: 4rem;
            margin-bottom: 2rem;
            background: linear-gradient(135deg, #00ff41 0%, #00cc33 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: relative;
            z-index: 2;
            display: inline-block;
            animation: iconFloat 3s ease-in-out infinite;
        }

        @keyframes  iconFloat {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        .service-title {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            position: relative;
            z-index: 2;
            color: #00ff41;
            text-shadow: 0 0 10px rgba(0, 255, 65, 0.3);
        }

        .service-description {
            opacity: 0.9;
            line-height: 1.8;
            position: relative;
            z-index: 2;
            font-size: 1.1rem;
        }

        /* CTA Button révolutionnaire */
        .cta-btn {
            background: linear-gradient(135deg, #00ff41 0%, #00cc33 100%);
            border: none;
            padding: 18px 45px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.2rem;
            color: #000;
            transition: all 0.4s ease;
            text-decoration: none;
            display: inline-block;
            position: relative;
            overflow: hidden;
            animation: fadeInUp 1s ease-out 0.6s both;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 10px 30px rgba(0, 255, 65, 0.3);
        }

        .cta-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transition: left 0.6s;
        }

        .cta-btn:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 20px 40px rgba(0, 255, 65, 0.4);
            color: #000;
            text-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
        }

        .cta-btn:hover::before {
            left: 100%;
        }

        /* Floating Elements améliorés */
        .floating-element {
            position: absolute;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(0, 255, 65, 0.1) 0%, rgba(0, 204, 51, 0.1) 100%);
            animation: float 8s ease-in-out infinite;
            border: 1px solid rgba(0, 255, 65, 0.2);
            backdrop-filter: blur(10px);
        }

        .floating-element:nth-child(1) {
            width: 100px;
            height: 100px;
            top: 15%;
            right: 8%;
            animation-delay: 0s;
        }

        .floating-element:nth-child(2) {
            width: 150px;
            height: 150px;
            top: 55%;
            right: 15%;
            animation-delay: 2s;
        }

        .floating-element:nth-child(3) {
            width: 80px;
            height: 80px;
            top: 75%;
            right: 3%;
            animation-delay: 4s;
        }

        /* Améliorations des animations */
        @keyframes  fadeInUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes  float {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
            }
            33% {
                transform: translateY(-30px) rotate(120deg);
            }
            66% {
                transform: translateY(-15px) rotate(240deg);
            }
        }

        /* Responsive amélioré */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 3rem;
            }
            .hero-subtitle {
                font-size: 1.3rem;
            }
            .section-title {
                font-size: 2.5rem;
            }
            .service-card {
                padding: 2rem;
            }
            .hero-3d-element {
                width: 250px;
                height: 250px;
            }
            .hero-3d-face {
                width: 250px;
                height: 250px;
                font-size: 5rem;
            }
        }

        /* Scroll Animation améliorée */
        .fade-in {
            opacity: 0;
            transform: translateY(80px);
            transition: all 0.8s ease;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .slide-in-left {
            opacity: 0;
            transform: translateX(-100px);
            transition: all 0.8s ease;
        }

        .slide-in-left.visible {
            opacity: 1;
            transform: translateX(0);
        }

        .slide-in-right {
            opacity: 0;
            transform: translateX(100px);
            transition: all 0.8s ease;
        }

        .slide-in-right.visible {
            opacity: 1;
            transform: translateX(0);
        }

        /* Effet de scan */
        .scan-line {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent, #00ff41, transparent);
            z-index: 9999;
            animation: scan 3s linear infinite;
        }

        @keyframes  scan {
            0% { transform: translateY(0); opacity: 1; }
            100% { transform: translateY(100vh); opacity: 0; }
        }

        /* Correction pour les boutons - NE PAS MODIFIER LE RESTE DU STYLE */
        .service-card a.btn {
            position: relative;
            z-index: 100;
        }

        .service-card::before {
            pointer-events: none;
        }
        .navbar-brand img {
            height: 100%;
            width: auto;
            max-height: 90px;
            border-radius: 50%;
            border: 2.5px solid #fff;
            box-shadow: 0 6px 24px 0 rgba(0,255,65,0.18), 0 1.5px 8px 0 rgba(0,0,0,0.18);
            background: #fff;
            padding: 4px;
            transition: box-shadow 0.3s, transform 0.3s;
        }
        @media (max-width: 768px) {
            .navbar-brand img {
                max-height: 54px;
            }
        }
    </style>
</head>
<body>
    <!-- Ligne de scan -->
    <div class="scan-line"></div>
    
    <!-- Particules -->
    <div class="particles-container" id="particles"></div>

    <!-- Navbar avec le style de la première page -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="/">
                <img src="<?php echo e(asset('images/logo-calco.png')); ?>" alt="CALCO Logo">
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/services">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/portfolio">Portfolio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/about">À propos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/contact">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="floating-element"></div>
        <div class="floating-element"></div>
        <div class="floating-element"></div>
        
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content">
                    <h1 class="hero-title">CALCO</h1>
                    <p class="hero-subtitle">L'innovation au coeur du numérique</p>
                    <p class="hero-description">
                        L'entreprise CALCO est une societe multiservices en informatique specialisee dans le developpement de jeux video, la creation de solutions web et mobiles, l'hebergement web, la securite reseau, la formation informatique, l'automatisation et les systèmes intelligents. Nous visons a offrir des services innovants et personnalises pour les entreprises locales et internationales tout en capitalisant sur les competences techniques avancees de notre equipe                    
                    </p>
                    <a href="#services" class="cta-btn">
                        <i class="fas fa-rocket me-2"></i>
                        Découvrir nos services
                    </a>
                </div>
                <div class="col-lg-6">
                    <div class="hero-3d-container">
                        <div class="hero-3d-element">
                            <div class="hero-3d-face">
                                <i class="fas fa-laptop-code"></i>
                            </div>
                            <div class="hero-3d-face">
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                            <div class="hero-3d-face">
                                <i class="fas fa-globe"></i>
                            </div>
                            <div class="hero-3d-face">
                                <i class="fas fa-cogs"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services-section">
        <div class="container">
            <h2 class="section-title fade-in">Nos Services Exceptionnels</h2>
            <div class="row">
                <div class="col-lg-6 col-md-6 mb-4">
                    <div class="service-card fade-in">
                        <div class="service-icon">
                            <i class="fas fa-globe"></i>
                        </div>
                        <h3 class="service-title">Développement Web</h3>
                        <p class="service-description">
                            Sites web modernes, responsives et optimisés. De la vitrine corporate aux plateformes e-commerce complexes, nous créons des expériences web exceptionnelles.
                        </p>
                        <a href="/services/web-development" class="btn btn-outline-light mt-3">En savoir plus</a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 mb-4">
                    <div class="service-card fade-in">
                        <div class="service-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h3 class="service-title">Applications Mobiles</h3>
                        <p class="service-description">
                            Applications iOS et Android natives ou hybrides. Interface intuitive, performance optimale et expérience utilisateur remarquable pour tous vos projets mobiles.
                        </p>
                        <a href="/services/mobile-app" class="btn btn-outline-light mt-3">En savoir plus</a>
                    </div>
                </div>
            </div>
            <div class="text-center mt-5">
                <a href="/contact" class="cta-btn">
                    <i class="fas fa-envelope me-2"></i>
                    Contactez-nous maintenant
                </a>
            </div>
        </div>
    </section>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scrolling (uniquement pour les ancres #)
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.fade-in').forEach(el => {
            observer.observe(el);
        });

        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Parallax effect for floating elements
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const rate = scrolled * -0.5;
            
            document.querySelectorAll('.floating-element').forEach((element, index) => {
                const speed = 0.2 + (index * 0.1);
                element.style.transform = `translateY(${scrolled * speed}px)`;
            });
        });

        // Add loading animation
        window.addEventListener('load', () => {
            document.body.style.opacity = '0';
            document.body.style.transition = 'opacity 0.5s ease';
            setTimeout(() => {
                document.body.style.opacity = '1';
            }, 100);
        });

        // Create particles
        function createParticles() {
            const particlesContainer = document.getElementById('particles');
            const particleCount = 30;
            
            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.classList.add('particle');
                
                // Random position
                particle.style.left = Math.random() * 100 + '%';
                particle.style.top = Math.random() * 100 + '%';
                
                // Random size
                const size = Math.random() * 3 + 1;
                particle.style.width = size + 'px';
                particle.style.height = size + 'px';
                
                // Random animation duration and delay
                const duration = Math.random() * 10 + 10;
                const delay = Math.random() * 15;
                particle.style.animationDuration = duration + 's';
                particle.style.animationDelay = delay + 's';
                
                particlesContainer.appendChild(particle);
            }
        }

        createParticles();
    </script>
</body>
</html><?php /**PATH C:\wamp64\www\calcov1\resources\views\home.blade.php ENDPATH**/ ?>