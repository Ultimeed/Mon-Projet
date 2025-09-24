<?php

    require_once '../Package.php';

    $action = $_GET['action'] ?? null;

    if ($action == 'create') {
        $nom = $_POST['nom_med'];
        $spec = $_POST['spec_med'];
        $email = $_POST['email_med'];
        $pass = $_POST['pass_med'];

        $result = $medecin_model->create($nom, $email, $pass, $spec);

        if ($result === 0) {

            $_SESSION['error'] = 'Echec d\'enregistrement';
            
            header('Location:../App.php?view=createmed');
        }
        else {
            $_SESSION['error'] = 'Medecin cree avec succes';
            header('Location:../App.php?view=medecin');
        }
    }

    elseif ($action == 'delete') {
        $id = $_GET['id'];

        $result = $medecin_model->delete($id);

        if($result === 0){
            $_SESSION['error'] = 'Echec de suppression';
        }
        else {
            $_SESSION['error'] = 'Supprimer avec succes';
        }
        header('Location: ../App.php?view=medecin');
    }

    elseif ($action == 'update') {
        $id = $_POST['id_med'];
        $nom = $_POST['nom_med'];
        $spec = $_POST['spec_med'];
        $email = $_POST['email'];
        $pass=$_POST['pass_med'];

        $result  = $medecin_model->update($id, $nom, $spec, $email,$pass);

        if ($result === 0) {
            $_SESSION['error'] = 'Echec de modification';
            header('Location: ../App.php?view=updatemed'.'&id='.$id);
        } else {
            $_SESSION['error'] = 'Modifier avec succes';
            header('Location: ../App.php?view=medecin');
        }
        

    }
    
    if ($action == 'connexion') {
        $login = $_POST['login'];
        $password = $_POST['password'];

        $resultLogin = $user_model->findLogin($login,$password);
        if (!$resultLogin) {
            $_SESSION['error'] = 'Erreur Login ou mot de passe';
             header('Location: ../../conn.php');
        }
        
            else {
                if ($resultLogin->statut_admin == 1) {
                    $_SESSION['error'] = 'Le personnel est supprimer veuillez contacter l\'admin';
                     header('Location: ../../conn.php');
                }
                else {
                    $perso = $resultLogin;
                    session_start();
                    $_SESSION['profil'] = $perso;
                    $_SESSION['error'] = 'Bienvenu '.$perso->nom;
                    header('Location: ../App.php?view=dashboard');
                }
            }
        }
    

    elseif ($action == 'deconnexion') {
        session_start();
        $perso = $_SESSION['profil'];
        $_SESSION['error'] = 'Aurevoir '.$perso->login;
        session_destroy();
        header('Location:../../index.php');
    }
