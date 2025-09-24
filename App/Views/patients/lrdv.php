<?php
    $id=$_SESSION['profil']->id_patient;
    $rendez=$patient_model->findll($id);
?>
<div class="col-md-10 px-4">
<div class="container my-4 " style="overflow:auto">
        <div class="row bg-success text-center text-white mb-3 rounded">
        <h2>Liste des Rendez-vous</h2>
        </div>
        <table id="exampleTable" class="display table-bordered">
            <thead>
                <tr class="bg-success">
                    <th>ID</th>
                    <th>Date</th>
                    <th>Heure</th>
                    <th>Medecin</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php
                foreach ($rendez as $i => $rendez) {
            ?>
                <tr>
                    <td><?php echo $i+1 ?></td>
                    <td><?php echo $rendez->date_rdv ?></td>
                    <td><?php echo $rendez->heure_rdv ?></td>
                    <td><?php echo $rendez->nom ?></td>
                    <td><?php echo $rendez->etat_rdv ?></td>
                    <td class="">
                        <a href="<?php echo 'Controllers/PatientController.php?action=delete&id='.$rendez->id_rdv ?>">
                            <i class="fas fa-trash-alt | text-danger"></i>
                        </a>                    
                        <a href="<?php echo 'Appe.php?view=updatepat&id='.$rendez->id_rdv ?>">
                            <i class="fas fa-edit text-primary"></i>
                        </a>
                    </td>
                </tr>
                <?php
                    }
                ?>
            </tbody>
        </table>
</div>
</div>