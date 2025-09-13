
<style>
        :root {
            --sidebar-bg: #1a1a2e;
            --sidebar-hover: rgba(255, 255, 255, 0.1);
            --primary-color: #4a6cf7;
            --secondary-color: #6c757d;
            --text-color: #e9ecef;
            --border-radius: 10px;
            --transition-speed: 0.3s;
        }
        
        
        
        /* Sidebar Styling */
        .sidebar {
            background: var(--sidebar-bg);
            color: var(--text-color);
            padding: 20px 15px;
            transition: all var(--transition-speed);
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
            height: 100vh;
            overflow-y: auto;
            position: sticky;
            top: 0;
        }
        
        .sidebar-header {
            padding: 0 10px 20px;
            margin-bottom: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
        }
        
        .sidebar-header h3 {
            color: white;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .sidebar-header p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.85rem;
        }
        
        /* Accordion Styling */
        .accordion {
            --bs-accordion-bg: transparent;
            --bs-accordion-border-color: rgba(255, 255, 255, 0.1);
            --bs-accordion-btn-color: var(--text-color);
            --bs-accordion-active-color: white;
            --bs-accordion-active-bg: rgba(255, 255, 255, 0.1);
            --bs-accordion-btn-focus-box-shadow: none;
        }
        
        .accordion-button {
            background: transparent;
            color: var(--text-color);
            padding: 15px 20px;
            font-weight: 500;
            border-radius: var(--border-radius) !important;
            margin-bottom: 8px;
            transition: all var(--transition-speed);
        }
        
        .accordion-button:not(.collapsed) {
            background: var(--primary-color);
            color: white;
            box-shadow: 0 5px 15px rgba(74, 108, 247, 0.3);
        }
        
        .accordion-button:hover {
            background: var(--sidebar-hover);
        }
        
        .accordion-button::after {
            filter: invert(1);
            transition: transform var(--transition-speed);
        }
        
        .accordion-button:not(.collapsed)::after {
            filter: brightness(0) invert(1);
        }
        
        .accordion-body {
            padding: 10px 15px;
            background: rgba(0, 0, 0, 0.2);
            border-radius: var(--border-radius);
            margin-bottom: 8px;
        }
        
        .accordion-item {
            border: none;
            margin-bottom: 5px;
            background: transparent;
        }
        
        /* Link Styling */
        .sidebar a {
            color: var(--text-color);
            text-decoration: none;
            display: block;
            border-radius: var(--border-radius);
            margin-bottom: 5px;
            transition: all var(--transition-speed);
            position: relative;
            overflow: hidden;
        }
        
        .sidebar a:before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: var(--primary-color);
            opacity: 0;
            transition: opacity var(--transition-speed);
        }
        
        .sidebar a:hover {
            background: var(--sidebar-hover);
            padding-left: 20px;
        }
        
        .sidebar a:hover:before {
            opacity: 1;
        }
        
        .sidebar a i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
            transition: transform var(--transition-speed);
        }
        
        .sidebar a:hover i {
            transform: translateX(3px);
        }
        
        /* Badge for notifications */
        .badge-notification {
            background: #fc5a5a;
            color: white;
            border-radius: 50px;
            padding: 3px 8px;
            font-size: 0.7rem;
            margin-left: auto;
        }
        
        /* Responsive adjustments */
        @media (max-width: 992px) {
            body {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
        }
        
        /* Custom scrollbar for sidebar */
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }
        
        .sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
        }
        
        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
        }
        
        .sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.3);
        }
    </style>
