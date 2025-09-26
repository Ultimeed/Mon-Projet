<div class="main-content col-md-10">
        <header>
            <div class="header-title">
                <h1>Tableau de bord <?php if ($_SESSION['profil']->role == 'admin') { ?><?php echo'Administrateur'?>  <?php }?> <?php if ($_SESSION['profil']->role == 'medecin') { ?><?php echo'Medecin'?>  <?php }?></h1>
                <p>Gestion de la téléconsultation</p>
            </div>
            <button class="help-btn">
                <i class="fas fa-question-circle"></i> Aide
            </button>
        </header>
        
        <div class="stats-container">
        <?php
                if ($_SESSION['profil']->role == 'admin') {
            ?>
            <div class="stat-card">
                <i class="fas fa-user-md"></i>
                <h3>
                    <?php
                        $user  = $user_model->med();
                        echo count($user);
                    ?>
                </h3>
                <p>Médecins actifs</p>
            </div>
            <?php }?>
            <div class="stat-card">
                <i class="fas fa-user-injured"></i>
                <h3>
                <?php
                        $patient = $patient_model->findAll();
                        echo count($patient);
                    ?>
                </h3>
                <p>Patients</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-calendar-check"></i>
                <h3>
                
                </h3>
                <p>Consultations aujourd'hui</p>
            </div>
            
        </div>
        
        <div class="dashboard">
            <div class="dashboard-title">Menu Principal</div>
            <div class="dashboard-grid">
                <a href="App.php?view=medecin" class="dashboard-item">
                    <i class="fas fa-user-md"></i>
                    <span>Médecins</span>
                </a>
                <a href="App.php?view=patient" class="dashboard-item">
                    <i class="fas fa-user-injured"></i>
                    <span>Patients</span>
                </a>
                <a href="#" class="dashboard-item">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Plannings</span>
                </a>
                <a href="#" class="dashboard-item">
                    <i class="fas fa-folder"></i>
                    <span>Dossiers</span>
                </a>
                <a href="#" class="dashboard-item">
                    <i class="fas fa-stethoscope"></i>
                    <span>Consultations</span>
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