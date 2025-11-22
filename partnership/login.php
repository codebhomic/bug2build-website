
<?php include_once "../components/settings.php" ?><?php
session_start();

// Database configuration
$db_host = 'localhost';
$db_user = 'cffdjdcj_bhoumicgarg';
$db_pass = '##KhushiKaku1234';
$db_name = 'cffdjdcj_bug2build';

// Handle logout - only destroy session if it exists
if (isset($_GET['logout']) && $_GET['logout'] == 1 && isset($_SESSION['logged_in'])) {
    session_destroy();
}

// Handle authentication if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    try {
        $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Check if users table exists, if not create it
        $tableExists = $pdo->query("SHOW TABLES LIKE 'users'")->rowCount() > 0;
        
        if (!$tableExists) {
            // Create users table
            $pdo->exec("CREATE TABLE IF NOT EXISTS users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(50) UNIQUE NOT NULL,
                password_hash VARCHAR(255) NOT NULL,
                email VARCHAR(100),
                full_name VARCHAR(100),
                role ENUM('admin', 'user') DEFAULT 'admin',
                is_active BOOLEAN DEFAULT TRUE,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )");
            
            // Create default admin user (password: admin123)
            $password_hash = password_hash('admin123', PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password_hash, email, full_name, role) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute(['admin', $password_hash, 'admin@bug2build.com', 'System Administrator', 'admin']);
            
            $setup_message = "Database setup completed! Default admin user created.";
        }
        
        // Check credentials against database
        $stmt = $pdo->prepare("SELECT id, username, password_hash, full_name, role, is_active FROM users WHERE username = ? AND is_active = TRUE");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password_hash'])) {
            // Start fresh session for login
            session_regenerate_id(true);
            
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['logged_in'] = true;
            $_SESSION['login_time'] = time();
            
            // Redirect to submissions page
            header('Location: view_submissions.php');
            exit();
        } else {
            $error_message = 'Invalid credentials. Please try again.';
        }
        
    } catch(PDOException $e) {
        $error_message = 'Database connection failed. Please check your database setup.';
        $debug_info = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Bug2Build Admin</title>
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="css/footer.css">
  <link rel="apple-touch-icon" sizes="180x180" href="images/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="images/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="images/favicon-16x16.png">
<link rel="manifest" href="images/site.webmanifest">
    <style>
        html {
          scroll-behavior: smooth;
        }
    </style>
</head>
<body>
    <?php include_once '../components/header.php'; ?>
    <section class="section-login">
    <div class="login-container">
        <div class="login-card">
            <div class="logo">
                <h1>Bug2Build</h1>
                <div class="subtitle">Admin Portal</div>
            </div>

            <?php if (isset($_GET['logout']) && $_GET['logout'] == 1): ?>
                <div class="alert success">
                    <i class="fas fa-check-circle"></i> Successfully logged out.
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['session']) && $_GET['session'] == 'expired'): ?>
                <div class="alert error">
                    <i class="fas fa-clock"></i> Session expired. Please login again.
                </div>
            <?php endif; ?>

            <?php if (isset($setup_message)): ?>
                <div class="alert success auto-dismiss">
                    <i class="fas fa-database"></i> <?php echo htmlspecialchars($setup_message); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($error_message)): ?>
                <div class="alert error auto-dismiss">
                    <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error_message); ?>
                    <?php if (isset($debug_info)): ?>
                        <div style="font-size: 0.8rem; margin-top: 10px; background: rgba(0,0,0,0.3); padding: 8px; border-radius: 5px;">
                            Debug: <?php echo htmlspecialchars($debug_info); ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>


            <!-- Demo Credentials -->
            <!-- <div class="demo-credentials">
                <div class="credential-card">
                    <h4><i class="fas fa-info-circle"></i> Default Credentials</h4>
                    <div class="credential-item">
                        <strong>Username:</strong> admin
                    </div>
                    <div class="credential-item">
                        <strong>Password:</strong> admin123
                    </div>
                    <small>The system will automatically create the database table and user on first login</small>
                </div>
            </div> -->

            <!-- Database Info -->
                <!-- <div class="database-info">
                    <h4><i class="fas fa-database"></i> Database Status</h4>
                    <div class="credential-item">
                        <strong>Host:</strong> <?php echo htmlspecialchars($db_host); ?>
                    </div>
                    <div class="credential-item">
                        <strong>Database:</strong> <?php echo htmlspecialchars($db_name); ?>
                    </div>
                    <small>Using Docker MySQL container</small>
                </div> -->

            <form method="POST">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required placeholder="Enter your username" autofill="false">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-input">
                        <input type="password" id="password" name="password" required placeholder="Enter your password">
                        <button type="button" class="toggle-password" onclick="togglePassword()">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="login-btn">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </form>

            <div class="forgot-link">
                <a href="#"><i class="fas fa-key"></i> Forgot Password?</a>
            </div>

        </div>
    </div></section>
<!-- Footer Section  -->
<?php include_once '../components/footer.php'; ?>
    