<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord administrateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Orbitron:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-green:rgb(6, 50, 17);
            --dark-green:rgb(2, 53, 15);
            --light-green:rgb(6, 35, 13);
            --accent-green:rgb(3, 38, 10);
            --white: #ffffff;
            --light-white: rgba(255, 255, 255, 0.9);
            --very-light-white: rgba(255, 255, 255, 0.1);
            --glass-backdrop: rgba(0, 163, 41, 0.8);
            --glass-border: rgba(255, 255, 255, 0.2);
            --gradient-green: linear-gradient(135deg,rgb(9, 51, 19) 0%,rgb(3, 47, 18) 50%,rgb(5, 48, 16) 100%);
            --gradient-green-dark: linear-gradient(135deg, #007a1f 0%, #00a329 100%);
            --shadow-elevated: 0 25px 50px -12px rgba(0, 0, 0, 0.3);
            --shadow-glow: 0 0 30px rgba(0, 163, 41, 0.4);
            --border-radius: 16px;
            --transition-all: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--gradient-green);
            background-attachment: fixed;
            min-height: 100vh;
            color: var(--white);
            overflow-x: hidden;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(255, 255, 255, 0.08) 0%, transparent 50%);
            pointer-events: none;
            z-index: 1;
        }

        /* Sidebar moderne avec glassmorphism */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 280px;
            background: rgba(4, 21, 9, 0.9);
            backdrop-filter: blur(20px);
            border-right: 1px solid var(--glass-border);
            display: flex;
            flex-direction: column;
            padding: 2rem 0;
            z-index: 1000;
            transition: var(--transition-all);
        }

        .sidebar-header {
            text-align: center;
            margin-bottom: 3rem;
            padding: 0 2rem;
        }

        .sidebar-header h2 {
            font-family: 'Orbitron', monospace;
            font-size: 2.5rem;
            font-weight: 900;
            color: var(--white);
            text-shadow: 0 0 30px rgba(255, 255, 255, 0.5);
            position: relative;
        }

        .sidebar-header h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: var(--white);
            border-radius: 2px;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
            flex-grow: 1;
        }

        .sidebar-menu li {
            margin: 0.5rem 1.5rem;
        }

        .sidebar-menu li a {
            display: flex;
            align-items: center;
            padding: 1rem 1.5rem;
            color: var(--light-white);
            text-decoration: none;
            border-radius: var(--border-radius);
            font-weight: 500;
            transition: var(--transition-all);
            position: relative;
            overflow: hidden;
        }

        .sidebar-menu li a::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: var(--transition-all);
        }

        .sidebar-menu li a:hover::before {
            left: 100%;
        }

        .sidebar-menu li a:hover,
        .sidebar-menu li a.active {
            background: rgba(255, 255, 255, 0.2);
            color: var(--white);
            transform: translateX(5px);
            box-shadow: 0 8px 25px rgba(255, 255, 255, 0.2);
        }

        .sidebar-menu li a i {
            margin-right: 1rem;
            font-size: 1.2rem;
            width: 20px;
            text-align: center;
        }

        /* Container principal avec marge pour sidebar */
        .main-content {
            margin-left: 280px;
            padding: 2rem;
            position: relative;
            z-index: 2;
            min-height: 100vh;
        }

        /* Header du dashboard avec animation */
        .dashboard-header {
            text-align: center;
            margin-bottom: 4rem;
            padding: 3rem 0;
        }

        .dashboard-title {
            font-family: 'Orbitron', monospace;
            font-size: 4rem;
            font-weight: 900;
            color: var(--white);
            margin-bottom: 1rem;
            position: relative;
            animation: titleFloat 6s ease-in-out infinite;
            text-shadow: 0 0 20px rgba(255, 255, 255, 0.3);
        }

        @keyframes  titleFloat {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        .dashboard-subtitle {
            font-size: 1.25rem;
            color: var(--white);
            font-weight: 400;
            margin-bottom: 0;
        }

        /* Section statistiques modernisée */
        .stats-section {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: var(--border-radius);
            padding: 2.5rem;
            margin-bottom: 3rem;
            position: relative;
            overflow: hidden;
        }

        .stats-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: var(--white);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .stat-item {
            text-align: center;
            padding: 2rem;
            background: rgba(255, 255, 255, 0.1);
            border-radius: var(--border-radius);
            border: 1px solid var(--glass-border);
            transition: var(--transition-all);
            position: relative;
            overflow: hidden;
        }

        .stat-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--white);
            transform: scaleX(0);
            transition: var(--transition-all);
        }

        .stat-item:hover::before {
            transform: scaleX(1);
        }

        .stat-item:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-elevated);
            background: rgba(255, 255, 255, 0.2);
        }

        .stat-number {
            font-family: 'Orbitron', monospace;
            font-size: 3rem;
            font-weight: 900;
            color: var(--white);
            margin-bottom: 0.5rem;
            text-shadow: 0 0 20px rgba(255, 255, 255, 0.5);
        }

        .stat-label {
            color: var(--white);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.875rem;
        }

        /* Grille admin avec cartes modernisées */
        .admin-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .admin-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: var(--border-radius);
            padding: 2.5rem;
            transition: var(--transition-all);
            position: relative;
            overflow: hidden;
        }

        .admin-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-elevated);
            border-color: rgba(255, 255, 255, 0.3);
        }

        .card-icon {
            width: 80px;
            height: 80px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
            font-size: 2rem;
            color: var(--primary-green);
            background: var(--white);
            position: relative;
            transition: var(--transition-all);
            box-shadow: 0 8px 25px rgba(255, 255, 255, 0.3);
        }

        .card-icon:hover {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 12px 35px rgba(255, 255, 255, 0.4);
        }

        .card-title {
            font-family: 'Orbitron', monospace;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--white);
            text-align: center;
            margin-bottom: 2rem;
        }

        .card-actions {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .action-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 1.5rem;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            text-decoration: none;
            color: var(--white);
            font-weight: 500;
            transition: var(--transition-all);
            position: relative;
            overflow: hidden;
        }

        .action-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: var(--transition-all);
        }

        .action-btn:hover::before {
            left: 100%;
        }

        .action-btn:hover {
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.4);
            color: var(--white);
            transform: translateX(5px);
        }

        .action-btn i:last-child {
            transition: var(--transition-all);
        }

        .action-btn:hover i:last-child {
            transform: translateX(5px);
        }

        /* Message de bienvenue stylisé */
        .welcome-message {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: var(--border-radius);
            padding: 3rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .welcome-message::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--white);
        }

        .welcome-message h3 {
            font-family: 'Orbitron', monospace;
            color: var(--white);
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }

        .welcome-message p {
            color: var(--white);
            line-height: 1.8;
            font-size: 1.1rem;
            margin-bottom: 0;
        }

        /* Effet de pulsation pour les éléments importants */
        .pulse-effect {
            animation: pulse 2s infinite;
        }

        @keyframes  pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        /* Responsive design amélioré */
        @media (max-width: 1024px) {
            .sidebar {
                width: 250px;
            }
            
            .main-content {
                margin-left: 250px;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                top: 0;
                left: -280px;
                width: 280px;
                transition: left 0.3s ease;
            }
            
            .sidebar.show {
                left: 0;
            }
            
            .main-content {
                margin-left: 0;
                padding: 1rem;
            }
            
            .dashboard-title {
                font-size: 2.5rem;
            }
            
            .admin-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1rem;
            }
            
            .stat-item {
                padding: 1.5rem;
            }
        }

        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .dashboard-title {
                font-size: 2rem;
            }
        }

        /* Menu toggle pour mobile */
        .menu-toggle {
            display: none;
            position: fixed;
            top: 1rem;
            left: 1rem;
            z-index: 1001;
            background: rgba(0, 122, 31, 0.9);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            padding: 0.75rem;
            color: var(--white);
            cursor: pointer;
            transition: var(--transition-all);
        }

        .menu-toggle:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        @media (max-width: 768px) {
            .menu-toggle {
                display: block;
            }
        }

        /* Overlay pour mobile */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }

        @media (max-width: 768px) {
            .sidebar-overlay.show {
                display: block;
            }
        }
    </style>
