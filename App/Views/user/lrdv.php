<?php
   $id = $_SESSION['profil']->id_admin;
   $user = $user_model->findell($id);
?>
<div class="col-md-10 px-3">
    <div class="container-fluid my-4">
        <!-- En-tête amélioré -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-gradient-admin shadow-lg border-0">
                    <div class="card-body py-4">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h2 class="text-white mb-1 fw-bold">
                                    <i class="fas fa-calendar-check me-3"></i>Gestion des Rendez-vous
                                </h2>
                                <p class="text-white-50 mb-0">Panel d'administration - Validation des rendez-vous</p>
                            </div>
                            <div class="col-md-4 text-end">
                                <div class="d-flex justify-content-end gap-3">
                                    <span class="badge bg-white text-primary fs-6 p-2">
                                        <i class="fas fa-users me-2"></i>
                                        <?php echo count($user); ?> RDV
                                    </span>
                                    <span class="badge bg-success bg-opacity-25 text-white fs-6 p-2">
                                        <i class="fas fa-user-shield me-2"></i>
                                        Administrateur
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tableau amélioré -->
        <div class="card shadow-lg border-0 rounded-3">
            <div class="card-header bg-white py-3 border-bottom">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h5 class="mb-0 text-dark fw-bold">
                            <i class="fas fa-list-alt me-2 text-primary"></i>Tous les rendez-vous
                        </h5>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex justify-content-end gap-2">
                            <div class="input-group input-group-sm" style="max-width: 300px;">
                                <span class="input-group-text bg-light border-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" id="searchInput" class="form-control border-0 bg-light" placeholder="Rechercher...">
                            </div>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-filter me-2"></i>Filtrer
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#" data-filter="all">Tous</a></li>
                                    <li><a class="dropdown-item" href="#" data-filter="confirmé">Confirmés</a></li>
                                    <li><a class="dropdown-item" href="#" data-filter="en attente">En attente</a></li>
                                    <li><a class="dropdown-item" href="#" data-filter="annulé">Annulés</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table id="exampleTable" class="table table-hover align-middle mb-0">
                        <thead class="bg-dark text-white">
                            <tr>
                                <th class="ps-4 py-3 fw-semibold border-0" style="border-radius: 10px 0 0 0;">
                                    <i class="fas fa-hashtag me-2"></i>ID
                                </th>
                                <th class="py-3 fw-semibold border-0">
                                    <i class="fas fa-calendar me-2"></i>Date
                                </th>
                                <th class="py-3 fw-semibold border-0">
                                    <i class="fas fa-clock me-2"></i>Heure
                                </th>
                                <th class="py-3 fw-semibold border-0">
                                    <i class="fas fa-user-injured me-2"></i>Patient
                                </th>
                                <th class="py-3 fw-semibold border-0">
                                    <i class="fas fa-user-md me-2"></i>Médecin
                                </th>
                                <th class="py-3 fw-semibold border-0">
                                    <i class="fas fa-status me-2"></i>Statut
                                </th>
                                <th class="pe-4 py-3 fw-semibold border-0 text-center" style="border-radius: 0 10px 0 0;">
                                    <i class="fas fa-cogs me-2"></i>Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($user)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="fas fa-calendar-times fa-3x mb-3 text-secondary"></i>
                                            <h5>Aucun rendez-vous trouvé</h5>
                                            <p class="mb-0">Aucun rendez-vous n'est programmé pour le moment</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($user as $i => $user): ?>
                                <tr class="border-bottom hover-shadow admin-row" data-status="<?php echo strtolower($user->etat_rdv); ?>">
                                    <td class="ps-4 py-3 fw-bold text-dark">
                                        <span class="badge bg-light text-dark">#<?php echo str_pad($i+1, 3, '0', STR_PAD_LEFT); ?></span>
                                    </td>
                                    <td class="py-3">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-calendar-day text-primary me-2"></i>
                                            <span class="fw-semibold"><?php echo date('d/m/Y', strtotime($user->date_rdv)); ?></span>
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        <span class="badge bg-light text-dark fs-7 p-2">
                                            <i class="fas fa-clock me-1 text-warning"></i>
                                            <?php echo date('H:i', strtotime($user->heure_rdv)); ?>
                                        </span>
                                    </td>
                                    <td class="py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-info rounded-circle d-flex align-items-center justify-content-center me-3">
                                                <i class="fas fa-user text-white"></i>
                                            </div>
                                            <div>
                                                <div class="fw-semibold"><?php echo $user->nom_patient; ?></div>
                                                <small class="text-muted">Patient</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-success rounded-circle d-flex align-items-center justify-content-center me-3">
                                                <i class="fas fa-user-md text-white"></i>
                                            </div>
                                            <div>
                                                <div class="fw-semibold"><?php echo $user->nom; ?></div>
                                                <small class="text-muted">Médecin</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        <?php
                                            $statut_class = '';
                                            $icon = '';
                                            switch(strtolower($user->etat_rdv)) {
                                                case 'confirmé':
                                                case 'validé':
                                                    $statut_class = 'bg-success text-white';
                                                    $icon = 'fa-check-circle';
                                                    break;
                                                case 'en attente':
                                                    $statut_class = 'bg-warning text-dark';
                                                    $icon = 'fa-clock';
                                                    break;
                                                case 'annulé':
                                                case 'rejeté':
                                                    $statut_class = 'bg-danger text-white';
                                                    $icon = 'fa-times-circle';
                                                    break;
                                                case 'terminé':
                                                    $statut_class = 'bg-info text-white';
                                                    $icon = 'fa-calendar-check';
                                                    break;
                                                default:
                                                    $statut_class = 'bg-secondary text-white';
                                                    $icon = 'fa-question-circle';
                                            }
                                        ?>
                                        <span class="badge <?php echo $statut_class; ?> fs-7 p-2">
                                            <i class="fas <?php echo $icon; ?> me-1"></i>
                                            <?php echo ucfirst($user->etat_rdv); ?>
                                        </span>
                                    </td>
                                    <td class="pe-4 py-3 text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="<?php echo 'Controllers/UserController.php?action=valider&id='.$user->id_rdv; ?>" 
                                               class="btn btn-success rounded-start-pill px-3"
                                               title="Valider le rendez-vous"
                                               onclick="return confirm('Confirmer la validation de ce rendez-vous ?')">
                                                <i class="fas fa-check me-1"></i>Valider
                                            </a>
                                            <a href="<?php echo 'Controllers/UserController.php?action=rejeter&id='.$user->id_rdv; ?>" 
                                               class="btn btn-danger rounded-end-pill px-3"
                                               title="Rejeter le rendez-vous"
                                               onclick="return confirm('Êtes-vous sûr de vouloir rejeter ce rendez-vous ?')">
                                                <i class="fas fa-times me-1"></i>Rejeter
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Pied de tableau -->
            
        </div>
    </div>
