<?php
    $id=$_GET['id'];
    $med = $user_model->find($id);
    $m=$user_model->med();
    $specialite=$specialite_model->findAll();
?>
<div class="col-md-10">
    <div class="row px-5">
    <div class="form-section medecin-section my-4 shadow-lg">
    <div class="row bg-success rounded text-white text-center p-4"><h2>Modifier un Médecin</h2></div>
    <div class="row py-3" style="background-color:white;">
    <form action="Controllers/UserController.php?action=update" method="post" id="medecin-form">
            <div class="row">
                <div class="form-group">
                    <input type="hidden" value="<?php echo $med->id_admin ?>" id="id">
                    <label for="medecin-nom" class="">Nom</label>
                    <input class="form-control" type="text" id="medecin-nom" name="nom_med" value="<?php echo $med->nom ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label for="medecin-email">Email professionnel</label>
                <input class="form-control" type="email" id="medecin-email" name="email_med" value="<?php echo $med->login ?>" required>
            </div>

            <div class="row">
                <div class="form-group">
                    <label for="medecin-password">Mot de passe</label>
                    <input class="form-control" type="password" id="medecin-password" name="pass_med" value="<?php echo $med->password ?>" required>
                </div>
                
            </div>

            <div class="row">
                <div class="form-group">
                    <label for="medecin-specialite">Spécialité</label>
                    <select id="medecin-specialite" class="form-control" name="specialite" required>
                    <option value="<?php echo $med->id_admin ?>" selected><?php echo $med->nom_spec; ?></option>
                        <?php  foreach ($specialite as $i => $specialite) { ?>
                            <option value="<?php echo $specialite->id_spec ?>">
                                <?php echo $specialite->nom_spec?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

            </div>
            <div class="row">
            <div class="form-group">
                    <label for="medecin-specialit">Role</label>
                    <select id="medecin-specialit" class="form-control" name="role" required>
                        <option value="<?php echo $med->id_admin ?>"><?php echo $med->role ?></option>
                        <option value="admin">Aministrateur</option>
                        <option value="medecin">Medecin</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                <input type="submit" value="ENREGISTRER" class="form-control btn btn-success">
                </div>
            </div>
        </form>
    </div>
</div>
    </div>
</div>