</head>
<body>
    <div class="menu-toggle" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </div>

    <div class="sidebar-overlay" onclick="toggleSidebar()"></div>

    <nav class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h2>CALCO</h2>
        </div>
        <ul class="sidebar-menu">
            <li><a href="<?php echo e(route('admin.dashboard')); ?>" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="<?php echo e(route('admin.services')); ?>"><i class="fas fa-cogs"></i> Services</a></li>
            <li><a href="<?php echo e(route('admin.portfolio')); ?>"><i class="fas fa-briefcase"></i> Portfolio</a></li>
            <li><a href="<?php echo e(route('admin.team')); ?>"><i class="fas fa-users"></i> Équipe</a></li>
            <li><a href="<?php echo e(route('admin.messages')); ?>"><i class="fas fa-envelope"></i> Messages</a></li>
            <li><a href="<?php echo e(route('admin.logout')); ?>" 
                   onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                   <i class="fas fa-sign-out-alt"></i> Déconnexion
                </a>
                <form id="logout-form" action="<?php echo e(route('admin.logout')); ?>" method="POST" style="display:none;">
                    <?php echo csrf_field(); ?>
                </form>
            </li>
        </ul>
    </nav>

    <div class="main-content">
        <div class="dashboard-header">
            <h1 class="dashboard-title">CALCO GESTION</h1>
            <p class="dashboard-subtitle">🚀 Interface de gestion ultime - Contrôlez votre empire numérique</p>
        </div>

        <div class="stats-section">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number" id="servicesCount"><?php echo e($servicesCount ?? 0); ?></div>
                    <div class="stat-label">⚙️ Services</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number" id="projectsCount"><?php echo e($projectsCount ?? 0); ?></div>
                    <div class="stat-label">💼 Projets</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number" id="teamCount"><?php echo e($teamCount ?? 0); ?></div>
                    <div class="stat-label">👥 Équipe</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number" id="messagesCount"><?php echo e($messagesCount ?? 0); ?></div>
                    <div class="stat-label">📬 Messages</div>
                </div>
            </div>
        </div>

        <div class="admin-grid">
            <!-- Services Card -->
            <div class="admin-card">
                <div class="card-icon services-icon">
                    <i class="fas fa-cogs"></i>
                </div>
                <h2 class="card-title">⚙️ SERVICES</h2>
                <div class="card-actions">
                    <a href="<?php echo e(route('admin.services')); ?>" class="action-btn">
                        <span><i class="fas fa-list me-3"></i>Visualiser les services</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="<?php echo e(route('admin.services.create')); ?>" class="action-btn">
                        <span><i class="fas fa-plus-circle me-3"></i>Créer un service</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- Portfolio Card -->
            <div class="admin-card">
                <div class="card-icon portfolio-icon">
                    <i class="fas fa-briefcase"></i>
                </div>
                <h2 class="card-title">💼 PORTFOLIO</h2>
                <div class="card-actions">
                    <a href="<?php echo e(route('admin.portfolio')); ?>" class="action-btn">
                        <span><i class="fas fa-folder-open me-3"></i>Explorer projets</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="<?php echo e(route('admin.portfolio.create')); ?>" class="action-btn">
                        <span><i class="fas fa-plus-circle me-3"></i>Nouveau projet</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- Team Card -->
            <div class="admin-card">
                <div class="card-icon team-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h2 class="card-title">👥 ÉQUIPE</h2>
                <div class="card-actions">
                    <a href="<?php echo e(route('admin.team')); ?>" class="action-btn">
                        <span><i class="fas fa-user-friends me-3"></i>Gérer l'équipe</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="<?php echo e(route('admin.team.create')); ?>" class="action-btn">
                        <span><i class="fas fa-user-plus me-3"></i>Recruter membre</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- Messages Card -->
            <div class="admin-card">
                <div class="card-icon messages-icon pulse-effect">
                    <i class="fas fa-envelope"></i>
                </div>
                <h2 class="card-title">📬 MESSAGES</h2>
                <div class="card-actions">
                    <a href="<?php echo e(route('admin.messages')); ?>" class="action-btn">
                        <span><i class="fas fa-inbox me-3"></i>Centre de messages</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="welcome-message">
            <h3><i class="fas fa-crown me-2"></i>Bienvenue dans votre cockpit de commande !</h3>
            <p>
                Vous êtes aux commandes de la plus puissante interface d'administration jamais créée. 
                Chaque clic, chaque action façonne votre empire numérique. 
                <br><br>
                <i class="fas fa-rocket me-2"></i>
                <em>Prêt à conquérir le web ? Let's go ! 🚀</em>
            </p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Toggle sidebar pour mobile
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.querySelector('.sidebar-overlay');
            
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        }

        // Animation des compteurs au chargement
        function animateCounter(element, target) {
            let current = 0;
            const increment = target / 100;
            const timer = setInterval(() => {
                current += increment;
                element.textContent = Math.floor(current);
                if (current >= target) {
                    element.textContent = target;
                    clearInterval(timer);
                }
            }, 20);
        }

        // Initialisation
        document.addEventListener('DOMContentLoaded', function() {
            // Animer les compteurs
            const counters = document.querySelectorAll('.stat-number');
            counters.forEach(counter => {
                const target = parseInt(counter.textContent);
                counter.textContent = '0';
                setTimeout(() => animateCounter(counter, target), 500);
            });

            // Fermer la sidebar en cliquant en dehors (mobile)
            document.addEventListener('click', function(e) {
                const sidebar = document.getElementById('sidebar');
                const toggle = document.querySelector('.menu-toggle');
                
                if (window.innerWidth <= 768 && 
                    !sidebar.contains(e.target) && 
                    !toggle.contains(e.target) && 
                    sidebar.classList.contains('show')) {
                    toggleSidebar();
                }
            });
        });

        // Effet parallaxe léger sur les cartes
        document.addEventListener('mousemove', function(e) {
            const cards = document.querySelectorAll('.admin-card');
            const centerX = window.innerWidth / 2;
            const centerY = window.innerHeight / 2;
            
            const mouseX = (e.clientX - centerX) / centerX;
            const mouseY = (e.clientY - centerY) / centerY;
            
            cards.forEach((card, index) => {
                const intensity = 5;
                const rotateX = mouseY * intensity;
                const rotateY = mouseX * intensity;
                
                card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
            });
        });

        // Réinitialiser l'effet parallaxe
        document.addEventListener('mouseleave', function() {
            const cards = document.querySelectorAll('.admin-card');
            cards.forEach(card => {
                card.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg)';
            });
        });
    </script>
</body>
</html><?php /**PATH C:\wamp64\www\calcov1\resources\views\admin\dashboard.blade.php ENDPATH**/ ?>