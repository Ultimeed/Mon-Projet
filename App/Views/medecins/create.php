<div class="col-md-10">
    <div class="row px-5">
    <div class="form-section medecin-section my-4 shadow-lg" style="border-radius:30px 30px 0 0 ;">
    <div class="row bg-success text-white text-center p-4"><h2>Enregistrer un Médecin</h2></div>
    <div class="row py-3" style="background-color:white;">
    <form action="Controllers/MedecinController.php?action=create" method="post" id="medecin-form">
            <div class="row">
                <div class="form-group">
                    <label for="medecin-nom" class="">Nom</label>
                    <input class="form-control" type="text" id="medecin-nom" name="nom_med" required>
                </div>
            </div>

            <div class="form-group">
                <label for="medecin-email">Email professionnel</label>
                <input class="form-control" type="email" id="medecin-email" name="email_med" required>
            </div>

            <div class="row">
                <div class="form-group">
                    <label for="medecin-password">Mot de passe</label>
                    <input class="form-control" type="password" id="medecin-password" name="pass_med" required>
                </div>
                <div class="form-group">
                    <label for="medecin-confirm-password">Confirmer le mot de passe</label>
                    <input class="form-control" type="password" id="medecin-confirm-password" required>
                </div>
            </div>

            <div class="row">
                <div class="form-group">
                    <label for="medecin-specialite">Spécialité</label>
                    <select id="medecin-specialite" class="form-control" name="spec_med" required>
                        <option value="">Sélectionnez une spécialité</option>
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


