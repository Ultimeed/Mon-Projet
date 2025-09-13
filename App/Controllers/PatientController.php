<?php

    require_once '../Package.php';

    $action = $_GET['action'] ?? null;

    if ($action == 'create') {
        $nom = $_POST['log_patient'];
        $email = $_POST['email_patient'];
        $pass = $_POST['password_patient'];
        $role = $_POST['role_pat'];
        $result = $patient_model->create($nom,$email,$pass,$role);

        if ($result === 0) {

            $_SESSION['error'] = 'Echec d\'enregistrement';
            
            header('Location: inscription.php');
        }
        else {
            $_SESSION['error'] = 'Compte cree avec succes';
            header('Location: conn.php');
        }
    }

    elseif ($action == 'delete') {
        $id = $_GET['id'];

        $result = $patient_model->delete($id);

        if($result === 0){
            $_SESSION['error'] = 'Echec de suppression';
        }
        else {
            $_SESSION['error'] = 'Supprimer avec succes';
        }
        header('Location: ../App.php?view=patiente');
    }

    elseif ($action == 'update') {
        $id = $_POST['id_patient'];
        $nom = $_POST['nom_patient'];
        $dossier = $_POST['dossier_patient'];
        $email = $_POST['email'];
        $pass=$_POST['pass_patientm'];

        $result  = $medecin_model->update($id, $nom, $dossier, $email,$pass);

        if ($result === 0) {
            $_SESSION['error'] = 'Echec de modification';
            header('Location: ../App.php?view=updatemed'.'&id='.$id);
        } else {
            $_SESSION['error'] = 'Modifier avec succes';
            header('Location: ../App.php?view=medecin');
        }
        

    }
