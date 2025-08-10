<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion de l'équipe</title>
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

    /* Header de la page équipe */
    .team-header {
        text-align: center;
        margin-bottom: 3rem;
        padding: 3rem 0;
    }

    .team-title {
        font-family: 'Orbitron', monospace;
        font-size: 3.5rem;
        font-weight: 900;
        color: var(--white);
        margin-bottom: 1rem;
        position: relative;
        animation: titleFloat 6s ease-in-out infinite;
        text-shadow: 0 0 20px rgba(255, 255, 255, 0.3);
    }

    @keyframes  titleFloat {

        0%,
        100% {
            transform: translateY(0px);
        }

        50% {
            transform: translateY(-10px);
        }
    }

    .team-subtitle {
        font-size: 1.1rem;
        color: var(--white);
        font-weight: 400;
        margin-bottom: 2rem;
    }

    /* Boutons d'action dans le header */
    .header-actions {
        display: flex;
        justify-content: center;
        gap: 1.5rem;
        margin-top: 2rem;
    }

    .btn-back,
    .add-member-btn {
        padding: 0.8rem 2rem;
        border-radius: 25px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: var(--transition-all);
        position: relative;
        overflow: hidden;
        text-decoration: none;
        border: none;
        cursor: pointer;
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
        box-shadow: 0 8px 25px rgba(255, 255, 255, 0.2);
        color: var(--white) !important;
    }

    .add-member-btn {
        background: linear-gradient(45deg, #28a745, #20c997);
        color: var(--white) !important;
        box-shadow: 0 8px 25px rgba(40, 167, 69, 0.3);
    }

    .add-member-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(40, 167, 69, 0.4);
        background: linear-gradient(45deg, #218838, #1ea08a);
        color: var(--white) !important;
    }

    /* Container du tableau avec glassmorphism */
    .team-table-container {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border);
        border-radius: var(--border-radius);
        padding: 0;
        margin-bottom: 3rem;
        overflow: hidden;
        box-shadow: var(--shadow-elevated);
    }

    .team-table {
        margin-bottom: 0;
        border: none;
        color: var(--white);
    }

    .team-table thead th {
        background: rgba(255, 255, 255, 0.1);
        border: none;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 0.9rem;
        color: var(--white);
        padding: 1.5rem 1rem;
        border-bottom: 1px solid var(--glass-border);
    }

    .team-table tbody td {
        border: none;
        padding: 1.5rem 1rem;
        vertical-align: middle;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        transition: var(--transition-all);
        color: var(--white);
    }

    .team-table tbody tr {
        transition: var(--transition-all);
    }

    .team-table tbody tr:hover {
        background: rgba(255, 255, 255, 0.1);
        transform: translateY(-2px);
    }

    .member-name {
        font-weight: 600;
        color: black;
        font-size: 1.1rem;
    }

    .member-role {
        background: linear-gradient(45deg, #17a2b8, #138496);
        color: white;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
        display: inline-block;
        box-shadow: 0 3px 10px rgba(23, 162, 184, 0.3);
    }

    .member-expertise {
        color: black;
        font-size: 0.95rem;
        line-height: 1.5;
    }

    .action-buttons {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .btn-edit,
    .btn-delete {
        border: none;
        padding: 8px 16px;
        border-radius: 25px;
        font-size: 0.85rem;
        font-weight: 500;
        transition: var(--transition-all);
        text-decoration: none;
        cursor: pointer;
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
        background: linear-gradient(45deg, #dc3545, #c82333);
        color: var(--white) !important;
        box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
    }

    .btn-delete:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(220, 53, 69, 0.4);
        background: linear-gradient(45deg, #c82333, #a71e2a);
    }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: var(--white);
    }

    .empty-state-icon {
        font-size: 4rem;
        margin-bottom: 1.5rem;
        opacity: 0.7;
    }

    .empty-state-title {
        font-family: 'Orbitron', monospace;
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 1rem;
    }

    .empty-state-text {
        font-size: 1.1rem;
        color: var(--light-white);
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

    /* Animation d'entrée */
    .fade-in {
        opacity: 0;
        transform: translateY(30px);
        animation: fadeIn 0.8s ease forwards;
    }

    @keyframes  fadeIn {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .team-table tbody tr {
        opacity: 0;
        animation: fadeInUp 0.6s ease forwards;
    }

    @keyframes  fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .team-table tbody tr:nth-child(1) {
        animation-delay: 0.1s;
    }

    .team-table tbody tr:nth-child(2) {
        animation-delay: 0.2s;
    }

    .team-table tbody tr:nth-child(3) {
        animation-delay: 0.3s;
    }

    .team-table tbody tr:nth-child(4) {
        animation-delay: 0.4s;
    }

    .team-table tbody tr:nth-child(5) {
        animation-delay: 0.5s;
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

        .team-title {
            font-size: 2.5rem;
        }

        .header-actions {
            flex-direction: column;
            align-items: center;
        }

        .action-buttons {
            flex-direction: column;
            gap: 5px;
        }

        .team-table thead th,
        .team-table tbody td {
            padding: 12px 8px;
            font-size: 0.9rem;
        }

        .menu-toggle {
            display: block;
        }

        .sidebar-overlay.show {
            display: block;
        }
    }

    @media (max-width: 480px) {
        .team-title {
            font-size: 2rem;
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
            <li><a href="<?php echo e(route('admin.services')); ?>"><i class="fas fa-cogs"></i> Services</a></li>
            <li><a href="<?php echo e(route('admin.portfolio')); ?>"><i class="fas fa-briefcase"></i> Portfolio</a>
            </li>
            <li><a href="<?php echo e(route('admin.team')); ?>" class="active"><i class="fas fa-users"></i> Équipe</a></li>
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
        <div class="team-header fade-in">
            <h1 class="team-title">
                <i class="fas fa-users me-3"></i>
                GESTION DE L'ÉQUIPE
            </h1>
            <p class="team-subtitle">🚀 Gestion des membres de l'équipe et leurs compétences</p>

            <div class="header-actions">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn-back">
                    <i class="fas fa-arrow-left me-2"></i>Retour au tableau de bord
                </a>
                <a href="<?php echo e(route('admin.team.create')); ?>" class="add-member-btn">
                    <i class="fas fa-user-plus me-2"></i>Ajouter un membre
                </a>
            </div>
        </div>

        <div class="team-table-container fade-in">
            <table class="table team-table">
                <thead>
                    <tr>
                        <th><i class="fas fa-user me-2"></i>Nom</th>
                        <th><i class="fas fa-id-badge me-2"></i>Rôle</th>
                        <th><i class="fas fa-star me-2"></i>Expertise</th>
                        <th><i class="fas fa-cogs me-2"></i>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $teamMembers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td>
                            <?php if($member->image): ?>
                                <img src="<?php echo e(asset('storage/' . $member->image)); ?>" alt="Photo de <?php echo e($member->name); ?>" style="width:40px;height:40px;border-radius:50%;object-fit:cover;margin-right:8px;vertical-align:middle;">
                            <?php endif; ?>
                            <span class="member-name"><?php echo e($member->name); ?></span>
                        </td>
                        <td>
                            <span class="member-role"><?php echo e($member->role); ?></span>
                        </td>
                        <td>
                            <div class="member-expertise"><?php echo e(Str::limit($member->bio, 60)); ?></div>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="<?php echo e(route('admin.team.edit', $member)); ?>"
                                    class="btn btn-primary btn-sm btn-edit">
                                    <i class="fas fa-edit me-1"></i>
                                    Modifier
                                </a>
                                <form action="<?php echo e(route('admin.team.destroy', $member)); ?>" method="POST"
                                    style="display:inline-block;"
                                    onsubmit="return confirmDelete(event, '<?php echo e($member->name); ?>');">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-danger btn-sm btn-delete">
                                        <i class="fas fa-trash me-1"></i>
                                        Supprimer
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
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

    function confirmDelete(event, memberName) {
        event.preventDefault();

        // Animation du bouton avant la confirmation
        const button = event.target;
        button.style.transform = 'scale(0.95)';

        setTimeout(() => {
            button.style.transform = 'scale(1)';

            // Boîte de dialogue personnalisée avec SweetAlert si disponible, sinon confirmation native
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Confirmer la suppression',
                    text: `Êtes-vous sûr de vouloir supprimer le membre "${memberName}" ?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Oui, supprimer',
                    cancelButtonText: 'Annuler',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Animation de suppression
                        const row = button.closest('tr');
                        row.style.transition = 'all 0.3s ease';
                        row.style.opacity = '0';
                        row.style.transform = 'translateX(-100px)';

                        setTimeout(() => {
                            event.target.closest('form').submit();
                        }, 300);
                    }
                });
            } else {
                // Fallback vers la confirmation native
                if (confirm(`Êtes-vous sûr de vouloir supprimer le membre "${memberName}" ?`)) {
                    const row = button.closest('tr');
                    row.style.transition = 'all 0.3s ease';
                    row.style.opacity = '0';
                    row.style.transform = 'translateX(-100px)';

                    setTimeout(() => {
                        event.target.closest('form').submit();
                    }, 300);
                }
            }
        }, 100);

        return false;
    }

    // Initialisation
    document.addEventListener('DOMContentLoaded', function() {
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

    // Effet parallaxe léger
    document.addEventListener('mousemove', function(e) {
        const container = document.querySelector('.team-table-container');
        if (container) {
            const centerX = window.innerWidth / 2;
            const centerY = window.innerHeight / 2;

            const mouseX = (e.clientX - centerX) / centerX;
            const mouseY = (e.clientY - centerY) / centerY;

            const intensity = 2;
            const rotateX = mouseY * intensity;
            const rotateY = mouseX * intensity;

            container.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
        }
    });
    </script>
</body>

</html><?php /**PATH C:\wamp64\www\calcov1\resources\views\admin\team.blade.php ENDPATH**/ ?>