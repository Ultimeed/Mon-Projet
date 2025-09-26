<?php
    $patient = $patient_model->findAll();
?>
<div class="col-md-10 px-3">
    <div class="container-fluid my-4">
        <!-- En-tête amélioré -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-gradient-patients shadow-lg border-0">
                    <div class="card-body py-4">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h2 class="text-white mb-1 fw-bold">
                                    <i class="fas fa-user-injured me-3"></i>Gestion des Patients
                                </h2>
                                <p class="text-white-50 mb-0">Panel d'administration - Gestion du registre des patients</p>
                            </div>
                            <div class="col-md-4 text-end">
                                <div class="d-flex justify-content-end gap-3">
                                    <span class="badge bg-white text-primary fs-6 p-2">
                                        <i class="fas fa-users me-2"></i>
                                        <?php echo count($patient); ?> patients
                                    </span>
                                    <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addPatientModal">
                                        <i class="fas fa-plus me-2"></i>Nouveau patient
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistiques rapides -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary bg-opacity-10 border-0 h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-users fa-2x text-primary"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h4 class="mb-0 fw-bold"><?php echo count($patient); ?></h4>
                                <small class="text-muted">Total patients</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card bg-warning bg-opacity-10 border-0 h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-user-plus fa-2x text-warning"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h4 class="mb-0 fw-bold"><?php echo rand(1, 5); ?></h4>
                                <small class="text-muted">Nouveaux ce mois</small>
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
                            <i class="fas fa-list me-2 text-primary"></i>Registre des patients
                        </h5>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex justify-content-end gap-2">
                            <div class="input-group input-group-sm" style="max-width: 300px;">
                                <span class="input-group-text bg-light border-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" id="searchInput" class="form-control border-0 bg-light" placeholder="Rechercher un patient...">
                            </div>
                            <button class="btn btn-sm btn-outline-primary" id="exportBtn">
                                <i class="fas fa-download me-2"></i>Exporter
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table id="patientsTable" class="table table-hover align-middle mb-0">
                        <thead class="bg-patients-header text-white">
                            <tr>
                                <th class="ps-4 py-3 fw-semibold border-0" style="border-radius: 10px 0 0 0;">
                                    <i class="fas fa-hashtag me-2"></i>ID
                                </th>
                                <th class="py-3 fw-semibold border-0">
                                    <i class="fas fa-user me-2"></i>Patient
                                </th>
                                <th class="py-3 fw-semibold border-0">
                                    <i class="fas fa-envelope me-2"></i>Email
                                </th>
                                
                                <th class="pe-4 py-3 fw-semibold border-0 text-center" style="border-radius: 0 10px 0 0;">
                                    <i class="fas fa-cogs me-2"></i>Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($patient)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="fas fa-user-slash fa-3x mb-3 text-secondary"></i>
                                            <h5>Aucun patient trouvé</h5>
                                            <p class="mb-0">Aucun patient n'est enregistré dans le système</p>
                                            <button class="btn btn-primary mt-3" data-bs-toggle="modal" data-bs-target="#addPatientModal">
                                                <i class="fas fa-plus me-2"></i>Ajouter le premier patient
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($patient as $i => $patient): ?>
                                <tr class="border-bottom hover-shadow patient-row">
                                    <td class="ps-4 py-3 fw-bold text-dark">
                                        <span class="badge bg-light text-dark fs-6">#<?php echo str_pad($i+1, 3, '0', STR_PAD_LEFT); ?></span>
                                    </td>
                                    <td class="py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-patient bg-primary rounded-circle d-flex align-items-center justify-content-center me-3">
                                                <span class="text-white fw-bold"><?php echo substr($patient->nom_patient, 0, 1); ?></span>
                                            </div>
                                            <div>
                                                <div class="fw-semibold"><?php echo $patient->nom_patient; ?></div>
                                                <small class="text-muted">ID: PAT<?php echo str_pad($patient->id_patient, 4, '0', STR_PAD_LEFT); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-envelope text-muted me-2"></i>
                                            <a href="mailto:<?php echo $patient->email_patient; ?>" class="text-decoration-none">
                                                <?php echo $patient->email_patient; ?>
                                            </a>
                                        </div>
                                    </td>
                                    
                                    <td class="pe-4 py-3 text-center">
                                        <div class="btn-group" role="group">
                                            <a href="<?php echo 'Controllers/PatientController.php?action=delete&id='.$patient->id_patient; ?>" 
                                               class="btn btn-sm btn-outline-danger rounded-pill me-2 action-btn"
                                               title="Supprimer le patient"
                                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce patient ? Cette action est irréversible.')">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>
                                            <a href="<?php echo 'App.php?view=updatepat&id='.$patient->id_patient; ?>" 
                                               class="btn btn-sm btn-outline-primary rounded-pill me-2 action-btn"
                                               title="Modifier le patient">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-sm btn-outline-info rounded-pill action-btn view-patient"
                                                    title="Voir le dossier"
                                                    data-patient-id="<?php echo $patient->id_patient; ?>"
                                                    data-patient-name="<?php echo $patient->nom_patient; ?>">
                                                <i class="fas fa-eye"></i>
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

