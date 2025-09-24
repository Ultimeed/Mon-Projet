<?php
    require_once 'Models/PatientModel.php';
    require_once 'Models/SpecialiteModel.php';   
    require_once 'Models/UserModel.php';
    require_once 'Models/RdvModel.php';
    
    $user_model = new UserModel();
    $patient_model = new PatientModel();
    $specialite_model = new SpecialiteModel();
    $rdv_model = new RdvModel();

    session_start();


?>