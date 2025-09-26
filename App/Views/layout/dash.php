<div class="main-content col-md-10">
        <header>
            <div class="header-title">
                <h1>Tableau de bord Patient</h1>
                <p>Gestion de la téléconsultation</p>
            </div>
            <button class="help-btn">
                <i class="fas fa-question-circle"></i> Aide
            </button>
        </header>
        
        <div class="stats-container">
       
            <div class="stat-card">
                <i class="fas fa-calendar-check"></i>
                <h3>
                </h3>
                <p>Consultations aujourd'hui</p>
            </div>
            
            
            <div class="stat-card">
                <i class="fas fa-calendar-check"></i>
                <h3>
                <?php
                    $id=$_SESSION['profil']->id_patient;
                    $rendez=$patient_model->findll($id);
                    echo count($rendez);
                ?>
                </h3>
                <p> Rendez-Vous</p>
            </div>

        </div>
        
        <div class="dashboard">
            <div class="dashboard-title">Menu Principal</div>
            <div class="dashboard-grid">
                
                <a href="#" class="dashboard-item">
                    <i class="fas fa-folder"></i>
                    <span>Mon Dossiers</span>
                </a>
                <a href="Appe.php?view=lrdv" class="dashboard-item">
                    <i class="fas fa-folder"></i>
                    <span>Mes Rendez-Vous</span>
                </a>
                <a href="#" class="dashboard-item">
                    <i class="fas fa-stethoscope"></i>
                    <span>Mes Consultations</span>
                </a>
                <a href="#" class="dashboard-item">
                    <i class="fas fa-robot"></i>
                    <span>IA</span>
                </a>
            </div>
        </div>
        
        <footer>
            <p>© 2025 Hôpital De District De La Mifi - Tous droits réservés</p>
            <p>Plateforme de téléconsultation v2.1</p>
        </footer>
    </div>