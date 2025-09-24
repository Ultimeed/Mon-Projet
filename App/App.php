<?php
    require_once 'Package.php';
    require_once 'Views/layout/Message.php';
    

    // $profil = null;

    // if (isset($_SESSION['profil']) == false) {
    //     $msg = 'Tentative de connexion';
    //     header('Location:../index.php?error='.$msg);
    // }

    $error =null;
 
    if (isset($_SESSION['error']) == true) {
        
        $message = new Message();

        $message->getMessage($_SESSION['error']);
        unset($_SESSION['error']);
    }

    $view = null;
    if (isset($_GET['view']) == true) {
        $view = $_GET['view'];
    }

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="color-scheme" content="dark" />
        <title>Dashboard Layout</title>
        <link rel="stylesheet" href="../Asset/vendor/css/bootstrap.min.css">
        <link rel="stylesheet" href="../Asset/vendor/fonts/css/all.min.css">
        <link rel="stylesheet" href="jj.css">
        <link rel="stylesheet" href="../Asset/vendor/css/dataTables.bootstrap4.min.css">
        <link rel="stylesheet" href="../Asset/vendor/css/jquery-te-1.4.0.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    </head>

    <body>
        <div class="container-fluid">
            <div class="row hospital-header p-3">
                <?php
                    include('Views/layout/nav.php');
                ?>
            </div>
            <div class="row bg-success">
                <?php
                    include('Views/layout/dise.php');
                    
                    if ($view == null || $view == 'dashboard') {
                        include('Views/layout/dashboard.php');
                    }
                    elseif ($view == 'medecin') {
                        include('Views/medecins/medecin.php');
                    }
                    elseif ($view == 'createmed') {
                        include('Views/medecins/create.php');
                    }
                    elseif ($view == 'updatemed') {
                        include('Views/medecins/update.php');
                    }

                    // patient

                    elseif ($view == 'patient') {
                        include('Views/patients/patient.php');
                    }
                    elseif ($view == 'createpat') {
                        include('Views/patients/create.php');
                    }
                    elseif ($view == 'updatepat') {
                        include('Views/patients/update.php');
                    }
                    //specialite
                    elseif ($view == 'specialite') {
                        include('Views/specialites/specialite.php');
                    }
                    elseif ($view == 'createspe') {
                        include('Views/specialites/create.php');
                    }
                    elseif ($view == 'updatespe') {
                        include('Views/specialites/update.php');
                    }

                    elseif ($view == 'inde') {
                        include('Views/layout/inde.html');
                    }
                    //rdv
                    elseif ($view == 'rdv') {
                        include('Views/user/rdv.php');
                    }
                    elseif ($view == 'lrdv') {
                        include('Views/user/lrdv.php');
                    }
                    // include('Views/layout/footer.php');

                ?>
            </div>
        </div>
        <script src="../Asset/vendor/jquery-ui-1.12.1/external/jquery/jquery.js"></script>
        <script src="../Asset/vendor/js/bootstrap.min.js"></script>
        <script src="../Asset/vendor/js/jquery-te-1.4.0.min.js"></script>
        <script src="../Asset/vendor/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="jqu.js"></script>
    
    </body>
</html>