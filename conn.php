<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="Asset/vendor/css/bootstrap.min.css">
    <link rel="stylesheet" href="Asset/vendor/fonts/css/all.min.css">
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
<body class="bg-info" >
    <div class="container-fluid" style="height: 100vh;">
        <div class="row justify-content-center align-items-center" style="height: 100%;">
        
        <div class="login-card">
                    <div class="login-header">
                        <h2>Content de vous revoir</h2>
                        <p>Connectez-vous pour accéder à votre compte</p>
                    </div>
                    
                    <form method="post" action="App/Controllers/UserController.php?action=connexion">
                        <div class="mb-3 input-group-icon">
                            <i class="fas fa-envelope"></i>
                            <input type="email" class="form-control" id="email" name="login" placeholder="Adresse email" required>
                        </div>
                        
                        <div class="mb-3 input-group-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Mot de passe" required>
                        </div>
                        
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember">
                            <label class="form-check-label" for="remember">Se souvenir de moi</label>
                            <a href="#" class="float-end">Mot de passe oublié?</a>
                        </div>
                        
                        <button type="submit" class="btn btn-login w-100 text-white mb-3">Se connecter</button>
                        
                        <div class="divider">
                            <span>Ou continuer avec</span>
                        </div>
                        
                        <div class="social-login">
                            <a href="#" class="social-btn google">
                                <i class="fab fa-google"></i>
                            </a>
                            <a href="#" class="social-btn facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="social-btn twitter">
                                <i class="fab fa-twitter"></i>
                            </a>
                        </div>
                        
                        <div class="text-center mt-3">
                            <p>Vous n'avez pas de compte? <a href="inscription.php">S'inscrire</a></p>
                        </div>
                    </form>
                </div>
        </div>
    </div>
</body>
</html>