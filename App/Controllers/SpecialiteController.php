<?php

    require_once '../Package.php';

    $action = $_GET['action'] ?? null;

    if ($action == 'create') {
        $nom = $_POST['nom_spec'];

         $result = $specialite_model->create($nom);

        if ($result === 0) {

            $_SESSION['error'] = 'Echec d\'enregistrement';
            
            header('Location:../App.php?view=createspe');
        }
        else {
            header('Location:../App.php?view=specialite');
            $_SESSION['error'] = 'Specialite cree avec succes';
        }
    }

    elseif ($action == 'delete') {
        $id = $_GET['id'];

        $result = $specialite_model->delete($id);

        if($result === 0){
            $_SESSION['error'] = 'Echec de suppression';
        }
        else {
            $_SESSION['error'] = 'Supprimer avec succes';
        }
        header('Location: ../App.php?view=specialite');
    }

    elseif ($action == 'update') {
        $id = $_POST['id_spe'];
        $nom = $_POST['nom_spe'];
       
        $result  = $specialite_model->update($id, $nom);

        if ($result === 0) {
            $_SESSION['error'] = 'Echec de modification';
            header('Location: ../App.php?view=updatespe'.'&id='.$id);
        } else {
            $_SESSION['error'] = 'Modifier avec succes';
            header('Location: ../App.php?view=specialite');
        }
        

    }
