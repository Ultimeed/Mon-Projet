<?php 
    $med = $user_model->med();
?>
<div class="col-md-10 px-3">
    <div class="container-fluid my-4">
        <!-- En-tête amélioré -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-gradient-doctors shadow-lg border-0">
                    <div class="card-body py-4">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h2 class="text-white mb-1 fw-bold">
                                    <i class="fas fa-user-md me-3"></i>Gestion des Médecins
                                </h2>
                                <p class="text-white-50 mb-0">Panel d'administration - Registre du corps médical</p>
                            </div>
                            <div class="col-md-4 text-end">
                                <div class="d-flex justify-content-end gap-3">
                                    <span class="badge bg-white text-primary fs-6 p-2">
                                        <i class="fas fa-stethoscope me-2"></i>
                                        <?php echo count($med); ?> médecins
                                    </span>
                                    <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addDoctorModal">
                                        <i class="fas fa-plus me-2"></i>Nouveau médecin
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistiques médicales -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary bg-opacity-10 border-0 h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-user-md fa-2x text-primary"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h4 class="mb-0 fw-bold"><?php echo count($med); ?></h4>
                                <small class="text-muted">Médecins actifs</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success bg-opacity-10 border-0 h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-brain fa-2x text-success"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h4 class="mb-0 fw-bold"><?php echo count(array_unique(array_column($med, 'nom_spec'))); ?></h4>
                                <small class="text-muted">Spécialités</small>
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
                            <i class="fas fa-list me-2 text-primary"></i>Corps médical
                        </h5>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex justify-content-end gap-2">
                            <div class="input-group input-group-sm" style="max-width: 300px;">
                                <span class="input-group-text bg-light border-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" id="searchInput" class="form-control border-0 bg-light" placeholder="Rechercher un médecin...">
                            </div>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-filter me-2"></i>Spécialité
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item filter-specialty" href="#" data-specialty="all">Toutes</a></li>
                                    <?php 
                                        $specialties = array_unique(array_column($med, 'nom_spec'));
                                        foreach($specialties as $specialty):
                                    ?>
                                    <li><a class="dropdown-item filter-specialty" href="#" data-specialty="<?php echo htmlspecialchars($specialty); ?>">
                                        <?php echo $specialty; ?>
                                    </a></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table id="doctorsTable" class="table table-hover align-middle mb-0">
                        <thead class="bg-doctors-header text-white">
                            <tr>
                                <th class="ps-4 py-3 fw-semibold border-0" style="border-radius: 10px 0 0 0;">
                                    <i class="fas fa-hashtag me-2"></i>ID
                                </th>
                                <th class="py-3 fw-semibold border-0">
                                    <i class="fas fa-user-md me-2"></i>Médecin
                                </th>
                                <th class="py-3 fw-semibold border-0">
                                    <i class="fas fa-star-of-life me-2"></i>Spécialité
                                </th>
                                <th class="py-3 fw-semibold border-0">
                                    <i class="fas fa-envelope me-2"></i>Contact
                                </th>
                                <th class="py-3 fw-semibold border-0">
                                    <i class="fas fa-shield-alt me-2"></i>Rôle
                                </th>
                                <th class="pe-4 py-3 fw-semibold border-0 text-center" style="border-radius: 0 10px 0 0;">
                                    <i class="fas fa-cogs me-2"></i>Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($med)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="fas fa-user-md fa-3x mb-3 text-secondary"></i>
                                            <h5>Aucun médecin trouvé</h5>
                                            <p class="mb-0">Aucun médecin n'est enregistré dans le système</p>
                                            <button class="btn btn-primary mt-3" data-bs-toggle="modal" data-bs-target="#addDoctorModal">
                                                <i class="fas fa-plus me-2"></i>Ajouter le premier médecin
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($med as $i => $med): ?>
                                <tr class="border-bottom hover-shadow doctor-row" data-specialty="<?php echo htmlspecialchars($med->nom_spec); ?>">
                                    <td class="ps-4 py-3 fw-bold text-dark">
                                        <span class="badge bg-light text-dark fs-6">#<?php echo str_pad($i+1, 3, '0', STR_PAD_LEFT); ?></span>
                                    </td>
                                    <td class="py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-doctor bg-success rounded-circle d-flex align-items-center justify-content-center me-3">
                                                <i class="fas fa-user-md text-white"></i>
                                            </div>
                                            <div>
                                                <div class="fw-semibold">Dr. <?php echo $med->nom; ?></div>
                                                <small class="text-muted">ID: MED<?php echo str_pad($med->id_admin, 4, '0', STR_PAD_LEFT); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        <span class="badge specialty-badge fs-7 p-2">
                                            <i class="fas fa-star-of-life me-1"></i>
                                            <?php echo $med->nom_spec; ?>
                                        </span>
                                    </td>
                                    <td class="py-3">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-envelope text-muted me-2"></i>
                                            <a href="mailto:<?php echo $med->login; ?>" class="text-decoration-none text-truncate" style="max-width: 200px;">
                                                <?php echo $med->login; ?>
                                            </a>
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        <span class="badge bg-primary text-white fs-7 p-2">
                                            <i class="fas fa-shield-alt me-1"></i>
                                            <?php echo ucfirst($med->role); ?>
                                        </span>
                                    </td>
                                   
                                    <td class="pe-4 py-3 text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="<?php echo 'Controllers/UserController.php?action=delete&id='.$med->id_admin; ?>" 
                                               class="btn btn-outline-danger rounded-start-pill px-3 action-btn"
                                               title="Supprimer le médecin"
                                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer le Dr. <?php echo $med->nom; ?> ? Cette action est irréversible.')">
                                                <i class="fas fa-trash-alt me-1"></i>Supprimer
                                            </a>
                                            <a href="<?php echo 'App.php?view=updatemed&id='.$med->id_admin; ?>" 
                                               class="btn btn-outline-primary px-3 action-btn"
                                               title="Modifier le médecin">
                                                <i class="fas fa-edit me-1"></i>Modifier
                                            </a>
                                            <button class="btn btn-outline-info rounded-end-pill px-3 action-btn view-doctor"
                                                    title="Voir le profil"
                                                    data-doctor-id="<?php echo $med->id_admin; ?>"
                                                    data-doctor-name="<?php echo $med->nom; ?>"
                                                    data-specialty="<?php echo $med->nom_spec; ?>">
                                                <i class="fas fa-eye me-1"></i>Voir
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

