

<?php $__env->startSection('title', 'Ajouter un projet'); ?>

<?php $__env->startSection('content'); ?>
<style>
    :root {
        --primary-gradient: linear-gradient(135deg,rgb(4, 43, 11) 0%,rgb(11, 49, 3) 100%);
        --success-gradient: linear-gradient(135deg,rgb(3, 47, 4) 0%,rgb(78, 80, 79) 100%);
        --tech-gradient: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
        --shadow-light: 0 4px 15px rgba(0, 0, 0, 0.1);
        --shadow-medium: 0 8px 30px rgba(0, 0, 0, 0.15);
        --border-radius: 15px;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .portfolio-page {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        min-height: 100vh;
        padding: 2rem 0;
        margin: -1.5rem -15px -1.5rem -15px;
        font-family: 'Nunito', sans-serif;
    }

    .form-card {
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--shadow-medium);
        border: none;
        overflow: hidden;
        max-width: 700px;
        margin: 0 auto;
    }

    .form-header {
        background: var(--primary-gradient);
        color: white;
        padding: 2rem;
        text-align: center;
        position: relative;
    }

    .form-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="50" cy="10" r="0.5" fill="rgba(255,255,255,0.05)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
        opacity: 0.3;
    }

    .form-header h1 {
        margin: 0;
        font-size: 2.2rem;
        font-weight: 700;
        position: relative;
        z-index: 1;
    }

    .form-header .subtitle {
        margin-top: 0.5rem;
        opacity: 0.9;
        font-size: 1rem;
        position: relative;
        z-index: 1;
    }

    .form-body {
        padding: 2.5rem;
    }

    .form-label {
        font-weight: 600;
        color: #495057;
        margin-bottom: 0.8rem;
        display: flex;
        align-items: center;
        font-size: 1rem;
    }

    .form-label i {
        margin-right: 0.5rem;
        color: #667eea;
    }

    .form-label.tech-label i {
        color: #ff6b6b;
    }

    .form-control {
        border: 2px solid #e9ecef;
        border-radius: 12px;
        padding: 1rem 1.2rem;
        font-size: 1rem;
        transition: var(--transition);
        background: rgba(255, 255, 255, 0.9);
        font-family: 'Nunito', sans-serif;
    }

    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        background: white;
        transform: translateY(-2px);
    }

    .form-control:hover {
        border-color: #667eea;
        transform: translateY(-1px);
    }

    .form-control#technologies:focus {
        border-color: #ff6b6b;
        box-shadow: 0 0 0 0.2rem rgba(255, 107, 107, 0.25);
    }

    .form-control#technologies:hover {
        border-color: #ff6b6b;
    }

    .btn-success {
        background: var(--success-gradient) !important;
        border: none !important;
        color: white;
        padding: 1rem 2.5rem;
        border-radius: 12px;
        font-size: 1.1rem;
        font-weight: 600;
        transition: var(--transition);
        box-shadow: var(--shadow-light);
        position: relative;
        overflow: hidden;
        width: 100%;
    }

    .btn-success::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }

    .btn-success:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-medium);
        background: var(--success-gradient) !important;
    }

    .btn-success:hover::before {
        left: 100%;
    }

    .btn-success:active {
        transform: translateY(-1px);
    }

    .mb-3 {
        margin-bottom: 2rem !important;
        position: relative;
    }

    /* Animation d'entrée */
    .form-card {
        animation: slideInUp 0.6s ease-out;
    }

    @keyframes  slideInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .portfolio-page {
            padding: 1rem 0;
        }
        
        .form-card {
            margin: 1rem;
            border-radius: 12px;
        }
        
        .form-header h1 {
            font-size: 1.8rem;
        }
        
        .form-body {
            padding: 1.5rem;
        }
    }

    /* Compteurs de caractères */
    .char-counter {
        position: absolute;
        bottom: -1.5rem;
        right: 0;
        font-size: 0.8rem;
        color: #6c757d;
        transition: var(--transition);
    }

    .char-counter.warn {
        color: #ffc107;
    }

    .char-counter.danger {
        color: #dc3545;
    }

    /* Loading state pour le bouton */
    .btn-loading {
        pointer-events: none;
        opacity: 0.8;
    }

    .btn-loading .spinner {
        display: inline-block;
        margin-right: 0.5rem;
    }

    /* Suggestions pour les technologies */
    .tech-suggestions {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: white;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        box-shadow: var(--shadow-light);
        z-index: 1000;
        max-height: 200px;
        overflow-y: auto;
        display: none;
    }

    .tech-suggestion {
        padding: 0.5rem 1rem;
        cursor: pointer;
        transition: var(--transition);
        border-bottom: 1px solid #f8f9fa;
    }

    .tech-suggestion:hover {
        background: #f8f9fa;
        color: #667eea;
    }

    .tech-suggestion:last-child {
        border-bottom: none;
    }

    /* Tags pour les technologies */
    .tech-tags {
        margin-top: 0.5rem;
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .tech-tag {
        background: var(--tech-gradient);
        color: white;
        padding: 0.3rem 0.8rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        animation: fadeInScale 0.3s ease-out;
    }

    .tech-tag .remove-tag {
        cursor: pointer;
        font-weight: bold;
        opacity: 0.8;
        transition: opacity 0.2s;
    }

    .tech-tag .remove-tag:hover {
        opacity: 1;
    }

    @keyframes  fadeInScale {
        from {
            opacity: 0;
            transform: scale(0.8);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    /* Style spécial pour le champ technologies */
    .tech-input-group {
        position: relative;
    }

    .tech-hint {
        font-size: 0.8rem;
        color: #6c757d;
        margin-top: 0.3rem;
        font-style: italic;
    }
</style>

<!-- Inclure Font Awesome pour les icônes -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<div class="portfolio-page">
    <div class="container">
        <div class="form-card">
            <div class="form-header">
                <h1><i class="fas fa-folder-plus me-3"></i>Ajouter un projet</h1>
                <p class="subtitle">Ajoutez un nouveau projet à votre portfolio</p>
            </div>
            
            <div class="form-body">
                <form action="<?php echo e(route('admin.portfolio.store')); ?>" method="POST" id="portfolioForm">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label for="title" class="form-label">
                            <i class="fas fa-heading"></i>Titre
                        </label>
                        <input type="text" name="title" id="title" class="form-control" required>
                        <div class="char-counter" id="titleCounter">0/100</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">
                            <i class="fas fa-align-left"></i>Description
                        </label>
                        <textarea name="description" id="description" class="form-control" rows="4" required></textarea>
                        <div class="char-counter" id="descCounter">0/500</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="technologies" class="form-label tech-label">
                            <i class="fas fa-code"></i>Technologies utilisées
                        </label>
                        <div class="tech-input-group">
                            <input type="text" name="technologies" id="technologies" class="form-control" required 
                                   placeholder="Ex: PHP, Laravel, JavaScript, Vue.js...">
                            <div class="tech-suggestions" id="techSuggestions"></div>
                        </div>
                        <div class="tech-hint">
                            <i class="fas fa-lightbulb me-1"></i>Séparez les technologies par des virgules
                        </div>
                        <div class="tech-tags" id="techTags"></div>
                        <div class="char-counter" id="techCounter">0/200</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="team_member_id" class="form-label">
                            <i class="fas fa-user"></i>Membre responsable
                        </label>
                        <select name="team_member_id" id="team_member_id" class="form-control">
                            <option value="">-- Aucun --</option>
                            <?php $__currentLoopData = $teamMembers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($member->id); ?>"><?php echo e($member->name); ?> (<?php echo e($member->role); ?>)</option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-success" id="submitBtn">
                        <span class="btn-text">
                            <i class="fas fa-save me-2"></i>Enregistrer
                        </span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const titleInput = document.getElementById('title');
    const descInput = document.getElementById('description');
    const techInput = document.getElementById('technologies');
    const titleCounter = document.getElementById('titleCounter');
    const descCounter = document.getElementById('descCounter');
    const techCounter = document.getElementById('techCounter');
    const form = document.getElementById('portfolioForm');
    const submitBtn = document.getElementById('submitBtn');
    const techSuggestions = document.getElementById('techSuggestions');
    const techTags = document.getElementById('techTags');

    // Suggestions de technologies populaires
    const popularTechs = [
        'PHP', 'Laravel', 'JavaScript', 'Vue.js', 'React', 'Node.js', 'Python', 'Django',
        'HTML', 'CSS', 'Bootstrap', 'Tailwind CSS', 'MySQL', 'PostgreSQL', 'MongoDB',
        'Git', 'Docker', 'AWS', 'Firebase', 'TypeScript', 'Angular', 'Express.js',
        'Java', 'Spring Boot', 'C#', '.NET', 'Ruby', 'Rails', 'Flutter', 'React Native'
    ];

    // Character counters
    function updateCharCounter(input, counter, maxLength) {
        const currentLength = input.value.length;
        counter.textContent = `${currentLength}/${maxLength}`;
        
        counter.classList.remove('warn', 'danger');
        if (currentLength > maxLength * 0.8) {
            counter.classList.add('warn');
        }
        if (currentLength > maxLength * 0.95) {
            counter.classList.add('danger');
        }
    }

    // Afficher les suggestions de technologies
    function showTechSuggestions(query) {
        const filtered = popularTechs.filter(tech => 
            tech.toLowerCase().includes(query.toLowerCase()) && 
            !techInput.value.toLowerCase().includes(tech.toLowerCase())
        );

        if (filtered.length > 0 && query.length > 0) {
            techSuggestions.innerHTML = filtered.slice(0, 8).map(tech => 
                `<div class="tech-suggestion" data-tech="${tech}">${tech}</div>`
            ).join('');
            techSuggestions.style.display = 'block';
        } else {
            techSuggestions.style.display = 'none';
        }
    }

    // Créer les tags visuels des technologies
    function createTechTags() {
        const technologies = techInput.value.split(',').map(tech => tech.trim()).filter(tech => tech);
        techTags.innerHTML = technologies.map(tech => 
            `<span class="tech-tag">
                ${tech}
                <span class="remove-tag" data-tech="${tech}">×</span>
            </span>`
        ).join('');
    }

    // Event listeners pour les compteurs
    if (titleInput) {
        titleInput.addEventListener('input', function() {
            updateCharCounter(this, titleCounter, 100);
        });
    }

    if (descInput) {
        descInput.addEventListener('input', function() {
            updateCharCounter(this, descCounter, 500);
        });
    }

    if (techInput) {
        techInput.addEventListener('input', function() {
            updateCharCounter(this, techCounter, 200);
            createTechTags();
            
            // Afficher suggestions basées sur la dernière technologie tapée
            const lastTech = this.value.split(',').pop().trim();
            showTechSuggestions(lastTech);
        });

        techInput.addEventListener('blur', function() {
            // Masquer les suggestions après un délai pour permettre le clic
            setTimeout(() => {
                techSuggestions.style.display = 'none';
            }, 200);
        });

        techInput.addEventListener('focus', function() {
            const lastTech = this.value.split(',').pop().trim();
            showTechSuggestions(lastTech);
        });
    }

    // Gérer les clics sur les suggestions
    techSuggestions.addEventListener('click', function(e) {
        if (e.target.classList.contains('tech-suggestion')) {
            const selectedTech = e.target.dataset.tech;
            const currentValue = techInput.value.trim();
            const technologies = currentValue.split(',').map(tech => tech.trim());
            
            // Remplacer la dernière technologie partielle ou ajouter
            if (technologies[technologies.length - 1] === '') {
                technologies[technologies.length - 1] = selectedTech;
            } else {
                technologies[technologies.length - 1] = selectedTech;
            }
            
            techInput.value = technologies.join(', ') + ', ';
            techInput.focus();
            techSuggestions.style.display = 'none';
            updateCharCounter(techInput, techCounter, 200);
            createTechTags();
        }
    });

    // Gérer la suppression des tags
    techTags.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-tag')) {
            const techToRemove = e.target.dataset.tech;
            const technologies = techInput.value.split(',').map(tech => tech.trim());
            const filtered = technologies.filter(tech => tech !== techToRemove);
            techInput.value = filtered.join(', ');
            updateCharCounter(techInput, techCounter, 200);
            createTechTags();
        }
    });

    // Animation de soumission
    if (form) {
        form.addEventListener('submit', function(e) {
            submitBtn.classList.add('btn-loading');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin spinner"></i>Enregistrement...';
        });
    }

    // Effets hover sur les form-controls
    document.querySelectorAll('.form-control').forEach(control => {
        control.addEventListener('mouseenter', function() {
            if (!this.matches(':focus')) {
                this.style.transform = 'translateY(-1px)';
            }
        });
        
        control.addEventListener('mouseleave', function() {
            if (!this.matches(':focus')) {
                this.style.transform = 'translateY(0)';
            }
        });
    });
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\wamp64\www\calcov1\resources\views\admin\portfolio\create.blade.php ENDPATH**/ ?>