</div>

<style>
.bg-gradient-admin {
    background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%) !important;
}

.hover-shadow:hover {
    box-shadow: 0 4px 15px rgba(0,0,0,0.1) !important;
    transform: translateY(-2px);
    transition: all 0.3s ease;
}

.avatar-sm {
    width: 40px;
    height: 40px;
}

.rounded-3 {
    border-radius: 1rem !important;
}

.table th {
    border: none !important;
    font-weight: 600;
    font-size: 0.9rem;
    background: linear-gradient(135deg, #495057 0%, #6c757d 100%) !important;
}

.table td {
    border-color: #f8f9fa !important;
    vertical-align: middle;
}

.btn-group .btn {
    border-radius: 0;
}

.rounded-start-pill {
    border-radius: 50px 0 0 50px !important;
}

.rounded-end-pill {
    border-radius: 0 50px 50px 0 !important;
}

.fs-7 {
    font-size: 0.85rem !important;
}

.admin-row {
    transition: all 0.3s ease;
}

.admin-row:hover {
    background-color: #f8f9fa !important;
}

.statut-indicators .badge {
    font-size: 0.7rem;
    padding: 0.25rem 0.5rem;
}

/* Animation pour les nouvelles lignes */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.admin-row {
    animation: fadeInUp 0.5s ease forwards;
}
</style>

<script>
// Fonction de recherche dans le tableau
document.getElementById('searchInput')?.addEventListener('input', function() {
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll('#exampleTable tbody tr.admin-row');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});

// Filtrage par statut
document.querySelectorAll('[data-filter]').forEach(item => {
    item.addEventListener('click', function(e) {
        e.preventDefault();
        const filter = this.getAttribute('data-filter');
        const rows = document.querySelectorAll('#exampleTable tbody tr.admin-row');
        
        rows.forEach(row => {
            if (filter === 'all') {
                row.style.display = '';
            } else {
                const rowStatus = row.getAttribute('data-status');
                row.style.display = rowStatus === filter ? '' : 'none';
            }
        });
        
        // Mettre à jour le filtre actif
        document.querySelectorAll('[data-filter]').forEach(link => {
            link.classList.remove('active');
        });
        this.classList.add('active');
    });
});

// Animation au chargement
document.addEventListener('DOMContentLoaded', function() {
    const rows = document.querySelectorAll('#exampleTable tbody tr.admin-row');
    rows.forEach((row, index) => {
        row.style.animationDelay = `${index * 0.1}s`;
    });
});

// Confirmation pour les actions sensibles
document.addEventListener('DOMContentLoaded', function() {
    const actionLinks = document.querySelectorAll('a[href*="valider"], a[href*="rejeter"]');
    actionLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            if (!confirm('Êtes-vous sûr de vouloir effectuer cette action ?')) {
                e.preventDefault();
            }
        });
    });
});
</script>

<!-- Inclusion Bootstrap Icons pour les dépendances -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>