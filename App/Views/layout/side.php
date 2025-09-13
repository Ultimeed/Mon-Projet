<div id="sidebar" class="col-md-2   sidebar"  >
           
            <ul class="list-unstyled components">
                <li>
                    <a href="App.php?view=dashboard" class="active">
                        <i class="fas fa-tachometer-alt"></i>
                        Tableau de bord
                    </a>
                </li>
                <!-- medecin -->
                <div class="row  mt-2 rounded" id="headingTwo">
                    <div class="col-md-10">
                        <div class=""></div>
                        <a href="#" class="text-white">
                            <i class="fas fa-briefcase " data-toggle="collapse" data-target="#collapseInstitut" aria-expanded="false" aria-controls="collapseInstitut"></i>
                            <button class=" btn collapsed titre" data-toggle="collapse" data-target="#collapseInstitut" aria-expanded="false" aria-controls="collapseInstitut">
                                Institut
                            </button>
                        </a>
                    </div>
                    <div class="col-md-2">
                        <i class="fas fa-angle-right text-white"></i>
                    </div>
                </div>
                    <div id="collapseInstitut" class="collapse mt-2 text-white rounded p-2 m-2" aria-labelledby="headingTwo" data-parent="#sidebar">
                        <div href="#">
                            <a href="App.php?view=createmed" class="text-white">
                                <i class="fas fa-plus ml-3 "></i>
                                <span class="ml-3 titre">Ajouter un Medecin</span>
                            </a>
                        </div>
                    </div>
                <div id="collapseInstitut" class="collapse mt-2 text-white rounded p-2 m-2" aria-labelledby="headingTwo" data-parent="#sidebar">
                    <div href="#">
                        <a href="App.php?view=medecin" class="text-white">
                            <i class="fas fa-plus ml-3 "></i>
                            <span class="ml-3 titre">Liste des Medecins</span>
                        </a>
                    </div>
                </div>
                <!-- fin medeccin -->

                <li>
                    <a href="#">
                        <i class="fas fa-users"></i>
                        Patients
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i class="fas fa-video"></i>
                        Consultations
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i class="fas fa-brain"></i>
                        IA de pré-consultation
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i class="fas fa-calendar-alt"></i>
                        Planning
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i class="fas fa-cog"></i>
                        Paramètres
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i class="fas fa-sign-out-alt"></i>
                        Déconnexion
                    </a>
                </li>
            </ul>
</div>