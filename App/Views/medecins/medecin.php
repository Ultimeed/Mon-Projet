<?php 
    $med = $user_model->findAll();
 ?>
<div class="col-md-10 px-4">
    <div class="container my-4  p-4">
        <div class="row bg-primary text-center text-white mb-3 rounded">
            <h2>Liste des Medecins</h2>
        </div>
        <div style="overflow:auto;">
            <table id="exampleTable" class="display table-bordered">
                <thead>
                    <tr class="bg-primary">
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Specialite</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                        <?php foreach($med as $i=>$med){ ?>
                    <tr>
                            <td><?php echo $i+1 ?></td>
                            <td><?php echo $med->nom ?></td>
                            <td><?php echo $med->nom_spec ?></td>
                            <td><?php echo $med->login ?></td>
                            <td><?php echo $med->role ?></td>
                            <td class="text-center">
                                <a href="<?php echo 'Controllers/UserController.php?action=delete&id='.$med->id_admin ?>">
                                    <i class="fas fa-trash-alt | text-danger mr-5">Supprimer</i>
                                </a>
                                                    
                                <a href="<?php echo 'App.php?view=updatemed&id='.$med->id_admin ?>">
                                    <i class="fas fa-edit text-primary">Modifier</i>
                                </a>
                            </td>
                    </tr>
                    <?php }?>
                </tbody>
            </table>
        </div>    
    </div>
</div>