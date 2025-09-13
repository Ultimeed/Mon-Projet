<div class="form-section medecin-section col-md-9 ml-5 my-4" style="border-radius:30px 30px 0 0 ;">
    <div class="row bg-success text-white text-center p-4"><h2>Enregistrer une specialite</h2></div>
    <div class="row py-3" style="background-color:white;">
    <form action="Controllers/SpecialiteController.php?action=create" method="post" id="medecin-form">
            <div class="row">
                <div class="form-group">
                    <label for="medecin-nom" class="">Nom</label>
                    <input class="form-control" type="text" id="medecin-nom" name="nom_spec" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                <input type="submit" value="ENREGISTRER" class="form-control btn btn-success">
                </div>
            </div>
            </div>
            
        </form>
    </div>
</div>