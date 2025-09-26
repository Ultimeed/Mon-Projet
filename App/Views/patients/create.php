<div class="form-section medecin-section col-md-9 ml-5 my-4" style="border-radius:30px 30px 0 0 ;">
    <div class="row bg-success text-white text-center p-4"><h2>Enregistrer un Patient</h2></div>
    <div class="row py-3" style="background-color:white;">
    <form action="Controllers/PatientController.php?action=create" method="post" id="medecin-form">
            <div class="row">
                <div class="form-group">
                    <label for="patient-nom" class="">Nom</label>
                    <input class="form-control" type="text" id="patient-nom" name="nom_patient" required>
                </div>
            </div>
            <div class="row">
                <div class="form-group">
                    <label for="patient-nom" class="">Date de Naissance</label>
                    <input class="form-control" type="date" id="patient-date" name="date" required>
                </div>
            </div>
            <div class="row">
                <div class="form-group">
                    <label for="patient-sex" >Sexe</label>
                    <select name="sex" id="patient-sex" class="form-control">
                        <option value="h">Homme</option>
                        <option value="f">Femme</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label for="medecin-email">Email</label>
                <input class="form-control" type="email" id="medecin-email" name="email_patient" required>
            </div>

            <div class="row">
                <div class="form-group">
                    <label for="medecin-password">Mot de passe</label>
                    <input class="form-control" type="password" id="medecin-password" name="password_patient" required>
                </div>
                <div class="form-group">
                    <label for="medecin-confirm-password">Confirmer le mot de passe</label>
                    <input class="form-control" type="password" id="medecin-confirm-password" required>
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