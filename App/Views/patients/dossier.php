<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dossier Patient</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 20px;
      background: #f9f9f9;
      color: #333;
    }

    .dossier {
      background: white;
      padding: 20px;
      border-radius: 8px;
      max-width: 800px;
      margin: auto;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    h1, h2 {
      color: #006699;
      border-bottom: 2px solid #eee;
      padding-bottom: 4px;
    }

    .section {
      margin: 15px 0;
    }

    .info-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
    }

    .label {
      font-weight: bold;
    }

    .print-btn {
      display: block;
      margin: 20px auto;
      padding: 10px 20px;
      background: #006699;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
    }

    @media print {
      .print-btn {
        display: none;
      }
      body {
        background: white;
      }
    }
  </style>
</head>
<body>
  <div class="dossier">
    <h1>Dossier Patient</h1>

    <div class="section">
      <h2>Informations personnelles</h2>
      <div class="info-grid">
        <div><span class="label">Nom :</span> Dupont</div>
        <div><span class="label">Prénom :</span> Marie</div>
        <div><span class="label">Date de naissance :</span> 12/04/1985</div>
        <div><span class="label">Sexe :</span> F</div>
        <div><span class="label">Téléphone :</span> 06 12 34 56 78</div>
        <div><span class="label">Email :</span> marie.dupont@email.com</div>
      </div>
    </div>

    <div class="section">
      <h2>Historique médical</h2>
      <p>Allergie au pollen, appendicectomie (2010).</p>
      <p>Traitement actuel : Paracétamol 500 mg si douleurs.</p>
    </div>

    <div class="section">
      <h2>Consultations récentes</h2>
      <ul>
        <li><strong>15/09/2025 :</strong> Téléconsultation pour toux persistante. Prescription : sirop antitussif. </li>
        <li><strong>01/06/2025 :</strong> Bilan annuel, RAS.</li>
      </ul>
    </div>

    <div class="section">
      <h2>Documents liés</h2>
      <p>Aucun document enregistré.</p>
    </div>

    <div class="section">
      <h2>Signature</h2>
      <p>Médecin responsable : Dr Martin</p>
      <p>Date : 15/09/2025</p>
    </div>
  </div>

  <button class="print-btn" onclick="window.print()">🖨️ Imprimer</button>
</body>
</html>