<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="Asset/vendor/css/bootstrap.min.css">
    <link rel="stylesheet" href="Asset/vendor/fonts/css/all.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enregistrement Patient | Application</title>
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #4776E6 0%, #8E54E9 100%);
            --secondary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --success-gradient: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
            --card-shadow: 0 15px 35px rgba(50, 50, 93, 0.1), 0 5px 15px rgba(0, 0, 0, 0.07);
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
            position: relative;
            padding: 20px 0;
        }
        
        body::before {
            content: "";
            
        }
        
        .patient-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
            width: 100%;
            max-width: 800px;
            transform: translateY(0);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .patient-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 40px rgba(50, 50, 93, 0.15), 0 8px 20px rgba(0, 0, 0, 0.1);
        }
        
        .card-header {
            background: var(--success-gradient);
            color: white;
            text-align: center;
            padding: 1.5rem;
        }
        
        .card-header h2 {
            font-weight: 700;
            margin-bottom: 0;
            font-size: 1.8rem;
        }
        
        .card-body {
            padding: 2rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }
        
        .form-group label {
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
            display: block;
        }
        
        .form-control {
            border-radius: 8px;
            padding: 0.75rem 1rem;
            border: 1px solid #e1e5eb;
            transition: all 0.3s;
            width: 100%;
        }
        
        .form-control:focus {
            border-color: #2ecc71;
            box-shadow: 0 0 0 0.2rem rgba(46, 204, 113, 0.25);
        }
        
        .input-group-icon {
            position: relative;
        }
        
        .input-group-icon i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #27ae60;
            z-index: 5;
        }
        
        .input-group-icon .form-control {
            padding-left: 45px;
        }
        
        .btn-submit {
            background: var(--success-gradient);
            border: none;
            border-radius: 8px;
            padding: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s;
            color: white;
            width: 100%;
            margin-top: 1rem;
        }
        
        .btn-submit:hover {
            background: linear-gradient(135deg, #27ae60 0%, #219653 100%);
            transform: translateY(-2px);
            color: white;
        }
        
        .row {
            display: flex;
            flex-wrap: wrap;
            margin-right: -15px;
            margin-left: -15px;
        }
        
        .col-md-6 {
            flex: 0 0 50%;
            max-width: 50%;
            padding-right: 15px;
            padding-left: 15px;
        }
        
        @media (max-width: 768px) {
            .col-md-6 {
                flex: 0 0 100%;
                max-width: 100%;
            }
            
            .patient-card {
                margin: 0 15px;
            }
        }
        
        .password-match {
            font-size: 0.85rem;
            margin-top: 0.25rem;
            display: none;
        }
        
        .password-match.valid {
            color: #27ae60;
            display: block;
        }
        
        .password-match.invalid {
            color: #e74c3c;
            display: block;
        }
    </style>
</head>
<body class="bg-info">
    <div class="patient-card">
        <div class="card-header">
            <h2><i class="fas fa-user-plus mr-2"></i>Creer votre compte</h2>
        </div>
        
        <div class="card-body">
            <form action="App/Controllers/InscriptionController.php?action=create" method="post" id="medecin-form">

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group input-group-icon">
                            <i class="fas fa-user mt-3"></i>
                            <label for="medecin-nom">Nom</label>
                            <input class="form-control" type="text" id="medecin-nom" placeholder="Entrez votre nom" name="nom_patient" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group input-group-icon">
                            <label for="medecin-nom">Date de Naissance</label>
                            <input class="form-control" type="date" id="medecin-nom" name="age" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group input-group-icon">
                            <!-- <i class="fas fa-user mt-3"></i> -->
                            <label for="patient_sexe">Sexe</label>
                            <select name="sexe" class="form-control" id="patient_sexe">
                                <option value="h">Homme</option>
                                <option value="f">Femme</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group input-group-icon">
                            <i class="fas fa-envelope mt-3"></i>
                            <label for="medecin-email">Email</label>
                            <input class="form-control" type="email" id="medecin-email" name="email_patient" placeholder="Adresse email" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group input-group-icon">
                            <i class="fas fa-lock mt-3"></i>
                            <label for="medecin-password">Mot de passe</label>
                            <input class="form-control" type="password" id="medecin-password" name="password_patient" placeholder="Créez un mot de passe" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group input-group-icon">
                            
                            <label for="medecin-confirm-password">Confirmer le mot de passe</label>
                            <i class="fas fa-lock mt-3"></i>
                            <input class="form-control" type="password" name="passconfirm" id="medecin-confirm-password" placeholder="Confirmez le mot de passe" required>
                            <div class="password-match" id="password-match-message"></div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-user-plus mr-2"></i>S'inscrire
                        </button>
                    </div>
                </div><span>Vous avez deja un compte ? </span>
                <a href="conn.php">Se Connecter</a>
            </form>
        </div>
    </div>

    <script>
        // Vérification de la correspondance des mots de passe
        document.addEventListener('DOMContentLoaded', function() {
            const password = document.getElementById('medecin-password');
            const confirmPassword = document.getElementById('medecin-confirm-password');
            const message = document.getElementById('password-match-message');
            
            function validatePassword() {
                if (password.value !== confirmPassword.value) {
                    message.innerHTML = 'Les mots de passe ne correspondent pas';
                    message.classList.remove('valid');
                    message.classList.add('invalid');
                } else if (password.value === '' && confirmPassword.value === '') {
                    message.innerHTML = '';
                    message.classList.remove('valid');
                    message.classList.remove('invalid');
                } else {
                    message.innerHTML = 'Les mots de passe correspondent';
                    message.classList.remove('invalid');
                    message.classList.add('valid');
                }
            }
            
            password.addEventListener('input', validatePassword);
            confirmPassword.addEventListener('input', validatePassword);
            
            // Validation du formulaire
            document.getElementById('medecin-form').addEventListener('submit', function(e) {
                if (password.value !== confirmPassword.value) {
                    e.preventDefault();
                    alert('Les mots de passe ne correspondent pas. Veuillez corriger cela avant de soumettre le formulaire.');
                }
            });
        });
    </script>
</body>
</html>