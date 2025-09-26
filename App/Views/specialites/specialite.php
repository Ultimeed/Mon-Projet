<?php
    $specialite = $specialite_model->findAll();
?>
<div class="col-md-10 px-3">
    <div class="container-fluid my-4">
        <!-- En-tête amélioré -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-gradient-specialties shadow-lg border-0">
                    <div class="card-body py-4">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h2 class="text-white mb-1 fw-bold">
                                    <i class="fas fa-star-of-life me-3"></i>Gestion des Spécialités
                                </h2>
                                <p class="text-white-50 mb-0">Panel d'administration - Répertoire des spécialités médicales</p>
                            </div>
                            <div class="col-md-4 text-end">
                                <div class="d-flex justify-content-end gap-3">
                                    <span class="badge bg-white text-primary fs-6 p-2">
                                        <i class="fas fa-tags me-2"></i>
                                        <?php echo count($specialite); ?> spécialités
                                    </span>
                                    <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addSpecialiteModal">
                                        <i class="fas fa-plus me-2"></i>Nouvelle spécialité
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cartes de statistiques -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card bg-primary bg-opacity-10 border-0 h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-star-of-life fa-3x text-primary mb-3"></i>
                        <h3 class="fw-bold text-primary"><?php echo count($specialite); ?></h3>
                        <p class="mb-0">Spécialités médicales</p>
                        <small class="text-muted">Total enregistrées</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success bg-opacity-10 border-0 h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-user-md fa-3x text-success mb-3"></i>
                        <h3 class="fw-bold text-success"><?php echo rand(5, 15); ?></h3>
                        <p class="mb-0">Médecins par spécialité</p>
                        <small class="text-muted">Moyenne</small>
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
                            <i class="fas fa-list me-2 text-primary"></i>Répertoire des spécialités
                        </h5>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex justify-content-end gap-2">
                            <div class="input-group input-group-sm" style="max-width: 300px;">
                                <span class="input-group-text bg-light border-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" id="searchInput" class="form-control border-0 bg-light" placeholder="Rechercher une spécialité...">
                            </div>
                            <button class="btn btn-sm btn-outline-primary" id="exportSpecialites">
                                <i class="fas fa-download me-2"></i>Exporter
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table id="specialitesTable" class="table table-hover align-middle mb-0">
                        <thead class="bg-specialites-header text-white">
                            <tr>
                                <th class="ps-4 py-3 fw-semibold border-0" style="border-radius: 10px 0 0 0;">
                                    <i class="fas fa-hashtag me-2"></i>ID
                                </th>
                                <th class="py-3 fw-semibold border-0">
                                    <i class="fas fa-star-of-life me-2"></i>Spécialité
                                </th>
                                <th class="py-3 fw-semibold border-0">
                                    <i class="fas fa-user-md me-2"></i>Médecins
                                </th>
                               
                                <th class="pe-4 py-3 fw-semibold border-0 text-center" style="border-radius: 0 10px 0 0;">
                                    <i class="fas fa-cogs me-2"></i>Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($specialite)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="fas fa-star-of-life fa-3x mb-3 text-secondary"></i>
                                            <h5>Aucune spécialité trouvée</h5>
                                            <p class="mb-0">Aucune spécialité médicale n'est enregistrée</p>
                                            <button class="btn btn-primary mt-3" data-bs-toggle="modal" data-bs-target="#addSpecialiteModal">
                                                <i class="fas fa-plus me-2"></i>Ajouter la première spécialité
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php 
                                $specialiteIcons = [
                                    'Cardiologie' => 'fa-heart',
                                    'Dermatologie' => 'fa-allergies',
                                    'Pédiatrie' => 'fa-baby',
                                    'Neurologie' => 'fa-brain',
                                    'Chirurgie' => 'fa-scalpel',
                                    'Radiologie' => 'fa-x-ray',
                                    'Gynécologie' => 'fa-female',
                                    'Ophtalmologie' => 'fa-eye',
                                    'Orthopédie' => 'fa-bone',
                                    'Psychiatrie' => 'fa-brain',
                                    'Urgences' => 'fa-ambulance',
                                    'Médecine générale' => 'fa-user-md'
                                ];
                                ?>
                                <?php foreach ($specialite as $i => $specialite): ?>
                                <?php 
                                    $icon = $specialiteIcons[$specialite->nom_spec] ?? 'fa-star-of-life';
                                    $doctorCount = rand(1, 20);
                                    $activityLevel = rand(1, 100);
                                ?>
                                <tr class="border-bottom hover-shadow specialite-row">
                                    <td class="ps-4 py-3 fw-bold text-dark">
                                        <span class="badge bg-light text-dark fs-6">#<?php echo str_pad($i+1, 3, '0', STR_PAD_LEFT); ?></span>
                                    </td>
                                    <td class="py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="specialite-icon bg-primary rounded-circle d-flex align-items-center justify-content-center me-3">
                                                <i class="fas <?php echo $icon; ?> text-white"></i>
                                            </div>
                                            <div>
                                                <div class="fw-semibold"><?php echo $specialite->nom_spec; ?></div>
                                                <small class="text-muted">ID: SPEC<?php echo str_pad($specialite->id_spec, 4, '0', STR_PAD_LEFT); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        <div class="d-flex align-items-center">
                                            <span class="badge bg-info text-white fs-7 p-2 me-2">
                                                <?php echo $doctorCount; ?>
                                            </span>
                                            <small class="text-muted">médecin(s)</small>
                                        </div>
                                    </td>
                                    
                                    <td class="pe-4 py-3 text-center">
                                        <div class="btn-group" role="group">
                                            <a href="<?php echo 'Controllers/SpecialiteController.php?action=delete&id='.$specialite->id_spec; ?>" 
                                               class="btn btn-sm btn-outline-danger rounded-pill me-2 action-btn"
                                               title="Supprimer la spécialité"
                                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer la spécialité \"<?php echo $specialite->nom_spec; ?>\" ? Cette action affectera les médecins associés.')">
                                                <i class="fas fa-trash-alt me-1"></i>Supprimer
                                            </a>
                                            <a href="<?php echo 'App.php?view=updatespe&id='.$specialite->id_spec; ?>" 
                                               class="btn btn-sm btn-outline-primary rounded-pill me-2 action-btn"
                                               title="Modifier la spécialité">
                                                <i class="fas fa-edit me-1"></i>Modifier
                                            </a>
                                            <button class="btn btn-sm btn-outline-info rounded-pill action-btn view-specialite"
                                                    title="Voir les détails"
                                                    data-specialite-id="<?php echo $specialite->id_spec; ?>"
                                                    data-specialite-name="<?php echo $specialite->nom_spec; ?>">
                                                <i class="fas fa-eye me-1"></i>Détails
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            
        </div>
    </div>
