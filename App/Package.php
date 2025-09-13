<?php
    require_once 'Models/MedecinModel.php';
    require_once 'Models/PatientModel.php';
    require_once 'Models/SpecialiteModel.php';   
    require_once 'Models/UserModel.php';
    
    $user_model = new UserModel();
    $medecin_model = new MedecinModel();
    $patient_model = new PatientModel();
    $specialite_model = new SpecialiteModel();


    session_start();


?>