<?php
    $specialite = $specialite_model->findAll();
?>
<div class="col-md-10 px-4">
<div class="container mt-4">
        <div class="row bg-success text-center text-white">
        <h2>Liste des Specialites</h2>
        </div>
        <table id="exampleTable" class="display table-bordered">
            <thead>
                <tr class="bg-success">
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php
                foreach ($specialite as $i => $specialite) {
            ?>
                <tr>
                    <td><?php echo $i+1 ?></td>
                    <td><?php echo $specialite->nom_spec ?></td>
                    <td class="">
                        <a href="<?php echo 'Controllers/SpecialiteController.php?action=delete&id='.$specialite->id_spec ?>">
                            <i class="far fa-trash-alt | text-danger"></i>
                        </a>
                                            
                        <a href="<?php echo 'App.php?view=updatespe&id='.$specialite->id_spec ?>">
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