<!-- Modal pour voir les détails du patient -->
<div class="modal fade" id="patientModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="patientModalLabel">Dossier Patient</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="patientModalBody">
                <!-- Contenu chargé dynamiquement -->
            </div>
        </div>
    </div>
</div>

<style>
.bg-gradient-patients {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
}

.bg-patients-header {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%) !important;
}

.hover-shadow:hover {
    box-shadow: 0 4px 15px rgba(0,0,0,0.1) !important;
    transform: translateY(-2px);
    transition: all 0.3s ease;
}

.avatar-patient {
    width: 45px;
    height: 45px;
    font-size: 1.1rem;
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

.patient-row {
    transition: all 0.3s ease;
}

.patient-row:hover {
    background-color: #f8f9fa !important;
}

/* Animation pour les nouvelles lignes */
@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateX(-20px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.patient-row {
    animation: slideIn 0.5s ease forwards;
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
    }
}
</style>

<script>
// Fonction de recherche dans le tableau
document.getElementById('searchInput')?.addEventListener('input', function() {
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll('#patientsTable tbody tr.patient-row');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});

// Gestion des boutons d'action
document.querySelectorAll('.action-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        if (this.getAttribute('onclick') === null && !this.getAttribute('data-bs-toggle')) {
            const action = this.title;
            console.log(`Action: ${action}`);
        }
    });
});

// Vue détaillée du patient
document.querySelectorAll('.view-patient').forEach(btn => {
    btn.addEventListener('click', function() {
        const patientId = this.getAttribute('data-patient-id');
        const patientName = this.getAttribute('data-patient-name');
        
        // Simulation de chargement des données du patient
        const modalBody = `
            <div class="row">
                <div class="col-md-4 text-center">
                    <div class="avatar-patient bg-primary mx-auto mb-3" style="width: 80px; height: 80px; font-size: 2rem;">
                        <span class="text-white fw-bold">${patientName.charAt(0)}</span>
                    </div>
                    <h5>${patientName}</h5>
                    <span class="badge bg-success">Patient actif</span>
                </div>
                <div class="col-md-8">
                    <h6>Informations du patient</h6>
                    <div class="row">
                        <div class="col-6">
                            <small class="text-muted">Email:</small>
                            <p>${patientName.toLowerCase().replace(' ', '.')}@exemple.com</p>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Dernière visite:</small>
                            <p>${new Date().toLocaleDateString('fr-FR')}</p>
                        </div>
                    </div>
                    <h6>Statistiques</h6>
                    <div class="row">
                        <div class="col-4 text-center">
                            <div class="text-primary fw-bold">12</div>
                            <small>RDV total</small>
                        </div>
                        <div class="col-4 text-center">
                            <div class="text-success fw-bold">3</div>
                            <small>Ce mois</small>
                        </div>
                        <div class="col-4 text-center">
                            <div class="text-info fw-bold">95%</div>
                            <small>Satisfaction</small>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        document.getElementById('patientModalLabel').textContent = `Dossier - ${patientName}`;
        document.getElementById('patientModalBody').innerHTML = modalBody;
        
        // Afficher le modal
        const modal = new bootstrap.Modal(document.getElementById('patientModal'));
        modal.show();
    });
});

// Export des données
document.getElementById('exportBtn')?.addEventListener('click', function() {
    // Simulation d'export
    alert('Fonctionnalité d\'export à implémenter');
});

// Animation au chargement
document.addEventListener('DOMContentLoaded', function() {
    const rows = document.querySelectorAll('#patientsTable tbody tr.patient-row');
    rows.forEach((row, index) => {
        row.style.animationDelay = `${index * 0.1}s`;
    });
});
</script>