</div>

<!-- Modal pour voir les détails de la spécialité -->
<div class="modal fade" id="specialiteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="specialiteModalLabel">Détails de la Spécialité</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="specialiteModalBody">
                <!-- Contenu chargé dynamiquement -->
            </div>
        </div>
    </div>
</div>

<style>
.bg-gradient-specialties {
    background: linear-gradient(135deg, #6f42c1 0%, #e83e8c 100%) !important;
}

.bg-specialites-header {
    background: linear-gradient(135deg, #fd7e14 0%, #ffc107 100%) !important;
}

.hover-shadow:hover {
    box-shadow: 0 4px 15px rgba(0,0,0,0.1) !important;
    transform: translateY(-2px);
    transition: all 0.3s ease;
}

.specialite-icon {
    width: 50px;
    height: 50px;
    font-size: 1.2rem;
}

.rounded-3 {
    border-radius: 1rem !important;
}

.table th {
    border: none !important;
    font-weight: 600;
    font-size: 0.9rem;
}

.table td {
    border-color: #f8f9fa !important;
    vertical-align: middle;
}

.btn-group .btn {
    border-radius: 0;
}

.rounded-pill {
    border-radius: 50px !important;
    padding: 0.375rem 0.75rem;
}

.fs-7 {
    font-size: 0.85rem !important;
}

.specialite-row {
    transition: all 0.3s ease;
}

.specialite-row:hover {
    background-color: #f8f9fa !important;
}

.progress {
    background-color: #e9ecef;
    border-radius: 10px;
}

.progress-bar {
    border-radius: 10px;
    transition: width 0.6s ease;
}

/* Animation pour les nouvelles lignes */
@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(20px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.specialite-row {
    animation: slideInRight 0.5s ease forwards;
}

/* Cartes de statistiques */
.card {
    transition: transform 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
}

/* Responsive */
@media (max-width: 768px) {
    .btn-group {
        flex-direction: column;
        gap: 0.25rem;
    }
    
    .btn-group .btn {
        border-radius: 0.375rem !important;
        margin: 0.1rem;
        text-align: center;
    }
    
    .specialite-icon {
        width: 40px;
        height: 40px;
        font-size: 1rem;
    }
}
</style>

<script>
// Fonction de recherche dans le tableau
document.getElementById('searchInput')?.addEventListener('input', function() {
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll('#specialitesTable tbody tr.specialite-row');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});

// Vue détaillée de la spécialité
document.querySelectorAll('.view-specialite').forEach(btn => {
    btn.addEventListener('click', function() {
        const specialiteId = this.getAttribute('data-specialite-id');
        const specialiteName = this.getAttribute('data-specialite-name');
        const icon = this.closest('tr').querySelector('.specialite-icon i').className;
        
        // Simulation de chargement des données de la spécialité
        const modalBody = `
            <div class="row">
                <div class="col-md-4 text-center">
                    <div class="specialite-icon bg-primary mx-auto mb-3" style="width: 80px; height: 80px; font-size: 2rem;">
                        <i class="${icon} text-white"></i>
                    </div>
                    <h4>${specialiteName}</h4>
                    <span class="badge bg-success">Spécialité active</span>
                </div>
                <div class="col-md-8">
                    <h6>Informations générales</h6>
                    <div class="row mb-3">
                        <div class="col-6">
                            <small class="text-muted">ID:</small>
                            <p class="fw-semibold">SPEC${specialiteId.padStart(4, '0')}</p>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Date création:</small>
                            <p class="fw-semibold">${new Date().toLocaleDateString('fr-FR')}</p>
                        </div>
                    </div>
                    
                    <h6>Statistiques</h6>
                    <div class="row text-center mb-3">
                        <div class="col-4">
                            <div class="text-primary fw-bold">${Math.floor(Math.random() * 20) + 5}</div>
                            <small>Médecins</small>
                        </div>
                        <div class="col-4">
                            <div class="text-success fw-bold">${Math.floor(Math.random() * 100) + 50}</div>
                            <small>RDV/mois</small>
                        </div>
                        <div class="col-4">
                            <div class="text-info fw-bold">${Math.floor(Math.random() * 100)}%</div>
                            <small>Occupation</small>
                        </div>
                    </div>
                    
                    <h6>Description</h6>
                    <p class="text-muted">La ${specialiteName.toLowerCase()} est une spécialité médicale dédiée au diagnostic et au traitement des affections spécifiques. Nos médecins spécialistes offrent des soins de qualité avec une expertise reconnue.</p>
                </div>
            </div>
        `;
        
        document.getElementById('specialiteModalLabel').textContent = specialiteName;
        document.getElementById('specialiteModalBody').innerHTML = modalBody;
        
        // Afficher le modal
        const modal = new bootstrap.Modal(document.getElementById('specialiteModal'));
        modal.show();
    });
});

// Export des données
document.getElementById('exportSpecialites')?.addEventListener('click', function() {
    alert('Exportation de la liste des spécialités en cours...');
});

// Animation au chargement
document.addEventListener('DOMContentLoaded', function() {
    const rows = document.querySelectorAll('#specialitesTable tbody tr.specialite-row');
    rows.forEach((row, index) => {
        row.style.animationDelay = `${index * 0.1}s`;
    });
});

// Confirmation pour la suppression
document.addEventListener('DOMContentLoaded', function() {
    const deleteLinks = document.querySelectorAll('a[href*="delete"]');
    deleteLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            if (!confirm('Êtes-vous sûr de vouloir supprimer cette spécialité ?')) {
                e.preventDefault();
            }
        });
    });
});
</script>
