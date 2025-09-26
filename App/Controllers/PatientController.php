<?php

    require_once '../Package.php';

    $action = $_GET['action'] ?? null;

    if ($action == 'create') {
        $nom = $_POST['nom_patient'];
        $email = $_POST['email_patient'];
        $pass = $_POST['password_patient'];
        $age=$_POST['date'];
        $sex=['sex'];
        $result = $patient_model->create($email,$nom,$pass,$age,$sex);

        if ($result === 0) {

            $_SESSION['error'] = 'Echec d\'enregistrement';
            
            header('Location:  App.php?view=createpat');
        }
        else {
            $_SESSION['error'] = 'Compte cree avec succes';
            header('Location: ../App.php?view=patient');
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
        header('Location: ../App.php?view=patient');
    }

    elseif ($action == 'update') {
        $id = $_POST['id_patient'];
        $nom = $_POST['nom_patient'];
        $email = $_POST['email'];

        $result  = $patient_model->update($id, $nom, $email);

        if ($result === 0) {
            $_SESSION['error'] = 'Echec de modification';
            header('Location: ../App.php?view=updatemed'.'&id='.$id);
        } else {
            $_SESSION['error'] = 'Modifier avec succes';
            header('Location: ../App.php?view=patient');
        }
        

    }
    if ($action == 'connexion') {
        $login = $_POST['login'];
        $password = $_POST['password'];

        $resultLogin = $patient_model->findLogin($login,$password);
        if (!$resultLogin) {
            $_SESSION['error'] = 'Erreur Login ou mot de passe';
             header('Location: ../../conn.php');
        }
        // else {
        //     $resultPassword = password_verify($password, $resultLogin->password);
            // var_dump($resultPassword);die();
        //     if (!$resultPassword) {
        //         $_SESSION['error'] = 'Erreur password';
        //          header('Location: ../../index.php');
        //     }
            else {
                if ($resultLogin->statut_patient == 1) {
                    $_SESSION['error'] = 'Le Compte est supprimer veuillez contacter l\'admin';
                     header('Location: ../../conn.php');
                }
                else {
                    $perso = $resultLogin;
                    session_start();
                    $_SESSION['profil'] = $perso;
                    $_SESSION['error'] = 'Bienvenu '.$perso->nom;
                    header('Location: ../Appe.php?view=dashboard');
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