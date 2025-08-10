<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Messages reçus - CALCO</title>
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

    /* Header du dashboard avec animation */
    .dashboard-header {
        text-align: center;
        margin-bottom: 3rem;
        padding: 2rem 0;
    }

    .dashboard-title {
        font-family: 'Orbitron', monospace;
        font-size: 3rem;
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

    .dashboard-subtitle {
        font-size: 1.25rem;
        color: var(--white);
        font-weight: 400;
        margin-bottom: 1rem;
    }

    .message-count {
        background: rgba(255, 255, 255, 0.2);
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.9rem;
        display: inline-block;
        margin-bottom: 1rem;
    }

    /* Bouton de retour stylisé */
    .btn-back {
        background: rgba(255, 255, 255, 0.15);
        border: 2px solid rgba(255, 255, 255, 0.3);
        color: var(--white) !important;
        backdrop-filter: blur(10px);
        font-size: 0.9rem;
        padding: 0.8rem 1.5rem;
        border-radius: 25px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: var(--transition-all);
        position: relative;
        overflow: hidden;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-back::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.5s;
    }

    .btn-back:hover::before {
        left: 100%;
    }

    .btn-back:hover {
        background: rgba(255, 255, 255, 0.25);
        border-color: rgba(255, 255, 255, 0.5);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(255, 255, 255, 0.3);
        color: var(--white) !important;
        text-decoration: none;
    }

    /* Container des messages avec glassmorphism */
    .messages-container {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border);
        border-radius: var(--border-radius);
        padding: 2rem;
        position: relative;
        overflow: hidden;
        margin-bottom: 2rem;
    }

    .messages-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 1px;
        background: var(--white);
    }

    /* Table des messages */
    .messages-table {
        width: 100%;
        border-collapse: collapse;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    }

    .messages-table thead th {
        background: rgba(255, 255, 255, 0.2);
        color: var(--white);
        padding: 1.5rem 1rem;
        text-align: left;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 0.9rem;
        border-bottom: 2px solid rgba(255, 255, 255, 0.3);
    }

    .messages-table tbody td {
        padding: 1.5rem 1rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        color: var(--white);
        vertical-align: middle;
        transition: var(--transition-all);
    }

    .messages-table tbody tr {
        transition: var(--transition-all);
    }

    .messages-table tbody tr:hover {
        background: rgba(255, 255, 255, 0.1);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(255, 255, 255, 0.2);
    }

    .message-name {
        font-weight: 600;
        color: var(--white);
        font-size: 1.1rem;
        position: relative;
        padding-left: 20px;
    }

    .message-name::before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 8px;
        height: 8px;
        background: #28a745;
        border-radius: 50%;
        box-shadow: 0 0 10px rgba(40, 167, 69, 0.5);
    }

    .message-email {
        color: #00d4ff;
        font-size: 0.9rem;
        text-decoration: none;
        font-weight: 500;
        transition: var(--transition-all);
    }

    .message-email:hover {
        color: #7dd3fc;
        text-decoration: underline;
    }

    .message-phone {
        color: #6c757d;
        font-size: 0.9rem;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .message-phone:hover {
        color: #0056b3;
        text-decoration: underline;
    }


    .message-subject {
        background: linear-gradient(45deg, #ffc107, #fd7e14);
        color: #000;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-block;
        box-shadow: 0 3px 10px rgba(255, 193, 7, 0.3);
    }

    .message-content {
        color: var(--light-white);
        font-size: 0.95rem;
        line-height: 1.5;
        max-width: 300px;
        word-wrap: break-word;
    }

    .message-date {
        color: #00ff88;
        font-size: 0.9rem;
        font-weight: 500;
        background: rgba(0, 255, 136, 0.2);
        padding: 6px 12px;
        border-radius: 15px;
        display: inline-block;
        border: 1px solid rgba(0, 255, 136, 0.3);
    }

    /* Boutons d'action */
    .action-buttons {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .btn-action {
        padding: 8px 12px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        font-size: 0.9rem;
        font-weight: 500;
        transition: var(--transition-all);
        display: inline-flex;
        align-items: center;
        gap: 5px;
        text-decoration: none;
        backdrop-filter: blur(10px);
    }

    .btn-view {
        background: rgba(0, 123, 255, 0.3);
        color: var(--white);
        border: 1px solid rgba(0, 123, 255, 0.5);
    }

    .btn-view:hover {
        background: rgba(0, 123, 255, 0.5);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 123, 255, 0.4);
        color: var(--white);
        text-decoration: none;
    }

    .btn-delete {
        background: rgba(220, 53, 69, 0.3);
        color: var(--white);
        border: 1px solid rgba(220, 53, 69, 0.5);
    }

    .btn-delete:hover {
        background: rgba(220, 53, 69, 0.5);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(220, 53, 69, 0.4);
    }

    /* État vide */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: var(--white);
    }

    .empty-state-icon {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.7;
    }

    .empty-state-title {
        font-family: 'Orbitron', monospace;
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .empty-state-text {
        font-size: 1.1rem;
        opacity: 0.8;
        margin-bottom: 0;
    }

    /* Modals avec glassmorphism */
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        backdrop-filter: blur(10px);
        display: none;
        justify-content: center;
        align-items: center;
        z-index: 2000;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .modal-overlay.show {
        display: flex;
        opacity: 1;
    }

    .modal-content {
        background: rgba(4, 21, 9, 0.95);
        backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border);
        border-radius: var(--border-radius);
        padding: 2rem;
        max-width: 500px;
        width: 90%;
        box-shadow: var(--shadow-elevated);
        transform: scale(0.8);
        transition: transform 0.3s ease;
        color: var(--white);
        position: relative;
    }

    .modal-overlay.show .modal-content {
        transform: scale(1);
    }

    .modal-header {
        text-align: center;
        margin-bottom: 2rem;
    }

    .modal-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
    }

    .modal-title {
        font-family: 'Orbitron', monospace;
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--white);
        margin-bottom: 1rem;
    }

    .modal-text {
        color: var(--light-white);
        font-size: 1rem;
        line-height: 1.6;
    }

    .modal-actions {
        display: flex;
        gap: 1rem;
        justify-content: center;
        margin-top: 2rem;
    }

    .btn-confirm {
        background: rgba(220, 53, 69, 0.3);
        color: var(--white);
        padding: 12px 25px;
        border: 1px solid rgba(220, 53, 69, 0.5);
        border-radius: 25px;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition-all);
        backdrop-filter: blur(10px);
    }

    .btn-confirm:hover {
        background: rgba(220, 53, 69, 0.5);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(220, 53, 69, 0.4);
    }

    .btn-cancel {
        background: rgba(255, 255, 255, 0.1);
        color: var(--white);
        padding: 12px 25px;
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 25px;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition-all);
        backdrop-filter: blur(10px);
    }

    .btn-cancel:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(255, 255, 255, 0.2);
    }

    /* Close button pour les modals */
    .close-btn {
        position: absolute;
        top: 1rem;
        right: 1rem;
        background: none;
        border: none;
        color: var(--white);
        font-size: 1.5rem;
        cursor: pointer;
        transition: var(--transition-all);
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
    }

    .close-btn:hover {
        background: rgba(255, 255, 255, 0.1);
        transform: scale(1.1);
    }

    /* Détails du message dans le modal */
    .message-detail {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .detail-row {
        display: flex;
        margin-bottom: 1rem;
        align-items: center;
    }

    .detail-label {
        font-weight: 600;
        color: var(--white);
        min-width: 100px;
        margin-right: 1rem;
    }

    .detail-value {
        color: var(--light-white);
        flex: 1;
    }

    .detail-value.email {
        color: #00d4ff;
    }

    .detail-value.subject {
        background: linear-gradient(45deg, #ffc107, #fd7e14);
        color: #000;
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-block;
    }

    .detail-value.date {
        color: #00ff88;
    }

    .message-body {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 8px;
        padding: 1rem;
        margin-top: 1rem;
        border-left: 4px solid #00d4ff;
        color: var(--white);
        line-height: 1.6;
        white-space: pre-wrap;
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

        .dashboard-title {
            font-size: 2rem;
        }

        .menu-toggle {
            display: block;
        }

        .messages-table {
            font-size: 0.8rem;
        }

        .messages-table thead th,
        .messages-table tbody td {
            padding: 0.8rem 0.5rem;
        }

        .action-buttons {
            flex-direction: column;
            gap: 4px;
        }

        .btn-action {
            padding: 6px 10px;
            font-size: 0.8rem;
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

    /* Animations */
    .fade-in {
        animation: fadeInUp 0.8s ease;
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

    .message-removing {
        animation: slideOutRight 0.5s ease-in-out forwards;
    }

    @keyframes  slideOutRight {
        0% {
            transform: translateX(0);
            opacity: 1;
        }

        100% {
            transform: translateX(100%);
            opacity: 0;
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
            <li><a href="<?php echo e(route('admin.team')); ?>"><i class="fas fa-users"></i> Équipe</a></li>
            <li><a href="<?php echo e(route('admin.messages')); ?>" class="active"><i class="fas fa-envelope"></i> Messages</a></li>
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
        <div class="dashboard-header fade-in">
            <h1 class="dashboard-title">📬 MESSAGES CENTER</h1>
            <p class="dashboard-subtitle">Interface de gestion des messages de contact</p>
            <?php if(isset($messages) && count($messages) > 0): ?>
            <div class="message-count">
                <i class="fas fa-mail-bulk me-2"></i>
                <?php echo e(count($messages)); ?> message<?php echo e(count($messages) > 1 ? 's' : ''); ?>

                reçu<?php echo e(count($messages) > 1 ? 's' : ''); ?>

            </div>
            <?php endif; ?>
            <div style="margin-top: 1rem;">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn-back">
                    <i class="fas fa-arrow-left"></i>
                    Retour au Dashboard
                </a>
            </div>
        </div>

        <div class="messages-container fade-in">
            <?php if(isset($messages) && count($messages) > 0): ?>
            <table class="messages-table">
                <thead>
                    <tr>
                        <th><i class="fas fa-user me-2"></i>Nom</th>
                        <th><i class="fas fa-at me-2"></i>Email</th>
                        <th><i class="fas fa-phone me-2"></i>Téléphone</th>
                        <th><i class="fas fa-tag me-2"></i>Sujet</th>
                        <th><i class="fas fa-comment me-2"></i>Message</th>
                        <th><i class="fas fa-calendar me-2"></i>Reçu le</th>
                        <th><i class="fas fa-cogs me-2"></i>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr data-message-id="<?php echo e($message->id); ?>">
                        <td>
                            <div class="message-name"><?php echo e($message->name); ?></div>
                        </td>
                        <td>
                            <a href="mailto:<?php echo e($message->email); ?>" class="message-email">
                                <?php echo e($message->email); ?>

                            </a>
                        </td>
                        <td>
                                    <?php if($message->phone): ?>
                                        <a href="tel:<?php echo e($message->phone); ?>" class="message-phone">
                                            <?php echo e($message->phone); ?>

                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">Non renseigné</span>
                                    <?php endif; ?>
                                </td>

                        <td>
                            <span class="message-subject"><?php echo e($message->subject); ?></span>
                        </td>
                        <td>
                            <div class="message-content"><?php echo e(Str::limit($message->content, 80)); ?></div>
                        </td>
                        <td>
                            <span class="message-date"><?php echo e($message->created_at->format('d/m/Y H:i')); ?></span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn-action btn-view"
                                    onclick="viewMessage('<?php echo e($message->id); ?>', '<?php echo e(addslashes($message->name)); ?>', '<?php echo e(addslashes($message->email)); ?>', '<?php echo e(addslashes($message->phone)); ?>', '<?php echo e(addslashes($message->subject)); ?>', '<?php echo e(addslashes($message->content)); ?>', '<?php echo e($message->created_at->format('d/m/Y H:i')); ?>')">
                                    <i class="fas fa-eye"></i>
                                    <span class="d-none d-md-inline">Voir</span>
                                </button>
                                <button class="btn-action btn-delete"
                                    onclick="confirmDelete('<?php echo e($message->id); ?>', '<?php echo e(addslashes($message->name)); ?>')">
                                    <i class="fas fa-trash"></i>
                                    <span class="d-none d-md-inline">Supprimer</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="fas fa-inbox"></i>
                </div>
                <h3 class="empty-state-<h3 class=" empty-state-title">Aucun message reçu</h3>
                <p class="empty-state-text">Vous n'avez pas encore reçu de messages de contact</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <!-- Modal de visualisation -->
    <div class="modal-overlay" id="viewModal">
        <div class="modal-content">
            <button class="close-btn" onclick="closeModal('viewModal')">
                <i class="fas fa-times"></i>
            </button>
            <div class="modal-header">
                <div class="modal-icon">
                    <i class="fas fa-envelope-open" style="color: #00d4ff;"></i>
                </div>
                <h3 class="modal-title">Détails du Message</h3>
            </div>
            <div class="message-detail">
                <div class="detail-row">
                    <span class="detail-label">Nom:</span>
                    <span class="detail-value" id="modalName"></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Email:</span>
                    <span class="detail-value email" id="modalEmail"></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Téléphone:</span>
                    <span class="detail-value" id="modalPhone"></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Sujet:</span>
                    <span class="detail-value subject" id="modalSubject"></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Date:</span>
                    <span class="detail-value date" id="modalDate"></span>
                </div>
                <div class="message-body" id="modalContent"></div>
            </div>
            <div class="modal-actions">
                <button class="btn-cancel" onclick="closeModal('viewModal')">
                    <i class="fas fa-times me-2"></i>
                    Fermer
                </button>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation de suppression -->
    <div class="modal-overlay" id="deleteModal">
        <div class="modal-content">
            <button class="close-btn" onclick="closeModal('deleteModal')">
                <i class="fas fa-times"></i>
            </button>
            <div class="modal-header">
                <div class="modal-icon">
                    <i class="fas fa-exclamation-triangle" style="color: #dc3545;"></i>
                </div>
                <h3 class="modal-title">Confirmer la suppression</h3>
                <p class="modal-text">
                    Êtes-vous sûr de vouloir supprimer le message de <strong id="deleteName"></strong> ?
                    Cette action est irréversible.
                </p>
            </div>
            <div class="modal-actions">
                <button class="btn-confirm" onclick="deleteMessage()">
                    <i class="fas fa-trash me-2"></i>
                    Supprimer
                </button>
                <button class="btn-cancel" onclick="closeModal('deleteModal')">
                    <i class="fas fa-times me-2"></i>
                    Annuler
                </button>
            </div>
        </div>
    </div>

    <script>
    let currentMessageId = null;
    let sidebarOpen = false;

    // Fonction pour basculer la sidebar mobile
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.querySelector('.sidebar-overlay');

        sidebarOpen = !sidebarOpen;

        if (sidebarOpen) {
            sidebar.classList.add('show');
            overlay.classList.add('show');
        } else {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        }
    }

    // Fonction pour afficher un message
    function viewMessage(id, name, email, phone, subject, content, date) {
        document.getElementById('modalName').textContent = name;
        document.getElementById('modalEmail').textContent = email;
        document.getElementById('modalPhone').textContent = phone ? phone : 'Non renseigné';
        document.getElementById('modalSubject').textContent = subject;
        document.getElementById('modalContent').textContent = content;
        document.getElementById('modalDate').textContent = date;

        showModal('viewModal');
    }

    // Fonction pour confirmer la suppression
    function confirmDelete(id, name) {
        currentMessageId = id;
        document.getElementById('deleteName').textContent = name;
        showModal('deleteModal');
    }

    // Fonction pour supprimer un message
    function deleteMessage() {
        if (!currentMessageId) return;

        const row = document.querySelector(`tr[data-message-id="${currentMessageId}"]`);
        if (row) {
            row.classList.add('message-removing');
            setTimeout(() => {
                row.remove();
                updateMessageCount();
                showNotification('Message supprimé avec succès!', 'success');
            }, 500);
        }

        closeModal('deleteModal');
        currentMessageId = null;
    }

    // Fonction pour afficher un modal
    function showModal(modalId) {
        const modal = document.getElementById(modalId);
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    // Fonction pour fermer un modal
    function closeModal(modalId) {
        const modal = document.getElementById(modalId);
        modal.classList.remove('show');
        document.body.style.overflow = '';
    }

    // Fonction pour mettre à jour le compteur de messages
    function updateMessageCount() {
        const tableBody = document.querySelector('.messages-table tbody');
        const messageCount = document.querySelector('.message-count');
        const messagesContainer = document.querySelector('.messages-container');

        if (tableBody && tableBody.children.length === 0) {
            messagesContainer.innerHTML = `
                    <div class="empty-state">
                        <div class="empty-state-icon">
                            <i class="fas fa-inbox"></i>
                        </div>
                        <h3 class="empty-state-title">Aucun message reçu</h3>
                        <p class="empty-state-text">Vous n'avez pas encore reçu de messages de contact</p>
                    </div>
                `;
            if (messageCount) {
                messageCount.style.display = 'none';
            }
        } else if (messageCount && tableBody) {
            const count = tableBody.children.length;
            messageCount.innerHTML = `
                    <i class="fas fa-mail-bulk me-2"></i>
                    ${count} message${count > 1 ? 's' : ''} reçu${count > 1 ? 's' : ''}
                `;
        }
    }

    // Fonction pour afficher une notification
    function showNotification(message, type = 'success') {
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: ${type === 'success' ? 'rgba(40, 167, 69, 0.9)' : 'rgba(220, 53, 69, 0.9)'};
                color: white;
                padding: 1rem 1.5rem;
                border-radius: 12px;
                box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.2);
                z-index: 3000;
                font-weight: 500;
                opacity: 0;
                transform: translateX(100%);
                transition: all 0.3s ease;
            `;

        notification.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check' : 'exclamation-triangle'} me-2"></i>
                ${message}
            `;

        document.body.appendChild(notification);

        setTimeout(() => {
            notification.style.opacity = '1';
            notification.style.transform = 'translateX(0)';
        }, 100);

        setTimeout(() => {
            notification.style.opacity = '0';
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => {
                document.body.removeChild(notification);
            }, 300);
        }, 3000);
    }

    // Fermer les modals en cliquant à l'extérieur
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('modal-overlay')) {
            closeModal(e.target.id);
        }
    });

    // Gestion des touches clavier
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const openModal = document.querySelector('.modal-overlay.show');
            if (openModal) {
                closeModal(openModal.id);
            }
        }
    });

    // Animation d'entrée pour les lignes de tableau
    document.addEventListener('DOMContentLoaded', function() {
        const rows = document.querySelectorAll('.messages-table tbody tr');
        rows.forEach((row, index) => {
            row.style.animationDelay = `${index * 0.1}s`;
            row.classList.add('fade-in');
        });
    });
    </script>
</body>

</html><?php /**PATH C:\wamp64\www\calcov1\resources\views\admin\messages.blade.php ENDPATH**/ ?>