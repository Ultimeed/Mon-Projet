<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>MediConnect - Prendre Rendez-vous</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f8f9fa;
    }
    .form-container {
      max-width: 800px;
      margin: 100px auto;
      background: #fff;
      border-radius: 8px;
      padding: 40px;
      box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
    }
    footer {
      background: #0d6efd;
      color: white;
      padding: 20px 0;
      text-align: center;
      margin-top: 50px;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
    <div class="container">
      <a class="navbar-brand fw-bold text-primary" href="index.html">MediConnect</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="index.html">Accueil</a></li>
          <li class="nav-item"><a class="nav-link" href="index.html#services">Services</a></li>
          <li class="nav-item"><a class="nav-link" href="index.html#temoignages">Témoignages</a></li>
          <li class="nav-item"><a class="btn btn-primary ms-2" href="#">Prendre RDV</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Formulaire -->
  <section class="form-container">
    <h2 class="fw-bold text-center mb-4">Prendre un rendez-vous</h2>
    <form id="rdvForm">
      <div class="row g-3">
        <div class="col-md-6">
          <label for="prenom" class="form-label">Prénom</label>
          <input type="text" class="form-control" id="prenom" placeholder="Votre prénom" required>
        </div>
        <div class="col-md-6">
          <label for="nom" class="form-label">Nom</label>
          <input type="text" class="form-control" id="nom" placeholder="Votre nom" required>
        </div>
        <div class="col-md-6">
          <label for="email" class="form-label">E-mail</label>
          <input type="email" class="form-control" id="email" placeholder="exemple@email.com" required>
        </div>
        <div class="col-md-6">
          <label for="telephone" class="form-label">Téléphone</label>
          <input type="tel" class="form-control" id="telephone" placeholder="+33 6 12 34 56 78" required>
        </div>
        <div class="col-md-6">
          <label for="specialite" class="form-label">Spécialité médicale</label>
          <select id="specialite" class="form-select" required>
            <option value="" selected disabled>Choisir une spécialité</option>
            <option>Médecin généraliste</option>
            <option>Pédiatrie</option>
            <option>Cardiologie</option>
            <option>Dermatologie</option>
            <option>Gynécologie</option>
          </select>
        </div>
        <div class="col-md-3">
          <label for="date" class="form-label">Date</label>
          <input type="date" class="form-control" id="date" required>
        </div>
        <div class="col-md-3">
          <label for="heure" class="form-label">Heure</label>
          <input type="time" class="form-control" id="heure" required>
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
          <a href="index.html" class="btn btn-primary">Retour à l’accueil</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer>
    <div class="container">
      <p>&copy; 2025 MediConnect. Tous droits réservés.</p>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const form = document.getElementById("rdvForm");
    const modal = new bootstrap.Modal(document.getElementById("confirmationModal"));
    const nomClient = document.getElementById("nomClient");
    const emailClient = document.getElementById("emailClient");

    form.addEventListener("submit", function(e) {
      e.preventDefault();
      nomClient.textContent = document.getElementById("prenom").value + " " + document.getElementById("nom").value;
      emailClient.textContent = document.getElementById("email").value;
      modal.show();
      form.reset();
    });
  </script>
</body>
</html>