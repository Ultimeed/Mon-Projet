<?php
    $id = $_GET['id'];
    $patient = $patient_model->find($id);
?>
?>

<div class="form-section medecin-section col-md-9 ml-5 my-4" style="border-radius:30px 30px 0 0 ;">
    <div class="row bg-success text-white text-center p-4"><h2>Modifier la patient</h2></div>
    <div class="row py-3" style="background-color:white;">
    <form action="Controllers/PatientController.php?action=update" method="post" id="medecin-form">
            <div class="row">
                <div class="form-group">
                <input type="hidden" name="id_patient" value="<?php echo $patient->id_patient ?>" id="id">
                    <label for="medecin-nom" class="">Nom</label>
                    <input class="form-control" type="text" id="medecin-nom" name="nom_patient" value="<?php echo $patient->nom_patient ?>" required>
                </div>
            </div>

            <div class="row">
                <div class="form-group">
                    <label for="medecin-nom" class="">Email</label>
                    <input class="form-control" type="text" id="medecin-nom" name="email" value="<?php echo $patient->email_patient ?>" required>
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