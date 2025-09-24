
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="Asset/vendor/css/bootstrap.min.css">
    <link rel="stylesheet" href="Asset/vendor/fonts/css/all.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Téléconsultation Médicale</title>
    <style>
        :root {
            --primary: #2a7de1;
            --primary-dark: #1c5bb8;
            --secondary: #4CAF50;
            --secondary-dark: #3d8b40;
            --admin: #f44336;
            --admin-dark: #d32f2f;
            --light-bg: #f8f9fa;
            --border-color: #ddd;
            --text-color: #333;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7ff;
            color: var(--text-color);
            line-height: 1.6;
            padding: 20px;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .containerr {
            background: white;
            border-radius: 10px;
            box-shadow: var(--shadow);
            width: 100%;
            max-width: 800px;
            overflow: hidden;
        }
        
        header {
            background: var(--primary);
            color: white;
            padding: 20px;
            text-align: center;
        }
        
        .logo {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .tabs {
            display: flex;
            border-bottom: 1px solid var(--border-color);
        }
        
        .tab {
            padding: 15px 20px;
            flex: 1;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 500;
        }
        
        .tab:hover {
            background-color: #f0f0f0;
        }
        
        .tab.active {
            border-bottom: 3px solid var(--primary);
            color: var(--primary);
            font-weight: 600;
        }
        
        .tab.patient.active {
            border-bottom-color: var(--primary);
        }
        
        .tab.medecin.active {
            border-bottom-color: var(--secondary);
        }
        
        .tab.admin.active {
            border-bottom-color: var(--admin);
        }
        
        .form-containerr {
            padding: 30px;
        }
        
        .form-section {
            display: none;
        }
        
        .form-section.active {
            display: block;
            animation: fadeIn 1s;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        h2 {
            margin-bottom: 20px;
            color: var(--primary);
            text-align: center;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }
        
        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border-color);
            border-radius: 5px;
            font-size: 16px;
            transition: border 0.3s;
        }
        
        input:focus, select:focus, textarea:focus {
            border-color: var(--primary);
            outline: none;
        }
        
        .checkbox-group {
            display: flex;
            align-items: center;
            margin-top: 10px;
        }
        
        .checkbox-group input {
            width: auto;
            margin-right: 10px;
        }
        
        .row {
            display: flex;
            gap: 15px;
        }
        
        .row .form-group {
            flex: 1;
        }
        
        button {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            width: 100%;
            transition: background-color 0.3s;
        }
        
        button:hover {
            background-color: var(--primary-dark);
        }
        
        .medecin-section button {
            background-color: var(--secondary);
        }
        
        .medecin-section button:hover {
            background-color: var(--secondary-dark);
        }
        
        .admin-section button {
            background-color: var(--admin);
        }
        
        .admin-section button:hover {
            background-color: var(--admin-dark);
        }
        
        .login-link {
            text-align: center;
            margin-top: 20px;
        }
        
        .login-link a {
            color: var(--primary);
            text-decoration: none;
        }
        
        .login-link a:hover {
            text-decoration: underline;
        }
        
        @media (max-width: 768px) {
            .row {
                flex-direction: column;
                gap: 0;
            }
            
            .form-containerr {
                padding: 20px;
            }
        }
    </style>
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #4776E6 0%, #8E54E9 100%);
            --secondary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --card-shadow: 0 15px 35px rgba(50, 50, 93, 0.1), 0 5px 15px rgba(0, 0, 0, 0.07);
        }
        
       
        
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            padding: 2rem;
            width: 100%;
            max-width: 400px;
            transform: translateY(0);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 40px rgba(50, 50, 93, 0.15), 0 8px 20px rgba(0, 0, 0, 0.1);
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .login-header h2 {
            font-weight: 700;
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        .login-header p {
            color: #666;
            font-size: 0.9rem;
        }
        
        .form-control {
            border-radius: 8px;
            padding: 0.75rem 1rem;
            border: 1px solid #e1e5eb;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: #4776E6;
            box-shadow: 0 0 0 0.2rem rgba(71, 118, 230, 0.25);
        }
        
        .input-group-icon {
            position: relative;
        }
        
        .input-group-icon i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #8E54E9;
            z-index: 5;
        }
        
        .input-group-icon .form-control {
            padding-left: 45px;
        }
        
        .btn-login {
            background: var(--primary-gradient);
            border: none;
            border-radius: 8px;
            padding: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s;
        }
        
        .btn-login:hover {
            background: var(--secondary-gradient);
            transform: translateY(-2px);
        }
        
        .additional-links {
            display: flex;
            justify-content: space-between;
            margin-top: 1rem;
            font-size: 0.9rem;
        }
        
        .additional-links a {
            color: #4776E6;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .additional-links a:hover {
            color: #8E54E9;
            text-decoration: underline;
        }
        
        .divider {
            display: flex;
            align-items: center;
            margin: 1.5rem 0;
        }
        
        .divider::before, .divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #e1e5eb;
        }
        
        .divider span {
            padding: 0 1rem;
            color: #666;
            font-size: 0.8rem;
        }
        
        .social-login {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        
        .social-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f5f5f5;
            color: #333;
            transition: all 0.3s;
        }
        
        .social-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .social-btn.google:hover {
            background: #DB4437;
            color: white;
        }
        
        .social-btn.facebook:hover {
            background: #4267B2;
            color: white;
        }
        
        .social-btn.twitter:hover {
            background: #1DA1F2;
            color: white;
        }
    </style>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body class="bg-info">
    <div class="containerr">
        <header>
            <div class="logo">MifiMedic</div>
            <p>Plateforme de téléconsultation médicale</p>
        </header>
        
        <div class="tabs">
            <div class="tab patient active" data-tab="patient">Patient</div>
            <div class="tab admin" data-tab="admin">Medecin</div>
        </div>
        
        <div class="form-container">
            <!-- Formulaire Patient -->
            <div class="form-section patient-section active px-4">
                <h2>Connexion Patient</h2>
                <form id="patient-form" action="App/Controllers/PatientController.php?action=connexion" method="post">
                <div class="mb-3 input-group-icon">
                            <i class="fas fa-envelope"></i>
                            <input type="email" class="form-control" id="emailp" name="login" placeholder="Adresse email" required>
                        </div>
                        
                        <div class="mb-3 input-group-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" class="form-control" id="passwordp" name="password" placeholder="Mot de passe" required>
                        </div>
                        
                        <button type="submit" class="btn  w-100 text-white mb-3">Se connecter</button>
                        
                        <div class="text-center mt-3">
                            <p>Vous n'avez pas de compte? <a href="inscription.php">S'inscrire</a></p>
                        </div>
                </form>
            </div>
            
            <!-- Formulaire Administrateur -->
            <div class="form-section admin-section px-4">
                <h2>Connexion Administrateur</h2>
                <form id="admin-form" method="post" action="App/Controllers/UserController.php?action=connexion">
                        <div class="mb-3 input-group-icon">
                            <i class="fas fa-envelope"></i>
                            <input type="email" class="form-control" id="emaila" name="login" placeholder="Adresse email" required>
                        </div>
                        <div class="mb-3 input-group-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" class="form-control" id="passworda" name="password" placeholder="Mot de passe" required>
                        </div>
                        <button type="submit" class="btn  w-100 text-white mb-3">Se connecter</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Gestion des onglets
            const tabs = document.querySelectorAll('.tab');
            const sections = document.querySelectorAll('.form-section');
            
            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    const target = tab.getAttribute('data-tab');
                    
                    // Mettre à jour les onglets actifs
                    tabs.forEach(t => t.classList.remove('active'));
                    tab.classList.add('active');
                    
                    // Afficher la section correspondante
                    sections.forEach(section => {
                        section.classList.remove('active');
                        if (section.classList.contains(target + '-section')) {
                            section.classList.add('active');
                        }
                    });
                });
            });
            
            // // Validation des formulaires
            // const forms = document.querySelectorAll('form');
            // forms.forEach(form => {
            //     form.addEventListener('submit', function(e) {
            //         e.preventDefault();
                    
                    // Validation basique des mots de passe
                    // const password = this.querySelector('input[type="password"]');
                    // const confirmPassword = this.querySelectorAll('input[type="password"]')[1];
                    
                    // if (password.value !== confirmPassword.value) {
                    //     alert('Les mots de passe ne correspondent pas.');
                    //     return;
                    // }
                    
                    // Simulation d'envoi réussi
                    // alert('Inscription effectuée avec succès! Un email de confirmation a été envoyé.');
                    // this.reset();
                });
        //     });
        // });
    </script>
</body>
</html>