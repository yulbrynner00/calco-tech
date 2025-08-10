<!doctype html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title>CALCO - À propos</title>

    <!-- Scripts -->
    <script src="<?php echo e(asset('js/app.js')); ?>" defer></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- Styles -->
    <link href="<?php echo e(asset('css/app.css')); ?>" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">

    <style>
        /* Navigation */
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
            background: linear-gradient(135deg,rgb(10, 15, 10) 0%,rgba(30, 101, 30, 0.81) 100%);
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

        /* Portfolio Styles */
        :root {
            --primary-color: rgb(1, 45, 18);
            --secondary-color: #64748b;
            --accent-color: #f59e0b;
            --dark-color: #1e293b;
            --light-color: #f8fafc;
            --card-bg: #ffffff;
            --border-color: #e2e8f0;
            --shadow-light: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            --shadow-medium: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            --shadow-heavy: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg,rgba(3, 22, 9, 0.91) 0%,rgb(2, 52, 6) 100%);
            min-height: 100vh;
            line-height: 1.6;
            padding-top: 80px; /* Pour compenser le menu fixe */
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg,rgb(12, 41, 7) 0%,rgb(8, 57, 32) 100%);
            padding: 100px 0 80px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="dots" width="20" height="20" patternUnits="userSpaceOnUse"><circle cx="10" cy="10" r="1" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23dots)"/></svg>');
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            color: white;
            margin-bottom: 1rem;
            text-shadow: 0 4px 20px rgba(0,0,0,0.3);
            position: relative;
            z-index: 2;
        }

        .hero-subtitle {
            font-size: 1.2rem;
            color: rgba(255,255,255,0.9);
            margin-bottom: 2rem;
            position: relative;
            z-index: 2;
        }

        /* About Container */
        .about-container {
            background: var(--light-color);
            margin-top: -60px;
            border-radius: 30px 30px 0 0;
            padding: 80px 0;
            position: relative;
            z-index: 3;
            box-shadow: var(--shadow-heavy);
            min-height: 70vh;
        }

        /* Company Overview Section */
        .company-overview {
            margin-bottom: 4rem;
            text-align: center;
        }

        .company-overview h2 {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary-color);
            margin-bottom: 2rem;
            position: relative;
        }

        .company-overview h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
            border-radius: 2px;
        }

        .company-description {
            font-size: 1.1rem;
            color: var(--secondary-color);
            max-width: 800px;
            margin: 0 auto 3rem;
            line-height: 1.8;
        }

        /* Team Grid */
        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        /* Team Card */
        .team-card {
            background: var(--card-bg);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow-light);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid var(--border-color);
            position: relative;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .team-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-heavy);
            border-color: var(--primary-color);
        }

        .photo-container {
            position: relative;
            height: 240px;
            overflow: hidden;
            background: linear-gradient(135deg,rgba(2, 55, 7, 0.86) 0%,rgba(55, 82, 98, 0.98) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .photo-container img, .photo-profil {
            width: 100%;
            max-width: 240px;
            height: 240px;
            object-fit: cover;
            object-position: top center;
            border-radius: 18px;
            background: #222;
            box-shadow: 0 4px 16px rgba(0,0,0,0.10);
            display: block;
            margin-left: auto;
            margin-right: auto;
        }

        .photo-container.no-image {
            color: white;
            font-size: 3rem;
        }

        .team-card:hover .photo-container img {
            transform: scale(1.1);
        }

        .photo-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, rgba(117, 119, 122, 0.95), rgba(169, 171, 168, 0.95));
            opacity: 0;
            transition: opacity 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .team-card:hover .photo-overlay {
            opacity: 1;
        }

        /* Card Content */
        .card-content {
            padding: 2rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .member-name {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 0.8rem;
        }

        .member-role {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 1rem;
            font-size: 1rem;
        }

        .member-description {
            color: var(--secondary-color);
            line-height: 1.6;
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
            flex-grow: 1;
        }

        /* Social Icons */
        .social-icons {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
            justify-content: center;
        }

        .social-icon {
            background: linear-gradient(45deg, var(--primary-color), var(--accent-color));
            color: white;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .social-icon:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            color: white;
        }

        /* Progress Indicator */
        .scroll-indicator {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: rgba(59,130,246,0.2);
            z-index: 1000;
        }

        .scroll-progress {
            height: 100%;
            background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
            width: 0%;
            transition: width 0.1s ease;
        }

        /* Section Title */
        .section-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary-color);
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
            border-radius: 2px;
        }

        /* Values Section */
        .values-section {
            margin-top: 4rem;
        }

        .value-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: var(--shadow-light);
            transition: all 0.3s ease;
            height: 100%;
            text-align: center;
        }

        .value-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-medium);
        }

        .value-icon {
            font-size: 3rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }

        /* Process Timeline */
        .process-timeline {
            position: relative;
            max-width: 800px;
            margin: 0 auto;
        }

        .timeline-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 3rem;
            position: relative;
        }

        .timeline-item:not(:last-child)::after {
            content: '';
            position: absolute;
            left: 25px;
            top: 60px;
            width: 2px;
            height: calc(100% + 1rem);
            background: linear-gradient(180deg, var(--primary-color), rgba(30, 101, 30, 0.3));
        }

        .timeline-marker {
            width: 50px;
            height: 50px;
            background: linear-gradient(45deg, var(--primary-color), var(--accent-color));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
            margin-right: 2rem;
            flex-shrink: 0;
            box-shadow: var(--shadow-medium);
        }

        .timeline-content {
            flex: 1;
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: var(--shadow-light);
            border-left: 4px solid var(--primary-color);
        }

        .timeline-content h4 {
            color: var(--dark-color);
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .timeline-content p {
            color: var(--secondary-color);
            margin: 0;
            line-height: 1.6;
        }

        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, var(--primary-color), rgba(30, 101, 30, 0.9));
            padding: 3rem;
            border-radius: 20px;
            color: white;
            text-align: center;
            margin-top: 4rem;
        }

        .cta-section h2 {
            color: white;
            margin-bottom: 1rem;
        }

        .cta-section p {
            font-size: 1.1rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .btn-cta {
            background: white;
            color: var(--primary-color);
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 50px;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-cta:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .team-grid {
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
                gap: 1.5rem;
            }
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1rem;
            }
            
            .team-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            
            .team-card:hover {
                transform: translateY(-5px);
            }

            .card-content {
                padding: 1.5rem;
            }

            .section-title {
                font-size: 2rem;
            }

            .timeline-item {
                flex-direction: column;
                text-align: center;
            }

            .timeline-marker {
                margin-right: 0;
                margin-bottom: 1rem;
            }

            .timeline-item:not(:last-child)::after {
                display: none;
            }
        }

        /* Animation Classes */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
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
    <div id="app">
        <!-- Navigation -->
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
                            <a class="nav-link" href="/">
                                <i class="fas fa-home me-1"></i>Accueil
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/services">
                                <i class="fas fa-cogs me-1"></i>Services
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/portfolio">
                                <i class="fas fa-briefcase me-1"></i>Portfolio
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="/about">
                                <i class="fas fa-users me-1"></i>À propos
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/contact">
                                <i class="fas fa-envelope me-1"></i>Contact
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Indicateur de progression de scroll -->
        <div class="scroll-indicator">
            <div class="scroll-progress" id="scrollProgress"></div>
        </div>

        <!-- Section Hero -->
        <div class="hero-section">
            <div class="container">
                <h1 class="hero-title">À Propos de CALCO</h1>
                <p class="hero-subtitle">
                    L'innovation technologique au service de votre vision digitale
                </p>
            </div>
        </div>

        <!-- Section À propos -->
        <div class="about-container">
            <div class="container">
                <!-- Présentation de l'entreprise -->
                <div class="company-overview fade-in">
                    <h2 class="section-title">Qui sommes-nous ?</h2>
                    <p class="company-description">
                        CALCO est une societe multiservices en informatique specialisee dans le developpement de jeux video, la creation de solutions web et mobiles, l'hebergement web, la securite reseau, la formation informatique, l'automatisation et les systèmes intelligents. Notre mission est d'offrir des solutions technologiques de pointe, allant du developpement de jeux video a la securite reseau, en passant par la creation de sites web et la formation professionnelle . Avec une approche centrée sur l'utilisateur et une expertise technique reconnue, nous accompagnons nos clients depuis la conception jusqu'au déploiement de leurs projets digitaux.
                    </p>
                </div>

                <!-- Section Équipe -->
                <div class="team-section fade-in">
                    <h2 class="section-title">Notre Équipe</h2>
                    
                    <div class="team-grid" id="teamGrid">
                        <?php $__empty_1 = true; $__currentLoopData = $teamMembers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="team-member fade-in">
                            <div class="team-card">
                                <div class="photo-container <?php echo e(!$member->image ? 'no-image' : ''); ?>">
                                    <?php if($member->image): ?>
                                        <img src="<?php echo e(asset('storage/' . $member->image)); ?>" alt="<?php echo e($member->name); ?>" class="photo-profil">
                                    <?php else: ?>
                                        <i class="fas fa-user"></i>
                                    <?php endif; ?>
                                    <div class="photo-overlay">
                                        <div class="social-icons">
                                            <?php if($member->linkedin): ?>
                                            <a href="<?php echo e($member->linkedin); ?>" class="social-icon" target="_blank">
                                                <i class="fab fa-linkedin-in"></i>
                                            </a>
                                            <?php endif; ?>
                                            <?php if($member->twitter): ?>
                                            <a href="<?php echo e($member->twitter); ?>" class="social-icon" target="_blank">
                                                <i class="fab fa-twitter"></i>
                                            </a>
                                            <?php endif; ?>
                                            <?php if($member->email): ?>
                                            <a href="mailto:<?php echo e($member->email); ?>" class="social-icon">
                                                <i class="fas fa-envelope"></i>
                                            </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="card-content">
                                    <h5 class="member-name"><?php echo e($member->name); ?></h5>
                                    <p class="member-role"><?php echo e($member->role); ?></p>
                                    <p class="member-description"><?php echo e(Str::limit($member->bio, 120)); ?></p>
                                    
                                    <?php if($member->skills): ?>
                                    <div class="tech-tags">
                                        <?php $__currentLoopData = explode(',', $member->skills); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <span class="tech-tag"><?php echo e(trim($skill)); ?></span>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <div class="project-stats">
                                        <div class="stat-item">
                                            <i class="fas fa-calendar"></i>
                                            <span>Depuis <?php echo e($member->joined_at ? $member->joined_at->format('Y') : 'longtemps'); ?></span>
                                        </div>
                                        <div class="stat-item">
                                            <i class="fas fa-star"></i>
                                            <span><?php echo e($member->projects_count ?? 0); ?> projets</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="no-projects">
                            <i class="fas fa-users"></i>
                            <h3>Notre équipe sera bientôt complète</h3>
                            <p>Nous recrutons actuellement de nouveaux talents.</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Section Valeurs -->
                <div class="values-section fade-in">
                    <h2 class="section-title">Nos Valeurs</h2>
                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <div class="value-card">
                                <div class="value-icon">
                                    <i class="fas fa-lightbulb"></i>
                                </div>
                                <h4>Innovation</h4>
                                <p>
                                    Nous restons à la pointe des technologies pour offrir des solutions innovantes et performantes à nos clients.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <div class="value-card">
                                <div class="value-icon">
                                    <i class="fas fa-users"></i>
                                </div>
                                <h4>Collaboration</h4>
                                <p>
                                    Nous travaillons en étroite collaboration avec nos clients pour comprendre leurs besoins et dépasser leurs attentes.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <div class="value-card">
                                <div class="value-icon">
                                    <i class="fas fa-award"></i>
                                </div>
                                <h4>Excellence</h4>
                                <p>
                                    Nous nous engageons à livrer des produits de qualité supérieure avec un niveau de finition irréprochable.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section Processus -->
                <div class="process-section fade-in">
                    <h2 class="section-title">Notre Processus</h2>
                    <div class="process-timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker">
                                <i class="fas fa-comments"></i>
                            </div>
                            <div class="timeline-content">
                                <h4>1. Analyse & Conseil</h4>
                                <p>Nous analysons vos besoins et vous conseillons sur la meilleure approche technique et stratégique.</p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-marker">
                                <i class="fas fa-pencil-ruler"></i>
                            </div>
                            <div class="timeline-content">
                                <h4>2. Conception & Design</h4>
                                <p>Nous créons des maquettes et prototypes pour valider l'expérience utilisateur et l'interface.</p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-marker">
                                <i class="fas fa-code"></i>
                            </div>
                            <div class="timeline-content">
                                <h4>3. Développement</h4>
                                <p>Notre équipe technique développe votre solution en respectant les meilleures pratiques du secteur.</p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-marker">
                                <i class="fas fa-rocket"></i>
                            </div>
                            <div class="timeline-content">
                                <h4>4. Déploiement & Suivi</h4>
                                <p>Nous déployons votre solution et assurons un suivi continu pour garantir ses performances.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section CTA -->
                <div class="cta-section fade-in">
                    <h2>Prêt à démarrer votre projet ?</h2>
                    <p>
                        Contactez-nous dès aujourd'hui pour discuter de vos besoins et obtenir un devis personnalisé.
                    </p>
                    <a href="/contact" class="btn-cta">
                        <i class="fas fa-envelope me-2"></i>Nous Contacter
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        // Initialize AOS
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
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

        // Indicateur de progression de scroll
        window.addEventListener('scroll', () => {
            const scrollProgress = document.getElementById('scrollProgress');
            const scrollTop = window.pageYOffset;
            const docHeight = document.body.scrollHeight - window.innerHeight;
            const scrollPercent = (scrollTop / docHeight) * 100;
            scrollProgress.style.width = scrollPercent + '%';
        });

        // Animation au scroll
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

        // Effets de survol améliorés sur les cartes
        document.querySelectorAll('.team-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.zIndex = '10';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.zIndex = '1';
            });
        });
    </script>
</body>
</html><?php /**PATH C:\wamp64\www\calcov1\resources\views\about.blade.php ENDPATH**/ ?>