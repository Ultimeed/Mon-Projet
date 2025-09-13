<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="color-scheme" content="dark" />
  <title>MifiMediC - Téléconsultation Médicale</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .hero {
      background: linear-gradient(rgba(0, 100, 255, 0.5), rgba(0, 100, 255, 0.5)),
                  url("https://via.placeholder.com/1600x600") center/cover no-repeat;
      color: white;
      text-align: center;
      padding: 120px 20px;
    }
    .hero h1 {
      font-size: 3rem;
      font-weight: bold;
    }
    .service-icon {
      font-size: 3rem;
      color: #0d6efd;
    }
    footer {
      background: #0d6efd;
      color: white;
      padding: 30px 0;
      text-align: center;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
    <div class="container">
      <a class="navbar-brand fw-bold text-primary" href="#">MifiMediC</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link active" href="#">Accueil</a></li>
          <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
          <li class="nav-item"><a class="btn btn-success nav-link" href="conn.php">Se connecter</a></li>
          <li class="nav-item"><a class="btn btn-primary ms-2" href="inscription.php">S'inscrire</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero d-flex flex-column justify-content-center align-items-center">
    <h1>Votre santé, à portée de clic</h1>
    <p class="lead mt-3">Consultez un médecin en ligne en toute sécurité, où que vous soyez.</p>
    <a href="inscription.php" class="btn btn-light btn-lg mt-4">Rejoignez Nous</a>
  </section>

  <!-- Services -->
  <section id="services" class="container py-5">
    <div class="text-center mb-5">
      <h2 class="fw-bold">Nos Services</h2>
      <p class="text-muted">Une solution complète pour vos besoins de santé.</p>
    </div>
    <div class="row g-4">
      <div class="col-md-4 text-center">
        <div class="service-icon mb-3">💻</div>
        <h5>Consultations en ligne</h5>
        <p>Accédez à des médecins généralistes et spécialistes depuis chez vous.</p>
      </div>
      <div class="col-md-4 text-center">
        <div class="service-icon mb-3">📄</div>
        <h5>Ordonnances</h5>
        <p>Recevez vos prescriptions médicales directement en ligne et en pharmacie.</p>
      </div>
      <div class="col-md-4 text-center">
        <div class="service-icon mb-3">📅</div>
        <h5>Prise de rendez-vous</h5>
        <p>Planifiez vos consultations en quelques clics, selon vos disponibilités.</p>
      </div>
    </div>
  </section>

 

  <!-- Footer -->
  <footer>
    <div class="container">
      <p>&copy; 2025 MifiMediC. Tous droits réservés.</p>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>