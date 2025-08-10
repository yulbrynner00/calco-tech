<!doctype html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title>CALCO - Portfolio</title>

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

        /* Portfolio Container */
        .portfolio-container {
            background: var(--light-color);
            margin-top: -60px;
            border-radius: 30px 30px 0 0;
            padding: 80px 0;
            position: relative;
            z-index: 3;
            box-shadow: var(--shadow-heavy);
            min-height: 70vh;
        }

        /* Filter Tabs */
        .filter-tabs {
            display: flex;
            justify-content: center;
            margin-bottom: 4rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .filter-btn {
            background: white;
            border: 2px solid var(--border-color);
            color: var(--secondary-color);
            padding: 12px 28px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            cursor: pointer;
            box-shadow: var(--shadow-light);
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
            transform: translateY(-2px);
            box-shadow: var(--shadow-medium);
        }

        /* Projects Grid */
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        /* Project Card */
        .project-card {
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

        .project-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-heavy);
            border-color: var(--primary-color);
        }

        .project-image {
            position: relative;
            height: 240px;
            overflow: hidden;
            background: linear-gradient(135deg,rgba(2, 55, 7, 0.86) 0%,rgba(55, 82, 98, 0.98) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .project-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .project-image.no-image {
            color: white;
            font-size: 3rem;
        }

        .project-card:hover .project-image img {
            transform: scale(1.1);
        }

        .project-overlay {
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

        .project-card:hover .project-overlay {
            opacity: 1;
        }

        .view-btn {
            background: white;
            color: var(--primary-color);
            border: none;
            padding: 12px 25px;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            box-shadow: var(--shadow-medium);
        }

        .view-btn:hover {
            transform: scale(1.05);
            color: var(--primary-color);
            text-decoration: none;
        }

        /* Card Content */
        .card-content {
            padding: 2rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .project-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 0.8rem;
        }

        .project-description {
            color: var(--secondary-color);
            line-height: 1.6;
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
            flex-grow: 1;
        }

        /* Tech Tags */
        .tech-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .tech-tag {
            background: linear-gradient(45deg, var(--primary-color), var(--accent-color));
            color: white;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Project Stats */
        .project-stats {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1.5rem;
            border-top: 1px solid var(--border-color);
            margin-top: auto;
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--secondary-color);
            font-size: 0.85rem;
            font-weight: 500;
        }

        .stat-item i {
            color: var(--primary-color);
        }

        /* No Projects State */
        .no-projects {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--secondary-color);
            grid-column: 1 / -1;
        }

        .no-projects i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.3;
            color: var(--primary-color);
        }

        .no-projects h3 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            color: var(--dark-color);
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

        /* Pagination */
        .pagination-wrapper {
            display: flex;
            justify-content: center;
            margin-top: 3rem;
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .projects-grid {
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
            
            .projects-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            
            .filter-tabs {
                flex-direction: column;
                align-items: center;
            }
            
            .project-card:hover {
                transform: translateY(-5px);
            }

            .card-content {
                padding: 1.5rem;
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

        .project-item {
            transition: all 0.5s ease;
        }

        .project-item.hidden {
            opacity: 0;
            transform: translateY(-20px);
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
                            <a class="nav-link active" href="/portfolio">
                                <i class="fas fa-briefcase me-1"></i>Portfolio
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/about">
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
                <h1 class="hero-title">Nos Réalisations</h1>
                <p class="hero-subtitle">
                    Découvrez nos projets innovants et créatifs qui témoignent de notre expertise
                </p>
            </div>
        </div>

        <!-- Section Portfolio -->
        <div class="portfolio-container">
            <div class="container">
                <!-- Filtres dynamiques Laravel -->
                <?php if(isset($categories) && $categories->count() > 0): ?>
                <div class="filter-tabs">
                    <button class="filter-btn active" data-filter="all">Tous les projets</button>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <button class="filter-btn" data-filter="<?php echo e(Str::slug($category)); ?>"><?php echo e($category); ?></button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <?php endif; ?>

                <!-- Grille des projets dynamique -->
                <div class="projects-grid" id="projectsGrid">
                    <?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="project-item fade-in" 
                         data-category="<?php echo e(isset($project->category) ? Str::slug($project->category) : 'general'); ?>">
                        
                        <div class="project-card">
                            <div class="project-image <?php echo e(!$project->image ? 'no-image' : ''); ?>">
                                <?php if($project->image): ?>
                                    <img src="<?php echo e(asset('images/portfolio/' . $project->image)); ?>" alt="<?php echo e($project->title); ?>">
                                <?php else: ?>
                                    <i class="fas fa-code"></i>
                                <?php endif; ?>
                                <div class="project-overlay">
                                    <?php if(isset($project->url) && $project->url): ?>
                                        <a href="<?php echo e($project->url); ?>" class="view-btn" target="_blank">
                                            <i class="fas fa-external-link-alt"></i>
                                            Voir le projet
                                        </a>
                                    <?php else: ?>
                                        
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="card-content">
                                <h5 class="project-title"><?php echo e($project->title); ?></h5>
                                <p class="project-description"><?php echo e(Str::limit($project->description, 120)); ?></p>
                                
                                <?php if($project->technologies): ?>
                                <div class="tech-tags">
                                    <?php $__currentLoopData = explode(',', $project->technologies); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tech): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span class="tech-tag"><?php echo e(trim($tech)); ?></span>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                                <?php endif; ?>
                                
                                <div class="project-stats">
                                    <div class="stat-item">
                                        <i class="fas fa-calendar"></i>
                                        <span><?php echo e($project->created_at ? $project->created_at->format('M Y') : 'Récent'); ?></span>
                                    </div>
                                    <?php if(isset($project->client) && $project->client): ?>
                                    <div class="stat-item">
                                        <i class="fas fa-user"></i>
                                        <span><?php echo e($project->client); ?></span>
                                    </div>
                                    <?php else: ?>
                                    <div class="stat-item">
                                        <i class="fas fa-heart"></i>
                                        <span>Projet personnel</span>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="no-projects">
                        <i class="fas fa-folder-open"></i>
                        <h3>Aucun projet pour le moment</h3>
                        <p>Nos projets seront bientôt disponibles ici.</p>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Pagination Laravel -->
                <?php if($projects->hasPages()): ?>
                <div class="pagination-wrapper">
                    <?php echo e($projects->links()); ?>

                </div>
                <?php endif; ?>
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

        // Système de filtres
        const filterBtns = document.querySelectorAll('.filter-btn');
        const projectItems = document.querySelectorAll('.project-item');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                // Retirer la classe active de tous les boutons
                filterBtns.forEach(b => b.classList.remove('active'));
                // Ajouter la classe active au bouton cliqué
                btn.classList.add('active');

                const filterValue = btn.getAttribute('data-filter');

                projectItems.forEach(item => {
                    const category = item.getAttribute('data-category');
                    
                    if (filterValue === 'all' || category === filterValue) {
                        item.classList.remove('hidden');
                        setTimeout(() => {
                            item.style.opacity = '1';
                            item.style.transform = 'translateY(0)';
                        }, 100);
                    } else {
                        item.classList.add('hidden');
                        item.style.opacity = '0';
                        item.style.transform = 'translateY(-20px)';
                    }
                });
            });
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
        document.querySelectorAll('.project-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.zIndex = '10';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.zIndex = '1';
            });
        });

        // Gestion responsive du menu de filtres
        function handleResponsiveFilters() {
            const filterTabs = document.querySelector('.filter-tabs');
            if (filterTabs && window.innerWidth <= 768) {
                filterTabs.style.flexDirection = 'column';
                filterTabs.style.alignItems = 'center';
            } else if (filterTabs) {
                filterTabs.style.flexDirection = 'row';
                filterTabs.style.alignItems = 'center';
            }
        }

        window.addEventListener('resize', handleResponsiveFilters);
        handleResponsiveFilters();

        // Fonction pour afficher les détails d'un projet
        function showProjectDetails(projectId) {
            console.log('Affichage des détails du projet ID:', projectId);
            // Vous pouvez implémenter une modal ou rediriger vers une page de détail
            // Exemple: window.location.href = '/portfolio/' + projectId;
        }
    </script>
</body>
</html><?php /**PATH C:\wamp64\www\calcov1\resources\views\portfolio.blade.php ENDPATH**/ ?>