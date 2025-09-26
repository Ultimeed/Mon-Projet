<?php
    $id = $_SESSION['profil']->id_patient;
    $rendez = $patient_model->findll($id);
?>
<div class="col-md-10 px-3">
    <div class="container-fluid my-4">
        <!-- En-tête amélioré -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-gradient-primary shadow-lg border-0">
                    <div class="card-body py-4">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h2 class="text-white mb-1 fw-bold">
                                    <i class="fas fa-calendar-alt me-3"></i>Mes Rendez-vous
                                </h2>
                                <p class="text-white-50 mb-0">Gérez et suivez vos rendez-vous médicaux</p>
                            </div>
                            <div class="col-md-4 text-end">
                                <span class="badge bg-white text-primary fs-6 p-2">
                                    <i class="fas fa-list me-2"></i>
                                    <?php echo count($rendez); ?> rendez-vous
                                </span>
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
                        <h5 class="mb-0 text-primary fw-bold">
                            <i class="fas fa-table me-2"></i>Liste des rendez-vous
                        </h5>
                    </div>
                    <div class="col-md-6 text-end">
                        <div class="input-group input-group-sm" style="max-width: 300px; margin-left: auto;">
                            <span class="input-group-text bg-light border-0">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" id="searchInput" class="form-control border-0 bg-light" placeholder="Rechercher...">
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table id="exampleTable" class="table table-hover align-middle mb-0">
                        <thead class="bg-light-azure text-white">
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
                                    <i class="fas fa-user-md me-2"></i>Médecin
                                </th>
                                <th class="py-3 fw-semibold border-0">
                                    <i class="fas fa-info-circle me-2"></i>Statut
                                </th>
                                <th class="pe-4 py-3 fw-semibold border-0 text-center" style="border-radius: 0 10px 0 0;">
                                    <i class="fas fa-cogs me-2"></i>Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($rendez)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="fas fa-calendar-times fa-3x mb-3"></i>
                                            <h5>Aucun rendez-vous trouvé</h5>
                                            <p class="mb-0">Vous n'avez pas encore de rendez-vous programmé</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($rendez as $i => $rendez): ?>
                                <tr class="border-bottom hover-shadow">
                                    <td class="ps-4 py-3 fw-bold text-primary">
                                        #<?php echo str_pad($i+1, 3, '0', STR_PAD_LEFT); ?>
                                    </td>
                                    <td class="py-3">
                                        <span class="badge bg-light text-dark fs-7 p-2">
                                            <i class="fas fa-calendar-day me-2"></i>
                                            <?php echo date('d/m/Y', strtotime($rendez->date_rdv)); ?>
                                        </span>
                                    </td>
                                    <td class="py-3">
                                        <span class="fw-semibold text-dark">
                                            <i class="fas fa-clock me-2 text-warning"></i>
                                            <?php echo date('H:i', strtotime($rendez->heure_rdv)); ?>
                                        </span>
                                    </td>
                                    <td class="py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-3">
                                                <i class="fas fa-user-md text-white"></i>
                                            </div>
                                            <div>
                                                <div class="fw-semibold"><?php echo $rendez->nom; ?></div>
                                                <small class="text-muted">Médecin</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        <?php
                                            $statut_class = '';
                                            $icon = '';
                                            switch(strtolower($rendez->etat_rdv)) {
                                                case 'confirmé':
                                                case 'validé':
                                                    $statut_class = 'bg-success-light text-success';
                                                    $icon = 'fa-check-circle';
                                                    break;
                                                case 'en attente':
                                                    $statut_class = 'bg-warning-light text-warning';
                                                    $icon = 'fa-clock';
                                                    break;
                                                case 'annulé':
                                                    $statut_class = 'bg-danger-light text-danger';
                                                    $icon = 'fa-times-circle';
                                                    break;
                                                case 'terminé':
                                                    $statut_class = 'bg-info-light text-info';
                                                    $icon = 'fa-calendar-check';
                                                    break;
                                                default:
                                                    $statut_class = 'bg-secondary-light text-secondary';
                                                    $icon = 'fa-question-circle';
                                            }
                                        ?>
                                        <span class="badge <?php echo $statut_class; ?> fs-7 p-2">
                                            <i class="fas <?php echo $icon; ?> me-1"></i>
                                            <?php echo ucfirst($rendez->etat_rdv); ?>
                                        </span>
                                    </td>
                                    <td class="pe-4 py-3 text-center">
                                        <div class="btn-group" role="group">
                                            <a href="<?php echo 'Controllers/RdvController.php?action=delete&id='.$rendez->id_rdv; ?>" 
                                               class="btn btn-sm btn-outline-danger rounded-pill me-2"
                                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce rendez-vous ?')"
                                               title="Supprimer">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>
                                            <a href="<?php echo 'Appe.php?view=updatepat&id='.$rendez->id_rdv; ?>" 
                                               class="btn btn-sm btn-outline-primary rounded-pill"
                                               title="Modifier">
                                                <i class="fas fa-edit"></i>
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
            
        </div>
    </div>
</div>

<style>
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
}

.bg-light-azure {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%) !important;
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

.bg-success-light {
    background-color: rgba(40, 167, 69, 0.1) !important;
}

.bg-warning-light {
    background-color: rgba(255, 193, 7, 0.1) !important;
}

.bg-danger-light {
    background-color: rgba(220, 53, 69, 0.1) !important;
}

.bg-info-light {
    background-color: rgba(23, 162, 184, 0.1) !important;
}

.bg-secondary-light {
    background-color: rgba(108, 117, 125, 0.1) !important;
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

.btn-outline-primary, .btn-outline-danger {
    border-width: 2px;
    font-weight: 500;
}

.fs-7 {
    font-size: 0.85rem !important;
}
</style>

<script>
// Fonction de recherche dans le tableau
document.getElementById('searchInput').addEventListener('input', function() {
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll('#exampleTable tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});

// Animation au survol
document.addEventListener('DOMContentLoaded', function() {
    const rows = document.querySelectorAll('#exampleTable tbody tr');
    rows.forEach((row, index) => {
        row.style.opacity = '0';
        row.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            row.style.transition = 'all 0.5s ease';
            row.style.opacity = '1';
            row.style.transform = 'translateY(0)';
        }, index * 100);
    });
});
</script>