
<?php

    require_once '../Package.php';

    $action = $_GET['action'] ?? null;

    // if ($action == 'create') {
    //     $nom = $_POST['nom_perso'];
    //     $tel = $_POST['tel_perso'];
    //     $ville = $_POST['ville_perso'];
    //     $role =  $_POST['role_perso'];

    //     $password = password_hash($tel, PASSWORD_DEFAULT);
    //     $login = $tel;

    //     $matricule =  Date('Y').'PERSO'.rand(1000, 9999);

    //     $extension = array('png', 'jpg', 'jpeg', 'pdf');

    //     if (!empty($_FILES)) {
    //         $cni = $_FILES['cni_perso'];

    //         $fileName = explode('.', $cni['name']);

    //         if (!in_array(strtolower($fileName[1]), $extension)) {
    //             $_SESSION['error'] = 'Erreur sur l\'extension de la cni';
    //             header('Location: ../App.php?view=createPerso');
    //         }
    //         elseif ($cni['size'] > 3145728) {
    //             $_SESSION['error'] = 'Erreur sur taille du fichier de la cni';
    //             header('Location: ../App.php?view=createPerso');
    //         }
    //     }

    //     if (isset($_POST['id_perso']) && !empty($_POST['id_perso'])) {
    //         $idPerso = $personnel_model->update($_POST['id_perso'], $nom, $tel, $ville, $role);
    //         $_SESSION['error'] = 'Modifier avec succes';
    //     }
    //     else {
    //         $idPerso = $personnel_model->create($nom, $tel, $ville,  $matricule, $login, $password, $role);
    //         $_SESSION['error'] = 'Personnel cree avec succes';
    //     }

    //     if ($idPerso === 0) {
    //         $_SESSION['error'] = 'Echec d\'enregistrement';
    //         header('Location: ../App.php?view=createPerso');
    //     } else {
            
    //         if (!empty($_FILES)) {
    //             $cni = $_FILES['cni_perso'];

    //             $fileName = explode('.', $cni['name']);

    //             if (strtolower($fileName[1]) == 'pdf') {
    //                 $nomCni = 'CNI_'.$idPerso.'_'.$nom.'.pdf';
    //             }
    //             else {
    //                 $nomCni = 'CNI_'.$idPerso.'_'.$nom.'.jpg';
    //             }

    //             $resultCni = $personnel_model->saveFile($idPerso, $nomCni);

    //             if ($resultCni != 0) {
    //                 move_uploaded_file($cni['tmp_name'], '../../Asset/CNI/'.$nomCni );
    //             }

    //         }

    //         header('Location: ../App.php?view=personnel');
    //     }

    // }
    // elseif ($action == 'delete') {
    //     $id = $_GET['id'];

    //     $result = $personnel_model->delete($id);

    //     if ($result === 0) {
    //         $_SESSION['error'] = 'Echec de Suppression';
    //     }
    //     else {
    //         $_SESSION['error'] = 'Supprimer avec succes';
    //     }
    //     header('Location: ../App.php?view=personnel');
    // }

    if ($action == 'connexion') {
        $login = $_POST['login'];
        $password = $_POST['password'];

        $resultLogin = $user_model->findLogin($login,$password);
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
                if ($resultLogin->statut_admin == 1) {
                    $_SESSION['error'] = 'Le Compte est supprimer veuillez contacter l\'admin';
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
        $perso = $resultLogin;
        session_start();
        $perso = $_SESSION['profil'];
        $_SESSION['error'] = 'Aurevoir '.$perso->login;
        session_destroy();
        header('Location:../../index.php');
    }
    elseif ($action == 'create') {
        $nom = $_POST['nom_med'];
        $spec = $_POST['specialite'];
        $login = $_POST['email_med'];
        $role=$_POST['role'];
        $pass = $_POST['pass_med'];

        $result = $user_model->create($login, $nom, $pass, $spec, $role);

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
        $result = $user_model->delete($id);
        if($result === 0){
            $_SESSION['error'] = 'Echec de suppression';
        }
        else {
            $_SESSION['error'] = 'Supprimer avec succes';
        }
        header('Location: ../App.php?view=medecin');
    }

    elseif ($action == 'update') {
        $id = $_POST['id'];
        $nom = $_POST['nom_med'];
        $spec = $_POST['specialite'];
        $login = $_POST['email_med'];
        $pass=$_POST['pass_med'];
        $role=$_POST['role'];
        $result  = $user_model->update($id,$login, $nom, $pass, $spec, $role);
        if ($result === 0) {
            $_SESSION['error'] = 'Echec de modification';
            header('Location: ../App.php?view=updatemed'.'&id='.$id);
        } else {
            $_SESSION['error'] = 'Modifier avec succes';
            header('Location: ../App.php?view=medecin');
        }
    }
    elseif ($action == 'valider') {
        $id = $_GET['id'];
        $result  = $rdv_model->valider($id);
        if ($result === 0) {
            $_SESSION['error'] = 'Echec';
            header('Location: ../App.php?view=medecin'.'&id='.$id);
        } else {
            $email=$_SESSION['profil']->login;
            $_SESSION['error'] = 'Rendez-vous confirmé vous recevrer un mail de confirmation a l\'adresse '.$email;
            header('Location: ../App.php?view=lrdv');
        }
    }
    elseif ($action == 'rejeter') {
        $id = $_GET['id'];
        $result  = $rdv_model->rejeter($id);
        if ($result === 0) {
            $_SESSION['error'] = 'Echec';
            header('Location: ../App.php?view=medecin'.'&id='.$id);
        } else {
            $_SESSION['error'] = 'Vous avez rejeté ce rendez-vous';
            header('Location: ../App.php?view=lrdv');
        }
    }