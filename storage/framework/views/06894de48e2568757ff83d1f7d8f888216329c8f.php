<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des services</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Orbitron:wght@400;700;900&display=swap"
        rel="stylesheet">
    <style>
    :root {
        --primary-green: rgb(6, 50, 17);
        --dark-green: rgb(2, 53, 15);
        --light-green: rgb(6, 35, 13);
        --accent-green: rgb(3, 38, 10);
        --white: #ffffff;
        --light-white: rgba(255, 255, 255, 0.9);
        --very-light-white: rgba(255, 255, 255, 0.1);
        --glass-backdrop: rgba(0, 163, 41, 0.8);
        --glass-border: rgba(255, 255, 255, 0.2);
        --gradient-green: linear-gradient(135deg, rgb(9, 51, 19) 0%, rgb(3, 47, 18) 50%, rgb(5, 48, 16) 100%);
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

    /* Header de la page services */
    .page-header {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border);
        border-radius: var(--border-radius);
        padding: 2.5rem;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 200px;
        height: 200px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        transform: translate(50px, -50px);
    }

    .page-title {
        font-family: 'Orbitron', monospace;
        font-size: 2.5rem;
        font-weight: 900;
        color: var(--white);
        margin-bottom: 0.5rem;
        text-shadow: 0 0 20px rgba(255, 255, 255, 0.3);
    }

    .page-subtitle {
        color: var(--light-white);
        font-size: 1.1rem;
        margin-bottom: 0;
    }

    /* Boutons modernes */
    .btn-modern {
        border-radius: 25px;
        padding: 0.75rem 2rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: var(--transition-all);
        border: none;
        position: relative;
        overflow: hidden;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-modern::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.5s;
    }

    .btn-modern:hover::before {
        left: 100%;
    }

    .btn-back {
        background: rgba(255, 255, 255, 0.15);
        border: 2px solid rgba(255, 255, 255, 0.3);
        color: var(--white) !important;
        backdrop-filter: blur(10px);
    }

    .btn-back:hover {
        background: rgba(255, 255, 255, 0.25);
        border-color: rgba(255, 255, 255, 0.5);
        transform: translateY(-2px);
        box-shadow: var(--shadow-elevated);
        color: var(--white) !important;
    }

    .btn-add {
        background: linear-gradient(45deg, rgba(255, 255, 255, 0.2), rgba(255, 255, 255, 0.3));
        border: 2px solid rgba(255, 255, 255, 0.4);
        color: var(--white) !important;
        backdrop-filter: blur(10px);
    }

    .btn-add:hover {
        background: linear-gradient(45deg, rgba(255, 255, 255, 0.3), rgba(255, 255, 255, 0.4));
        transform: translateY(-3px);
        box-shadow: var(--shadow-elevated);
        color: var(--white) !important;
    }

    /* Barre de recherche */
    .search-section {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border);
        border-radius: var(--border-radius);
        padding: 2rem;
        margin-bottom: 2rem;
        position: relative;
    }

    .search-box {
        position: relative;
        max-width: 500px;
        margin: 0 auto;
    }

    .search-box input {
        width: 100%;
        border-radius: 25px;
        padding: 1rem 1rem 1rem 3.5rem;
        border: 2px solid rgba(255, 255, 255, 0.2);
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        color: var(--white);
        font-size: 1.1rem;
        transition: var(--transition-all);
    }

    .search-box input::placeholder {
        color: rgba(255, 255, 255, 0.6);
    }

    .search-box input:focus {
        outline: none;
        border-color: rgba(255, 255, 255, 0.5);
        background: rgba(255, 255, 255, 0.2);
        box-shadow: 0 0 0 0.2rem rgba(255, 255, 255, 0.25);
    }

    .search-box i {
        position: absolute;
        left: 1.25rem;
        top: 50%;
        transform: translateY(-50%);
        color: rgba(255, 255, 255, 0.6);
        font-size: 1.2rem;
    }

    /* Section des services */
    .services-section {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border);
        border-radius: var(--border-radius);
        overflow: hidden;
        position: relative;
    }

    .services-table {
        background: transparent;
        margin: 0;
    }

    .table {
        color: var(--white);
        margin: 0;
    }

    .table th {
        background: rgba(255, 255, 255, 0.1);
        border: none;
        color: var(--white);
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.9rem;
        letter-spacing: 1px;
        padding: 1.5rem 1rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    }

    .table td {
        border: none;
        padding: 1.5rem 1rem;
        vertical-align: middle;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }


    .table tbody tr {
        transition: var(--transition-all);
    }

    .table tbody tr:hover {
        background: rgba(255, 255, 255, 0.1);
        transform: translateX(5px);
    }

    /* Modification des couleurs pour description et technologies */
    .text-light {
        color: #514444 !important;
    }


    .tech-badge {
        background: linear-gradient(45deg, rgba(255, 255, 255, 0.2), rgba(255, 255, 255, 0.3));
        color: #514444 !important;
        padding: 0.25rem 0.75rem;
        border-radius: 15px;
        font-size: 0.8rem;
        margin: 0.1rem;
        display: inline-block;
        border: 1px solid rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(10px);
    }

    .btn-edit {
        background: linear-gradient(45deg, rgba(0, 123, 255, 0.8), rgba(102, 16, 242, 0.8));
        color: var(--white) !important;
        border: none;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.85rem;
        transition: var(--transition-all);
    }

    .btn-edit:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 123, 255, 0.4);
        color: var(--white) !important;
    }

    .btn-delete {
        background: linear-gradient(45deg, rgba(220, 53, 69, 0.8), rgba(232, 62, 140, 0.8));
        color: var(--white) !important;
        border: none;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.85rem;
        transition: var(--transition-all);
    }

    .btn-delete:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(220, 53, 69, 0.4);
        color: var(--white) !important;
    }

    /* État vide */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border);
        border-radius: var(--border-radius);
        margin-bottom: 2rem;
    }

    .empty-state i {
        font-size: 5rem;
        color: rgba(255, 255, 255, 0.5);
        margin-bottom: 2rem;
    }

    .empty-state h3 {
        font-family: 'Orbitron', monospace;
        color: var(--white);
        margin-bottom: 1rem;
        font-size: 1.8rem;
    }

    .empty-state p {
        color: var(--light-white);
        font-size: 1.1rem;
        margin-bottom: 2rem;
    }

    /* Animations */
    .fade-in {
        animation: fadeIn 0.8s ease-in;
    }

    @keyframes  fadeIn {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .pulse {
        animation: pulse 2s infinite;
    }

    @keyframes  pulse {
        0% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.05);
        }

        100% {
            transform: scale(1);
        }
    }

    /* Menu toggle pour mobile */
    .menu-toggle {
        display: none;
        position: fixed;
        top: 1rem;
        left: 1rem;
        z-index: 1001;
        background: rgba(4, 21, 9, 0.9);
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

    /* Responsive design */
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

        .menu-toggle {
            display: block;
        }

        .page-title {
            font-size: 2rem;
        }

        .page-header {
            padding: 1.5rem;
        }

        .btn-modern {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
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
            <li><a href="<?php echo e(route('admin.dashboard')); ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="<?php echo e(route('admin.services')); ?>" class="active"><i class="fas fa-cogs"></i> Services</a></li>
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
        <!-- Header -->
        <div class="page-header fade-in">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="page-title"><i class="fas fa-cogs me-3"></i>Gestion des Services</h1>
                    <p class="page-subtitle">Gérez vos services avec style et efficacité</p>
                </div>
                <div class="col-md-4 text-end">
                    <!-- <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-back btn-modern me-3">
                         <i class="fas fa-arrow-left"></i>Retour au tableau de bord
                    </a>-->
                    <a href="<?php echo e(route('admin.services.create')); ?>" class="btn btn-add btn-modern pulse">
                        <i class="fas fa-plus"></i>Nouveau Service
                    </a>
                </div>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="search-section fade-in">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" class="form-control" placeholder="Rechercher un service..." id="searchInput">
            </div>
        </div>

        <!-- Services Table -->
        <?php if($services->count() > 0): ?>
        <div class="services-section fade-in">
            <div class="table-responsive">
                <table class="table services-table" id="servicesTable">
                    <thead>
                        <tr>
                            <th><i class="fas fa-tag me-2"></i>Nom</th>
                            <th><i class="fas fa-file-text me-2"></i>Description</th>
                            <th><i class="fas fa-code me-2"></i>Technologies</th>
                            <th class="text-center"><i class="fas fa-tools me-2"></i>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="service-row">
                            <td>
                                <div class="fw-bold"><?php echo e($service->name); ?></div>
                            </td>
                            <td>
                                <span class="text-light"><?php echo e(Str::limit($service->description, 60)); ?></span>
                            </td>
                            <td>
                                <?php if($service->technologies): ?>
                                <?php $__currentLoopData = explode(', ', $service->technologies); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tech): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <span class="tech-badge"><?php echo e(trim($tech)); ?></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="<?php echo e(route('admin.services.edit', $service)); ?>" class="btn btn-edit btn-sm me-2">
                                    <i class="fas fa-edit me-1"></i>Modifier
                                </a>
                                <form action="<?php echo e(route('admin.services.destroy', $service)); ?>" method="POST"
                                    style="display:inline-block"
                                    onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce service ?');">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-delete btn-sm">
                                        <i class="fas fa-trash me-1"></i>Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php else: ?>
        <!-- Empty State -->
        <div class="empty-state fade-in">
            <i class="fas fa-inbox"></i>
            <h3>Aucun service trouvé</h3>
            <p>Commencez par ajouter votre premier service</p>
            <a href="<?php echo e(route('admin.services.create')); ?>" class="btn btn-add btn-modern">
                <i class="fas fa-plus"></i>Ajouter un service
            </a>
        </div>
        <?php endif; ?>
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

    document.addEventListener('DOMContentLoaded', function() {
        // Fonction de recherche en temps réel
        const searchInput = document.getElementById('searchInput');
        const serviceRows = document.querySelectorAll('.service-row');

        if (searchInput && serviceRows.length > 0) {
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                let visibleRows = 0;

                serviceRows.forEach(row => {
                    const name = row.cells[0].textContent.toLowerCase();
                    const description = row.cells[1].textContent.toLowerCase();
                    const technologies = row.cells[2].textContent.toLowerCase();

                    if (name.includes(searchTerm) || description.includes(searchTerm) ||
                        technologies.includes(searchTerm)) {
                        row.style.display = '';
                        visibleRows++;
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        }

        // Animation des éléments au chargement
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animation = 'fadeIn 0.8s ease-in';
                }
            });
        });

        document.querySelectorAll('.fade-in').forEach(el => {
            observer.observe(el);
        });

        // Amélioration des confirmations de suppression
        document.querySelectorAll('form[method="POST"]').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                const serviceName = this.closest('tr').querySelector('.fw-bold').textContent;

                if (confirm(
                        `Êtes-vous sûr de vouloir supprimer le service "${serviceName}" ?\n\nCette action est irréversible.`
                    )) {
                    // Animation de suppression
                    const row = this.closest('tr');
                    row.style.transition = 'all 0.5s ease-out';
                    row.style.opacity = '0';
                    row.style.transform = 'translateX(-100%)';

                    setTimeout(() => {
                        this.submit();
                    }, 500);
                }
            });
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
    </script>
</body>

</html><?php /**PATH C:\wamp64\www\calcov1\resources\views\admin\services.blade.php ENDPATH**/ ?>