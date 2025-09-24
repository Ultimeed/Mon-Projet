        <style>

:root   {
            --primary: #2c6bac;
            --secondary: #4ca1af;
            --light: #f8f9fa;
            --dark: #343a40;
            --success: #28a745;
            --warning: #ffc107;
            --danger: #dc3545;
        }
        
        body {
            background-color: #f5f7f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        #sidebar {
            min-height: 100vh;
            background: linear-gradient(to bottom, var(--primary), var(--secondary));
            color: white;
            transition: all 0.3s;
            box-shadow: 3px 0 10px rgba(0, 0, 0, 0.1);
        }
        
        #sidebar .sidebar-header {
            padding: 20px;
            background: rgba(0, 0, 0, 0.1);
        }
        
        #sidebar ul li a {
            padding: 15px 25px;
            display: block;
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            transition: all 0.3s;
        }
        
        #sidebar ul li a:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }
        
        #sidebar ul li a i {
            margin-right: 10px;
        }
        
        #content {
            min-height: 100vh;
            transition: all 0.3s;
        }
        
        .navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .stat-card {
            color: white;
        }
        
        .stat-card-1 {
            background: linear-gradient(45deg, #4ca1af, #2c6bac);
        }
        
        .stat-card-2 {
            background: linear-gradient(45deg, #ff7e5f, #feb47b);
        }
        
        .stat-card-3 {
            background: linear-gradient(45deg, #4776E6, #8E54E9);
        }
        
        .stat-card-4 {
            background: linear-gradient(45deg, #2ebf91, #8360c3);
        }
        
        .dashboard-widget {
            height: 100%;
        }
        
        .recent-consultations {
            max-height: 400px;
            overflow-y: auto;
        }
        
        .user-img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
        }
        
        .notification-badge {
            position: absolute;
            top: 5px;
            right: 5px;
        }

        #sidebar {
            min-height: 100vh;
            background: linear-gradient(to bottom, var(--primary), var(--secondary));
            color: white;
            transition: all 0.3s;
            box-shadow: 3px 0 10px rgba(0, 0, 0, 0.1);
        }
        
        #sidebar .sidebar-header {
            padding: 0 20px 0 20px;
            background: rgba(0, 0, 0, 0.1);
        }
        
        #sidebar ul li a {
            padding: 15px 25px;
            display: block;
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            transition: all 0.3s;
        }
        
        #sidebar ul li a:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }
        
        #sidebar ul li a i {
            margin-right: 10px;
        }
        
        :root {
            --hospital-blue: #0053a0;
            --hospital-light-blue: #0076c0;
            --hospital-green: #4caf50;
            --hospital-red: #e53935;
            --hospital-orange: #ff9800;
            --hospital-gray: #607d8b;
            --light-bg: #f0f5fa;
        }
        
        body {
            background-color: var(--light-bg);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        
        .navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: var(--hospital-red);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .hospital-header {
            background: white;
            border-bottom: 3px solid #e0e0e0;
        }
        
    </style>
        <div class="col-md-6">
            <h2 class=""><i class="fas fa-hospital me-2" style="color: var(--hospital-blue);"></i> Hôpital De District De Bafoussam</h2>
        </div>
        <div class="col-md-6 text-right">
            <div class="btn-group">
                <button class="btn btn-outline-primary">
                    <i class="fas fa-bell"></i>
                    <span class="notification-badge">3</span>
                </button>
                <button class="btn btn-outline-primary">
                <?php
                echo $_SESSION['profil']->nom
                ?>
                </button>
                <button class="btn btn-outline-primary">
                    <a href="Controllers/UserController.php?action=deconnexion"><i class="fas fa-power-off"></i>
                    deconnexion</a>
                </button>
            </div>
        </div>