<!-- Modern Sidebar -->
    <div class="sidebar col-md-2">
        <div class="accordion" id="sidebarAccordion">
            <!-- Dashboard -->
            <div class="accordion-item">
                <h4 class="accordion-header">
                    <a href="App.php?view=dashboard" class="dashboard-link">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </h2>
            </div>
            <?php
                if ($_SESSION['profil']->role == 'admin') {
            ?>
            <!-- Médecins -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingMedecins">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseMedecins">
                        <i class="fas fa-user-md"></i> Médecins
                        <span class="badge-notification ms-2">3</span>
                    </button>
                </h2>
                <div id="collapseMedecins" class="accordion-collapse collapse" data-bs-parent="#sidebarAccordion">
                    <div class="accordion-body">
                        <a href="App.php?view=createmed">
                            <i class="fas fa-plus text-primary"></i> Ajouter
                        </a>
                        <a href="App.php?view=medecin">
                            <i class="fas fa-list"></i> Visualiser
                        </a>
                    </div>
                </div>
            </div>
            <?php }?>

            <?php
                if ($_SESSION['profil']->role == 'admin') {
            ?>
            <!-- Patients -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingPatients">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePatients">
                        <i class="fas fa-user-injured"></i> Patients
                        <span class="badge-notification ms-2">12</span>
                    </button>
                </h2>
                <div id="collapsePatients" class="accordion-collapse collapse" data-bs-parent="#sidebarAccordion">
                    <div class="accordion-body">
                        <a href="App.php?view=createpat">
                            <i class="fas fa-plus text-primary"></i> Ajouter
                        </a>
                        <a href="App.php?view=patient">
                            <i class="fas fa-list"></i> Visualiser
                        </a>
                    </div>
                </div>
            </div>
            <?php } ?>
            <!-- Specialités -->
            <?php
                if ($_SESSION['profil']->role == 'admin') {
            ?>
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingspe">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsespe">
                        <i class="fas fa-stethoscope"></i> Specialités
                    </button>
                </h2>
                <div id="collapsespe" class="accordion-collapse collapse" data-bs-parent="#sidebarAccordion">
                    <div class="accordion-body">
                        <a href="App.php?view=createspe">
                            <i class="fas fa-plus text-primary"></i> Ajouter
                        </a>
                        <a href="App.php?view=specialite">
                            <i class="fas fa-list"></i> Visualiser
                        </a>
                    </div>
                </div>
            </div>
            <?php } ?>
            <?php
                if ($_SESSION['profil']->role == 'admin' || $_SESSION['profil']->role == 'medecin') {
            ?>
            <!-- Plannings -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingPlannings">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePlannings">
                        <i class="fas fa-calendar-alt"></i> Plannings
                    </button>
                </h2>
                <div id="collapsePlannings" class="accordion-collapse collapse" data-bs-parent="#sidebarAccordion">
                    <div class="accordion-body">
                        <a href="#">
                            <i class="fas fa-plus text-primary"></i> Ajouter
                        </a>
                        <a href="#">
                            <i class="fas fa-list"></i> Visualiser
                        </a>
                    </div>
                </div>
            </div>
            <?php } ?>

            <!--Rendez vous-->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingrdv">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapserdv">
                        <i class="fas fa-calendar-alt"></i> Rendez-Vous
                    </button>
                </h2>
                <div id="collapserdv" class="accordion-collapse collapse" data-bs-parent="#sidebarAccordion">
                    <div class="accordion-body">
                        <a href="App.php?view=rdv">
                            <i class="fas fa-plus text-primary"></i> Demander
                        </a>
                        <a href="#">
                            <i class="fas fa-list"></i> Visualiser
                        </a>
                    </div>
                </div>
            </div>
            <!--fin rendez vous-->
            <!-- Dossiers -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingDossiers">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDossiers">
                        <i class="fas fa-folder"></i> Dossiers
                    </button>
                </h2>
                <div id="collapseDossiers" class="accordion-collapse collapse" data-bs-parent="#sidebarAccordion">
                    <div class="accordion-body">
                        <a href="#">
                            <i class="fas fa-plus text-primary"></i> Ajouter
                        </a>
                        <a href="#">
                            <i class="fas fa-list"></i> Visualiser
                        </a>
                    </div>
                </div>
            </div>

            <!-- Consultations -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingConsultations">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseConsultations">
                        <i class="fas fa-stethoscope"></i> Consultations
                        <span class="badge-notification ms-2">5</span>
                    </button>
                </h2>
                <div id="collapseConsultations" class="accordion-collapse collapse" data-bs-parent="#sidebarAccordion">
                    <div class="accordion-body">
                        <a href="#">
                            <i class="fas fa-plus text-primary"></i> Ajouter
                        </a>
                        <a href="#">
                            <i class="fas fa-list"></i> Visualiser
                        </a>
                    </div>
                </div>
            </div>

            <!-- IA de préconsultation -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingIA">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseIA">
                        <i class="fas fa-robot"></i> IA Préconsultation
                    </button>
                </h2>
                <div id="collapseIA" class="accordion-collapse collapse" data-bs-parent="#sidebarAccordion">
                    <div class="accordion-body">
                        <a href="#">
                            <i class="fas fa-play-circle"></i> Lancer l'IA
                        </a>
                    </div>
                </div>
            </div>

          <!--visio-->
          <div class="accordion-item">
                <h2 class="accordion-header" id="headingvisio">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsevisio">
                        <i class="fas fa-film"></i> Visioconference
                    </button>
                </h2>
                <div id="collapsevisio" class="accordion-collapse collapse" data-bs-parent="#sidebarAccordion">
                    <div class="accordion-body">
                        <a href="App.php?view=inde">
                            <i class="fas fa-play-circle"></i> Lancer la visio
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Ajouter des effets interactifs supplémentaires
        document.addEventListener('DOMContentLoaded', function() {
            const accordionButtons = document.querySelectorAll('.accordion-button');
            
            accordionButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Ajouter un petit délai pour l'animation
                    setTimeout(() => {
                        const icon = this.querySelector('i');
                        if (icon) {
                            icon.classList.add('fa-beat');
                            setTimeout(() => {
                                icon.classList.remove('fa-beat');
                            }, 500);
                        }
                    }, 50);
                });
            });
            
            // Animation pour les liens
            const links = document.querySelectorAll('.sidebar a');
            links.forEach(link => {
                link.addEventListener('click', function(e) {
                    if (this.getAttribute('href') === '#') {
                        e.preventDefault();
                    }
                    
                    const icon = this.querySelector('i');
                    if (icon) {
                        icon.classList.add('fa-shake');
                        setTimeout(() => {
                            icon.classList.remove('fa-shake');
                        }, 500);
                    }
                });
            });
        });
    </script>