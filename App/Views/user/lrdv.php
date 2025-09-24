<?php
   $id=$_SESSION['profil']->id_admin;
   $med = $user_model->findll($id);
?>
<div class="col-md-10 px-4">
<div class="container my-4 ">
        <div class="row bg-success text-center text-white mb-3 rounded">
        <h2>Liste des Rendez-vous</h2>
        </div>
        <table id="exampleTable" class="display table-bordered">
            <thead>
                <tr class="bg-success">
                    <th>ID</th>
                    <th>Date</th>
                    <th>Heure</th>
                    <th>Patient</th>
                    <th>Medecin</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php
                foreach ($med as $i => $med) {
            ?>
                <tr>
                    <td><?php echo $i+1 ?></td>
                    <td><?php echo $med->date_rdv ?></td>
                    <td><?php echo $med->heure_rdv ?></td>
                    <td><?php echo $med->nom_patient ?></td>
                    <td><?php echo $med->nom ?></td>
                    <td><?php echo $med->etat_rdv ?></td>
                    <td class="">
                       <button class="btn btn-success">Valider</button>
                       <button class="btn btn-danger">Rejeter</button>
                    </td>
                </tr>
                <?php
                    }
                ?>
            </tbody>
        </table>
</div>
</div>