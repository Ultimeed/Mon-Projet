<?php

    require_once '../Package.php';

    $action = $_GET['action'] ?? null;

    if ($action == 'create') {
        $nom = $_POST['nom_patient'];
        $email = $_POST['email_patient'];
        $pass = $_POST['password_patient'];
        $age= $_POST['age'];
        $sex= $_POST['sexe'];
        $result = $patient_model->create($email,$nom,$pass,$age,$sex);
        if ($result === 0) {

            $_SESSION['error'] = 'Echec d\'enregistrement';
            
            header('Location: inscription.php');
        }
        else {
            $_SESSION['error'] = 'Compte cree avec success';
            header('Location: ../../conn.php');
        }
    }
