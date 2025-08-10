<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CALCO - Développement d'Applications Mobiles Professionnelles</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
    <style>
        :root {
            --primary-green: #00a329;
            --dark-green: #007a1f;
            --light-green: #00cc33;
            --dark-bg: #0a0a0a;
            --card-bg: #1a1a1a;
            --text-muted: rgba(255, 255, 255, 0.7);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: var(--dark-bg);
            color: rgba(255, 255, 255, 0.9);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
            line-height: 1.7;
            font-size: 1.05rem;
        }

        /* Navigation professionnelle */
        .navbar {
            background: rgba(10, 10, 10, 0.98) !important;
            border-bottom: 1px solid rgba(0, 163, 41, 0.3);
            transition: all 0.3s ease;
            padding: 15px 0;
        }

        .navbar.scrolled {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.8rem;
            color: var(--primary-green);
            letter-spacing: 1px;
        }

        .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            margin: 0 12px;
            position: relative;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            color: var(--primary-green) !important;
        }

        /* Hero Section professionnelle */
        .hero-section {
            min-height: 70vh;
            display: flex;
            align-items: center;
            position: relative;
            background: linear-gradient(135deg, rgba(10, 10, 10, 0.9), rgba(26, 26, 26, 0.9)), 
                        url('https://images.unsplash.com/photo-1555774698-0b77e0d5fac6?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80') no-repeat center center/cover;
        }

        .hero-title {
            font-size: 3.2rem;
            font-weight: 700;
            color: white;
            margin-bottom: 1.5rem;
            line-height: 1.2;
        }

        .hero-subtitle {
            font-size: 1.3rem;
            color: var(--primary-green);
            font-weight: 400;
            margin-bottom: 2rem;
            max-width: 700px;
        }

        /* Cards professionnelles */
        .professional-card {
            background: var(--card-bg);
            border-radius: 8px;
            padding: 2rem;
            transition: all 0.3s ease;
            height: 100%;
            border-left: 4px solid var(--primary-green);
        }

        .professional-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        /* Listes stylées professionnelles */
        .professional-list {
            list-style: none;
            padding: 0;
        }

        .professional-list li {
            padding: 1rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            color: rgba(255, 255, 255, 0.9);
        }

        .professional-list li i {
            color: var(--primary-green);
            margin-right: 12px;
            font-size: 0.9rem;
        }

        /* Process steps professionnels */
        .process-step {
            background: var(--card-bg);
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            position: relative;
            transition: all 0.3s ease;
            border-left: 3px solid var(--primary-green);
        }

        .process-step:hover {
            background: rgba(0, 163, 41, 0.05);
        }

        .process-step p {
            color: rgba(255, 255, 255, 0.8);
        }

        .process-number {
            display: inline-block;
            width: 30px;
            height: 30px;
            background: var(--primary-green);
            color: white;
            border-radius: 50%;
            text-align: center;
            line-height: 30px;
            font-weight: bold;
            margin-right: 15px;
        }

        /* Portfolio cards professionnelles */
        .portfolio-item {
            background: var(--card-bg);
            border-radius: 8px;
            overflow: hidden;
            transition: all 0.3s ease;
            margin-bottom: 30px;
        }

        .portfolio-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .portfolio-img {
            height: 200px;
            background: #2a2a2a;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: var(--primary-green);
        }

        /* Testimonials professionnels */
        .testimonial-item {
            background: var(--card-bg);
            border-radius: 8px;
            padding: 2rem;
            position: relative;
            margin-bottom: 30px;
        }

        .testimonial-item p {
            color: rgba(255, 255, 255, 0.9);
        }

        .testimonial-item:before {
            content: '"';
            position: absolute;
            top: 20px;
            left: 20px;
            font-size: 4rem;
            color: var(--primary-green);
            opacity: 0.2;
            line-height: 1;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            margin-top: 20px;
        }

        .author-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--primary-green);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: white;
            font-weight: bold;
        }

        /* CTA Button professionnel */
        .professional-cta {
            background: var(--primary-green);
            border: none;
            padding: 1rem 2.5rem;
            border-radius: 4px;
            font-weight: 600;
            font-size: 1.1rem;
            color: white;
            transition: all 0.3s ease;
        }

        .professional-cta:hover {
            background: var(--dark-green);
            color: white;
            transform: translateY(-2px);
        }

        /* Section titles professionnels */
        .section-title {
            position: relative;
            display: inline-block;
            margin-bottom: 3rem;
            font-weight: 600;
            color: white;
        }

        .section-title:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--primary-green);
        }

        /* Text styles */
        .text-muted {
            color: rgba(255, 255, 255, 0.7) !important;
        }
        
        .text-light {
            color: rgba(255, 255, 255, 0.9) !important;
        }

        /* Effets subtils */
        .fade-in {
            opacity: 0;
            transition: opacity 0.6s ease;
        }

        .fade-in.visible {
            opacity: 1;
        }

        .slide-up {
            transform: translateY(30px);
            opacity: 0;
            transition: all 0.6s ease;
        }

        .slide-up.visible {
            transform: translateY(0);
            opacity: 1;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.3rem;
            }
            
            .hero-subtitle {
                font-size: 1.1rem;
            }
            
            .professional-card {
                padding: 1.5rem;
            }
            
            body {
                font-size: 1rem;
                line-height: 1.6;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="/">CALCO</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="/services">Services</a>
                    </li>
                    <!-- <li class="nav-item">
                        <a class="nav-link active" href="/services">Applications Mobiles</a>
                    </li> -->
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
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="hero-title slide-up">
                        Solutions mobiles sur mesure pour votre entreprise
                    </h1>
                    <h2 class="hero-subtitle slide-up" style="transition-delay: 0.2s">
                        Développement d'applications natives et hybrides haut de gamme
                    </h2>
                    <p class="lead text-light slide-up" style="transition-delay: 0.4s">
                        Nous créons des applications mobiles performantes, intuitives et sécurisées pour iOS, Android et solutions cross-platform.
                    </p>
                    <a href="/contact" class="professional-cta mt-3 slide-up" style="transition-delay: 0.6s">
                        <i class="fas fa-mobile-alt me-2"></i> Discuter de mon projet
                    </a>
                </div>
            </div>
        </div>
    </section>

    <div class="container py-5">
        <!-- Types de développement mobile -->
        <section class="mb-5 py-5">
            <div class="row mb-5">
                <div class="col-lg-12">
                    <h3 class="section-title">Nos expertises mobiles</h3>
                    <p class="text-muted">Des solutions adaptées à chaque besoin métier</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="professional-card fade-in">
                        <h4 class="mb-4 text-light"><i class="fab fa-apple me-2"></i> Développement iOS natif</h4>
                        <ul class="professional-list">
                            <li>Applications Swift et SwiftUI</li>
                            <li>Optimisation pour iPhone et iPad</li>
                            <li>Intégration Apple Pay</li>
                            <li>Publication sur l'App Store</li>
                            <li>Compatibilité avec les dernières versions</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="professional-card fade-in" style="transition-delay: 0.2s">
                        <h4 class="mb-4 text-light"><i class="fab fa-android me-2"></i> Développement Android natif</h4>
                        <ul class="professional-list">
                            <li>Applications Kotlin et Java</li>
                            <li>Adaptation à tous les écrans</li>
                            <li>Intégration Google Pay</li>
                            <li>Publication sur Google Play</li>
                            <li>Optimisation pour les appareils récents</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="professional-card fade-in" style="transition-delay: 0.4s">
                        <h4 class="mb-4 text-light"><i class="fas fa-mobile-alt me-2"></i> Applications hybrides</h4>
                        <ul class="professional-list">
                            <li>Développement cross-platform</li>
                            <li>Framework Flutter (Dart)</li>
                            <li>Framework React Native</li>
                            <li>Code unique pour iOS et Android</li>
                            <li>Performances quasi-natives</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="professional-card fade-in" style="transition-delay: 0.6s">
                        <h4 class="mb-4 text-light"><i class="fas fa-cog me-2"></i> Services complémentaires</h4>
                        <ul class="professional-list">
                            <li>UI/UX design mobile spécifique</li>
                            <li>Conception d'API dédiées</li>
                            <li>Applications métiers sur mesure</li>
                            <li>Maintenance et mises à jour</li>
                            <li>Analyse des performances</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Avantages -->
        <section class="mb-5 py-5">
            <div class="row mb-5">
                <div class="col-lg-12">
                    <h3 class="section-title">Pourquoi choisir nos services mobiles ?</h3>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="professional-card text-center h-100 fade-in">
                        <div class="mb-4">
                            <i class="fas fa-bolt fa-3x text-success"></i>
                        </div>
                        <h5 class="text-light">Performance</h5>
                        <p class="text-muted">Applications optimisées pour une expérience fluide</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="professional-card text-center h-100 fade-in" style="transition-delay: 0.2s">
                        <div class="mb-4">
                            <i class="fas fa-shield-alt fa-3x text-success"></i>
                        </div>
                        <h5 class="text-light">Sécurité</h5>
                        <p class="text-muted">Protection des données et conformité RGPD</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="professional-card text-center h-100 fade-in" style="transition-delay: 0.4s">
                        <div class="mb-4">
                            <i class="fas fa-layer-group fa-3x text-success"></i>
                        </div>
                        <h5 class="text-light">Multiplateforme</h5>
                        <p class="text-muted">Solutions pour iOS, Android et cross-platform</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="professional-card text-center h-100 fade-in" style="transition-delay: 0.6s">
                        <div class="mb-4">
                            <i class="fas fa-rocket fa-3x text-success"></i>
                        </div>
                        <h5 class="text-light">Publication</h5>
                        <p class="text-muted">Assistance pour le déploiement sur les stores</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Processus -->
        <section class="mb-5 py-5">
            <div class="row mb-5">
                <div class="col-lg-12">
                    <h3 class="section-title">Notre processus de développement</h3>
                    <p class="text-light">Une méthodologie éprouvée pour des applications réussies</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="process-step slide-up">
                        <span class="process-number">1</span>
                        <h5 class="d-inline-block text-light">Analyse des besoins</h5>
                        <p class="mt-2">Définition des fonctionnalités, cibles utilisateurs et plateformes</p>
                    </div>
                    <div class="process-step slide-up" style="transition-delay: 0.2s">
                        <span class="process-number">2</span>
                        <h5 class="d-inline-block text-light">Design UX/UI mobile</h5>
                        <p class="mt-2">Création de maquettes et prototypes interactifs</p>
                    </div>
                    <div class="process-step slide-up" style="transition-delay: 0.4s">
                        <span class="process-number">3</span>
                        <h5 class="d-inline-block text-light">Développement agile</h5>
                        <p class="mt-2">Codage avec tests unitaires et validation continue</p>
                    </div>
                    <div class="process-step slide-up" style="transition-delay: 0.6s">
                        <span class="process-number">4</span>
                        <h5 class="d-inline-block text-light">Tests approfondis</h5>
                        <p class="mt-2">Validation sur différents appareils et résolution des bugs</p>
                    </div>
                    <div class="process-step slide-up" style="transition-delay: 0.8s">
                        <span class="process-number">5</span>
                        <h5 class="d-inline-block text-light">Déploiement</h5>
                        <p class="mt-2">Publication sur les stores et formation utilisateurs</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Cas d'usage -->
        <section class="mb-5 py-5">
            <div class="row mb-5">
                <div class="col-lg-12">
                    <h3 class="section-title">Applications que nous développons</h3>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="professional-card fade-in">
                        <h5 class="text-light mb-3"><i class="fas fa-shopping-bag me-2"></i> E-commerce mobile</h5>
                        <p class="text-muted">Applications de vente avec catalogue, panier, paiement sécurisé et notifications push.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="professional-card fade-in" style="transition-delay: 0.2s">
                        <h5 class="text-light mb-3"><i class="fas fa-users me-2"></i> Réseaux sociaux</h5>
                        <p class="text-muted">Plateformes communautaires avec messagerie, partage de contenu et algorithmes personnalisés.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="professional-card fade-in" style="transition-delay: 0.4s">
                        <h5 class="text-light mb-3"><i class="fas fa-chart-line me-2"></i> Business apps</h5>
                        <p class="text-muted">Outils métiers pour la gestion, la productivité et l'analyse de données.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="professional-card fade-in" style="transition-delay: 0.6s">
                        <h5 class="text-light mb-3"><i class="fas fa-gamepad me-2"></i> Jeux mobiles</h5>
                        <p class="text-muted">Développement de jeux 2D/3D avec Unity ou moteurs natifs.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="professional-card fade-in" style="transition-delay: 0.8s">
                        <h5 class="text-light mb-3"><i class="fas fa-wifi me-2"></i> IoT & connecté</h5>
                        <p class="text-muted">Applications pour objets connectés avec Bluetooth, WiFi et analyses temps réel.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="professional-card fade-in" style="transition-delay: 1s">
                        <h5 class="text-light mb-3"><i class="fas fa-map-marked-alt me-2"></i> Géolocalisation</h5>
                        <p class="text-muted">Solutions avec cartographie, tracking et fonctionnalités basées sur la position.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA -->
        <section class="py-5 text-center">
            <div class="p-5 bg-dark rounded">
                <h3 class="mb-4 text-light">Prêt à concrétiser votre projet d'application mobile ?</h3>
                <p class="mb-5 text-light">Nos experts sont à votre disposition pour discuter de vos besoins spécifiques</p>
                <a href="/contact" class="professional-cta">
                    <i class="fas fa-mobile-alt me-2"></i> Demander un devis personnalisé
                </a>
            </div>
        </section>
    </div>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        // Initialisation AOS avec des animations plus sobres
        AOS.init({
            duration: 600,
            once: true,
            offset: 100,
            easing: 'ease-in-out'
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Animation d'entrée pour les éléments
        function animateElements() {
            const fadeElements = document.querySelectorAll('.fade-in');
            const slideElements = document.querySelectorAll('.slide-up');
            
            fadeElements.forEach(el => {
                el.classList.add('visible');
            });
            
            slideElements.forEach(el => {
                el.classList.add('visible');
            });
        }

        // Initialisation
        document.addEventListener('DOMContentLoaded', function() {
            animateElements();
            
            // Animation des cartes au survol
            document.querySelectorAll('.professional-card').forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px)';
                });
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });

        // Smooth scroll pour les liens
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
    </script>
</body>
</html><?php /**PATH C:\wamp64\www\calcov1\resources\views\services\mobile-app.blade.php ENDPATH**/ ?>