<?php

    require_once '../Package.php';

    $action = $_GET['action'] ?? null;

    if ($action == 'create') {
        $id = $_POST['id'];
        $medecin = $_POST['medecin'];
        $date = $_POST['date'];
        $heure = $_POST['heure'];

         $result = $rdv_model->create($date,$heure,$medecin,$id);

        if ($result === 0) {

            $_SESSION['error'] = 'Echec d\'enregistrement';
            
            header('Location:../Appe.php?view=rdv');
        }else {
            $_SESSION['error'] = 'RDV confirmé';
            
            header('Location:../Appe.php?view=dashboard');
        }
    }

    elseif($action == 'createe') {
        $id = $_POST['id'];
        $medecin = $_POST['medecin'];
        $date = $_POST['date'];
        $heure = $_POST['heure'];

         $result = $rdv_model->create($date,$heure,$medecin,$id);

        if ($result === 0) {

            $_SESSION['error'] = 'Echec d\'enregistrement';
            
            header('Location:../App.php?view=rdv');
        }else {
            $_SESSION['error'] = 'RDV confirmé';
            
            header('Location:../App.php?view=dashboard');
        }
    }

    elseif ($action == 'delete') {
        $id = $_GET['id'];

        $result = $rdv_model->delete($id);

        if($result === 0){
            $_SESSION['error'] = 'Echec de suppression';
        }
        else {
            $_SESSION['error'] = 'Supprimer avec succes';
        }
        header('Location: ../Appe.php?view=specialite');
    }

    elseif ($action == 'update') {
        $id = $_POST['id'];
        $medecin = $_POST['medecin'];
        $date = $_POST['date'];
        $heure = $_POST['heure'];
       
        $result = $rdv_model->update($date,$heure,$medecin,$id);

        if ($result === 0) {
            $_SESSION['error'] = 'Echec de modification';
            header('Location: ../App.php?view=updatespe'.'&id='.$id);
        } else {
            $_SESSION['error'] = 'Modifier avec succes';
            header('Location: ../Appe.php?view=specialite');
        }
        

    }
