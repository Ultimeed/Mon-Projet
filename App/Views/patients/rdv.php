<?php 
$specialite= $specialite_model->findAll();
$med=$user_model->med();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>MediConnect - Prendre Rendez-vous</title>
  <!-- Bootstrap CSS -->
  <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"> -->
  <style>
    .form-container {
      max-width: 800px;
      margin: 100px auto;
      border-radius: 8px;
      padding: 40px;
      box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>
<!-- formulaire -->
  <section class="form-container bg-light">
    <h2 class="fw-bold text-center mb-4">Prendre un rendez-vous</h2>
    <form id="rdvForm" action="Controllers/RdvController.php?action=create" method="post">
      <div class="row g-3">
        <div class="col-md-6">
          <input type="hidden" name="id" value="<?php $perso = $_SESSION['profil']; echo $perso->id_patient ?>">
        </div>
        

        <div class="row">

        <div class="col-md-6">
            <label for="spec">Medecin</label>
            <select id="specialtySelect" class="form-select" name="medecin" required>
              <option value="">Choisir un medecin</option>
              <?php foreach ($med as $i => $med) { ?>
                <option value="<?php echo $med->id_admin ?>"><?php echo $med->nom;echo '  ('.$med->nom_spec.')'?></option>
              <?php } ?>
            </select>
          </div>
          
        </div>
        

        <div class="col-md-3">
          <label for="date" class="form-label">Date</label>
          <input type="date" class="form-control" id="date" name="date" required>
        </div>
        <div class="col-md-3">
          <label for="heure" class="form-label">Heure</label>
          <input type="time" class="form-control" id="heure" name="heure" required>
        </div>
        <div class="col-12">
          <label for="message" class="form-label">Message (facultatif)</label>
          <textarea class="form-control" id="message" rows="4" placeholder="Ajoutez des précisions si nécessaire"></textarea>
        </div>
      </div>
      <div class="text-center mt-4">
        <button type="submit" class="btn btn-primary btn-lg">Confirmer le rendez-vous</button>
      </div>
    </form>
  </section>


  <!-- Modal confirmation -->
  <div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="confirmationLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title" id="confirmationLabel">Rendez-vous confirmé ✅</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body">
          Merci <span id="nomClient"></span>. Votre rendez-vous a bien été enregistré.<br>
          Nous vous enverrons un mail de confirmation à <span id="emailClient"></span>.
        </div>
        <div class="modal-footer">
          <a href="App.php?view=dashboard" class="btn btn-primary">Retour à l’accueil</a>
        </div>
      </div>
    </div>
  </div>


  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
 <script>
  document.getElementById('date').min = new Date().toISOString().split('T')[0];
 </script>
  <!-- <script>
    document.getElementById('date').min = new Date().toISOString().split('T')[0];
    const form = document.getElementById("rdvForm");
    const modal = new bootstrap.Modal(document.getElementById("confirmationModal"));
    const nomClient = document.getElementById("nomClient");
    const emailClient = document.getElementById("emailClient");

    form.addEventListener("submit", function(e) {
      e.preventDefault();
      
      modal.show();
      form.reset();
    });
  </script> -->
</body>
</html>