<!-- Modal pour voir les détails du médecin -->
<div class="modal fade" id="doctorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="doctorModalLabel">Profil Médecin</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="doctorModalBody">
                <!-- Contenu chargé dynamiquement -->
            </div>
        </div>
    </div>
</div>

<style>
.bg-gradient-doctors {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%) !important;
}

.bg-doctors-header {
    background: linear-gradient(135deg, #17a2b8 0%, #6f42c1 100%) !important;
}

.hover-shadow:hover {
    box-shadow: 0 4px 15px rgba(0,0,0,0.1) !important;
    transform: translateY(-2px);
    transition: all 0.3s ease;
}

.avatar-doctor {
    width: 45px;
    height: 45px;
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

.specialty-badge {
    background: linear-gradient(45deg, #ff6b6b, #ee5a24) !important;
    color: white !important;
}

.btn-group .btn {
    border-radius: 0;
    border: 1px solid #dee2e6;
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

.doctor-row {
    transition: all 0.3s ease;
}

.doctor-row:hover {
    background-color: #f8f9fa !important;
}

.specialty-tags .badge {
    font-size: 0.7rem;
    padding: 0.3rem 0.6rem;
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

.doctor-row {
    animation: fadeInUp 0.5s ease forwards;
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
    
    .specialty-tags {
        display: none;
    }
}
</style>

<script>
// Fonction de recherche dans le tableau
document.getElementById('searchInput')?.addEventListener('input', function() {
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll('#doctorsTable tbody tr.doctor-row');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});

// Filtrage par spécialité
document.querySelectorAll('.filter-specialty').forEach(item => {
    item.addEventListener('click', function(e) {
        e.preventDefault();
        const specialty = this.getAttribute('data-specialty');
        const rows = document.querySelectorAll('#doctorsTable tbody tr.doctor-row');
        
        rows.forEach(row => {
            if (specialty === 'all') {
                row.style.display = '';
            } else {
                const rowSpecialty = row.getAttribute('data-specialty');
                row.style.display = rowSpecialty === specialty ? '' : 'none';
            }
        });
        
        // Mettre à jour le filtre actif
        document.querySelectorAll('.filter-specialty').forEach(link => {
            link.classList.remove('active');
        });
        this.classList.add('active');
    });
});

// Vue détaillée du médecin
document.querySelectorAll('.view-doctor').forEach(btn => {
    btn.addEventListener('click', function() {
        const doctorId = this.getAttribute('data-doctor-id');
        const doctorName = this.getAttribute('data-doctor-name');
        const specialty = this.getAttribute('data-specialty');
        
        // Simulation de chargement des données du médecin
        const modalBody = `
            <div class="row">
                <div class="col-md-4 text-center">
                    <div class="avatar-doctor bg-success mx-auto mb-3" style="width: 100px; height: 100px; font-size: 2.5rem;">
                        <i class="fas fa-user-md text-white"></i>
                    </div>
                    <h4>Dr. ${doctorName}</h4>
                    <span class="badge specialty-badge fs-6">${specialty}</span>
                    <div class="mt-3">
                        <div class="text-warning">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                            <span class="text-muted ms-1">4.5/5</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-8">
                    <h6>Informations professionnelles</h6>
                    <div class="row mb-3">
                        <div class="col-6">
                            <small class="text-muted">Spécialité:</small>
                            <p class="fw-semibold">${specialty}</p>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Années d'expérience:</small>
                            <p class="fw-semibold">${Math.floor(Math.random() * 20) + 5} ans</p>
                        </div>
                    </div>
                    <h6>Statistiques</h6>
                    <div class="row text-center">
                        <div class="col-3">
                            <div class="text-primary fw-bold">${Math.floor(Math.random() * 100) + 50}</div>
                            <small>Patients/mois</small>
                        </div>
                        <div class="col-3">
                            <div class="text-success fw-bold">95%</div>
                            <small>Satisfaction</small>
                        </div>
                        <div class="col-3">
                            <div class="text-info fw-bold">${Math.floor(Math.random() * 10) + 5}</div>
                            <small>RDV/jour</small>
                        </div>
                        <div class="col-3">
                            <div class="text-warning fw-bold">${Math.floor(Math.random() * 100)}%</div>
                            <small>Disponibilité</small>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        document.getElementById('doctorModalLabel').textContent = `Dr. ${doctorName} - ${specialty}`;
        document.getElementById('doctorModalBody').innerHTML = modalBody;
        
        // Afficher le modal
        const modal = new bootstrap.Modal(document.getElementById('doctorModal'));
        modal.show();
    });
});

// Export des données
document.getElementById('exportDoctors')?.addEventListener('click', function() {
    alert('Exportation de la liste des médecins en cours...');
});

// Animation au chargement
document.addEventListener('DOMContentLoaded', function() {
    const rows = document.querySelectorAll('#doctorsTable tbody tr.doctor-row');
    rows.forEach((row, index) => {
        row.style.animationDelay = `${index * 0.1}s`;
    });
});
</script>

<!-- Inclusion des dépendances -->
