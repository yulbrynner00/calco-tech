

<?php $__env->startSection('title', 'Modifier un membre de l\'équipe'); ?>

<?php $__env->startSection('content'); ?>
<style>
    :root {
        --primary-gradient: linear-gradient(135deg,rgb(2, 55, 20) 0%,rgb(4, 53, 22) 100%);
        --success-gradient: linear-gradient(135deg,rgb(5, 52, 17) 0%,rgb(106, 113, 108) 100%);
        --team-gradient: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
        --shadow-light: 0 4px 15px rgba(0, 0, 0, 0.1);
        --shadow-medium: 0 8px 30px rgba(0, 0, 0, 0.15);
        --border-radius: 15px;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .team-page {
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

    .form-label.role-label i {
        color: #ff6b6b;
    }

    .form-label.photo-label i {
        color: #4e9f3d;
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

    .form-control#role:focus {
        border-color: #ff6b6b;
        box-shadow: 0 0 0 0.2rem rgba(255, 107, 107, 0.25);
    }

    .form-control#role:hover {
        border-color: #ff6b6b;
    }

    .form-control#photo:focus {
        border-color: #4e9f3d;
        box-shadow: 0 0 0 0.2rem rgba(78, 159, 61, 0.25);
    }

    .form-control#photo:hover {
        border-color: #4e9f3d;
    }

    .btn-primary {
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

    .btn-primary::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-medium);
        background: var(--success-gradient) !important;
    }

    .btn-primary:hover::before {
        left: 100%;
    }

    .btn-primary:active {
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
        .team-page {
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

    /* Suggestions pour les rôles */
    .role-suggestions {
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

    .role-suggestion {
        padding: 0.5rem 1rem;
        cursor: pointer;
        transition: var(--transition);
        border-bottom: 1px solid #f8f9fa;
    }

    .role-suggestion:hover {
        background: #f8f9fa;
        color: #667eea;
    }

    .role-suggestion:last-child {
        border-bottom: none;
    }

    /* Style spécial pour les champs */
    .role-input-group {
        position: relative;
    }

    .role-hint {
        font-size: 0.8rem;
        color: #6c757d;
        margin-top: 0.3rem;
        font-style: italic;
    }

    /* Indicateurs visuels */
    .form-control.valid {
        border-color: #28a745;
        background-image: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="%2328a745"><path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/></svg>');
        background-repeat: no-repeat;
        background-position: right 12px center;
        background-size: 16px;
        padding-right: 40px;
    }

    /* Animations micro-interactions */
    .form-control:focus + .char-counter {
        color: #667eea;
        font-weight: 600;
    }

    .form-control#role:focus + .char-counter {
        color: #ff6b6b;
    }

    .form-control#photo:focus + .char-counter {
        color: #4e9f3d;
    }

    /* Style pour les messages d'erreur */
    .error-message {
        color: #dc3545;
        font-size: 0.85rem;
        margin-top: 0.3rem;
        animation: fadeIn 0.3s ease-out;
    }

    @keyframes  fadeIn {
        from { opacity: 0; transform: translateY(-5px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Aperçu de la photo */
    .photo-preview {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        margin: 1rem 0;
        border: 3px solid #e9ecef;
        display: none;
    }

    .photo-preview.visible {
        display: block;
        animation: fadeInScale 0.5s ease-out;
    }

    @keyframes  fadeInScale {
        from { opacity: 0; transform: scale(0.8); }
        to { opacity: 1; transform: scale(1); }
    }
</style>

<!-- Inclure Font Awesome pour les icônes -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<div class="team-page">
    <div class="container">
        <div class="form-card">
            <div class="form-header">
                <h1><i class="fas fa-user-edit me-3"></i>Modifier un membre de l'équipe</h1>
                <p class="subtitle">Mettez à jour les informations de <?php echo e($member->name); ?></p>
            </div>
            
            <div class="form-body">
                <form action="<?php echo e(route('admin.team.update', $member->id)); ?>" method="POST" id="teamForm" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    <div class="mb-3">
                        <label for="name" class="form-label">
                            <i class="fas fa-user"></i>Nom complet
                        </label>
                        <input type="text" name="name" id="name" class="form-control" required 
                               value="<?php echo e(old('name', $member->name)); ?>" placeholder="Ex: Marie Dubois">
                        <div class="char-counter" id="nameCounter"><?php echo e(strlen($member->name)); ?>/80</div>
                        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error-message"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    
                    <div class="mb-3">
                        <label for="role" class="form-label role-label">
                            <i class="fas fa-briefcase"></i>Rôle
                        </label>
                        <div class="role-input-group">
                            <input type="text" name="role" id="role" class="form-control" required 
                                   value="<?php echo e(old('role', $member->role)); ?>" placeholder="Ex: Développeur Full-Stack">
                            <div class="role-suggestions" id="roleSuggestions"></div>
                        </div>
                        <div class="role-hint">
                            <i class="fas fa-lightbulb me-1"></i>Spécifiez le poste occupé dans l'équipe
                        </div>
                        <div class="char-counter" id="roleCounter"><?php echo e(strlen($member->role)); ?>/60</div>
                        <?php $__errorArgs = ['role'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error-message"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    
                    <div class="mb-3">
                        <label for="bio" class="form-label expertise-label">
                            <i class="fas fa-star"></i>Expertise
                        </label>
                        <textarea name="bio" id="bio" class="form-control" rows="4" required 
                                  placeholder="Décrivez les compétences principales et l'expérience du membre..."><?php echo e(old('bio', $member->bio)); ?></textarea>
                        <div class="role-hint">
                            <i class="fas fa-info-circle me-1"></i>Détaillez les compétences techniques et soft skills
                        </div>
                        <div class="char-counter" id="bioCounter"><?php echo e(strlen($member->bio)); ?>/300</div>
                        <?php $__errorArgs = ['bio'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error-message"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label photo-label">
                            <i class="fas fa-camera"></i>Photo (upload)
                        </label>
                        <input type="file" name="image" id="image" class="form-control" accept="image/*">
                        <div class="role-hint">
                            <i class="fas fa-info-circle me-1"></i>Choisissez une photo à uploader (jpg, png, ...). Laisser vide pour garder l'actuelle.
                        </div>
                        <?php if($member->image): ?>
                            <img src="<?php echo e(asset('storage/' . $member->image)); ?>" alt="Photo actuelle" class="photo-preview visible" id="photoPreview" style="max-width:120px;max-height:120px;">
                        <?php else: ?>
                            <img src="" alt="Aperçu de la photo" class="photo-preview" id="photoPreview" style="max-width:120px;max-height:120px;">
                        <?php endif; ?>
                        <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error-message"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        <span class="btn-text">
                            <i class="fas fa-save me-2"></i>Mettre à jour
                        </span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const nameInput = document.getElementById('name');
    const roleInput = document.getElementById('role');
    const imageInput = document.getElementById('image');
    const nameCounter = document.getElementById('nameCounter');
    const roleCounter = document.getElementById('roleCounter');
    const form = document.getElementById('teamForm');
    const submitBtn = document.getElementById('submitBtn');
    const roleSuggestions = document.getElementById('roleSuggestions');
    const photoPreview = document.getElementById('photoPreview');

    // Suggestions de rôles populaires
    const popularRoles = [
        'Développeur Full-Stack',
        'Développeur Frontend',
        'Développeur Backend',
        'Designer UI/UX',
        'Chef de projet',
        'Développeur Mobile',
        'DevOps Engineer',
        'Data Scientist',
        'Product Manager',
        'Scrum Master',
        'Architecte logiciel',
        'Développeur Laravel',
        'Développeur React',
        'Développeur Vue.js',
        'Développeur Angular',
        'Administrateur système',
        'Analyste business',
        'Testeur QA',
        'Consultant technique',
        'Lead Developer'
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

        // Ajouter classe valid si le champ est rempli correctement
        if (currentLength > 0 && currentLength <= maxLength) {
            input.classList.add('valid');
        } else {
            input.classList.remove('valid');
        }
    }

    // Afficher les suggestions de rôles
    function showRoleSuggestions(query) {
        const filtered = popularRoles.filter(role => 
            role.toLowerCase().includes(query.toLowerCase())
        );

        if (filtered.length > 0 && query.length > 1) {
            roleSuggestions.innerHTML = filtered.slice(0, 6).map(role => 
                `<div class="role-suggestion" data-role="${role}">${role}</div>`
            ).join('');
            roleSuggestions.style.display = 'block';
        } else {
            roleSuggestions.style.display = 'none';
        }
    }

    // Mise à jour de l'aperçu de la photo
    function updatePhotoPreview() {
        if (imageInput.files && imageInput.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                photoPreview.src = e.target.result;
                photoPreview.classList.add('visible');
            };
            reader.readAsDataURL(imageInput.files[0]);
        } else {
            photoPreview.classList.remove('visible');
        }
    }

    // Event listeners pour les compteurs
    if (nameInput) {
        nameInput.addEventListener('input', function() {
            updateCharCounter(this, nameCounter, 80);
        });
    }

    if (roleInput) {
        roleInput.addEventListener('input', function() {
            updateCharCounter(this, roleCounter, 60);
            showRoleSuggestions(this.value);
        });

        roleInput.addEventListener('blur', function() {
            setTimeout(() => {
                roleSuggestions.style.display = 'none';
            }, 200);
        });

        roleInput.addEventListener('focus', function() {
            if (this.value.length > 1) {
                showRoleSuggestions(this.value);
            }
        });
    }

    if (imageInput) {
        imageInput.addEventListener('change', updatePhotoPreview);
    }

    // Gérer les clics sur les suggestions de rôles
    roleSuggestions.addEventListener('click', function(e) {
        if (e.target.classList.contains('role-suggestion')) {
            const selectedRole = e.target.dataset.role;
            roleInput.value = selectedRole;
            roleInput.focus();
            roleSuggestions.style.display = 'none';
            updateCharCounter(roleInput, roleCounter, 60);
        }
    });

    // Animation de soumission
    if (form) {
        form.addEventListener('submit', function(e) {
            submitBtn.classList.add('btn-loading');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin spinner"></i>Mise à jour en cours...';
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

    // Validation temps réel
    function validateForm() {
        const isNameValid = nameInput.value.trim().length > 0;
        const isRoleValid = roleInput.value.trim().length > 0;
        
        if (isNameValid && isRoleValid) {
            submitBtn.classList.add('btn-ready');
        } else {
            submitBtn.classList.remove('btn-ready');
        }
    }

    // Ajouter les event listeners pour la validation
    [nameInput, roleInput].forEach(input => {
        if (input) {
            input.addEventListener('input', validateForm);
            input.addEventListener('blur', validateForm);
        }
    });

    // Initialiser les compteurs et la validation
    updateCharCounter(nameInput, nameCounter, 80);
    updateCharCounter(roleInput, roleCounter, 60);
    validateForm();
    updatePhotoPreview();
});
</script>

<style>
/* Style supplémentaire pour le bouton prêt */
.btn-ready {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%) !important;
    box-shadow: 0 4px 20px rgba(40, 167, 69, 0.3) !important;
}

.btn-ready:hover {
    transform: translateY(-4px) !important;
    box-shadow: 0 8px 25px rgba(40, 167, 69, 0.4) !important;
}
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\wamp64\www\calcov1\resources\views\admin\team\edit.blade.php ENDPATH**/ ?>