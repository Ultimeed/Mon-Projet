<div class="row bg-primary">
    <div class="col-md-2 ">
        <i class="fab fa-cloudscale text-white"></i>
        <span class="text-white ">ENVOL</span>
    </div>
    <div class="col-md-2 ">
        <i class="fas fa-list text-white  btn tata"></i>
    </div>
    <div class="col-md-6">
        <span class="text-white">
            <?php 
                echo $_SESSION['profil']->nom_perso;

                $cni = $_SESSION['profil']->cni_perso;

                if ($cni == null || $cni == '') {
                    echo 'Aucune CNI';
                }
                else {
                    $fileName = explode('.', $cni);

                    if ($fileName[1] == 'jpg') {
                        ?>
                            <img src="<?php echo '../Asset/CNI/'.$_SESSION['profil']->cni_perso ?>" alt="Error" width="30" height="30">
                        <?php
                    }
                    else {
                        ?>

                            <embed src="<?php echo '../Asset/CNI/'.$_SESSION['profil']->cni_perso ?>" type="application/pdf" width="30" height="30">
                        <?php
                    }
                }


            ?>
        </span>
    </div>
    <div class="offset-1">
        <i class="fas fa-user text-white"></i>&nbsp;&nbsp;
        <i class="fas fa-bell text-white"></i>

        <a href="Controllers/PersonnelController.php?action=deconnexion">
           
            <i class="fas fa-power-off text-white"></i>
        </a>
    </div>
</div>