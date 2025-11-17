<?php
// Enable error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Autoload dependencies (PHPMailer + Dotenv)
require __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Dotenv\Dotenv;

// Load environment variables
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Database configuration (from .env)
$db_host = $_ENV['DB_HOST'];
$db_user = $_ENV['DB_USER'];
$db_pass = $_ENV['DB_PASS'];
$db_name = $_ENV['DB_NAME'];

// SMTP configuration (from .env)
$smtp_host = $_ENV['SMTP_HOST'];
$smtp_port = $_ENV['SMTP_PORT'];
$smtp_username = $_ENV['SMTP_USERNAME'];
$smtp_password = $_ENV['SMTP_PASSWORD'];

// Initialize
$success_message = '';
$error_message = '';
$form_data = [
    'firstName' => '',
    'lastName' => '',
    'email' => '',
    'company' => '',
    'interest' => '',
    'message' => ''
];
$db_connected = false;

// Connect to database
try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db_connected = true;

    $pdo->exec("CREATE TABLE IF NOT EXISTS collaborations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        first_name VARCHAR(100) NOT NULL,
        last_name VARCHAR(100) NOT NULL,
        email VARCHAR(255) NOT NULL,
        company VARCHAR(255),
        interest_type ENUM('sponsorship', 'collaboration') NOT NULL,
        message TEXT NOT NULL,
        submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
} catch(PDOException $e) {
    error_log("Database connection failed: " . $e->getMessage());
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form_data['firstName'] = trim($_POST['firstName'] ?? '');
    $form_data['lastName'] = trim($_POST['lastName'] ?? '');
    $form_data['email'] = trim($_POST['email'] ?? '');
    $form_data['company'] = trim($_POST['company'] ?? '');
    $form_data['interest'] = $_POST['interest'] ?? '';
    $form_data['message'] = trim($_POST['message'] ?? '');

    $errors = [];
    if (empty($form_data['firstName'])) $errors[] = "First name is required";
    if (empty($form_data['lastName'])) $errors[] = "Last name is required";
    if (empty($form_data['email']) || !filter_var($form_data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required";
    if (empty($form_data['interest']) || !in_array($form_data['interest'], ['sponsorship', 'collaboration'])) $errors[] = "Please select sponsorship or collaboration";
    if (empty($form_data['message'])) $errors[] = "Message is required";

    if (empty($errors)) {
        $saved = false;

        if ($db_connected) {
            try {
                $stmt = $pdo->prepare("INSERT INTO collaborations 
                    (first_name, last_name, email, company, interest_type, message)
                    VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $form_data['firstName'],
                    $form_data['lastName'],
                    $form_data['email'],
                    $form_data['company'],
                    $form_data['interest'],
                    $form_data['message']
                ]);
                $saved = true;
            } catch (PDOException $e) {
                error_log("Database insert failed: " . $e->getMessage());
            }
        }

        if (!$saved) $saved = saveToFile($form_data);

        if ($saved) {
            $email_sent = sendConfirmationEmail($form_data, $smtp_host, $smtp_port, $smtp_username, $smtp_password);
            $success_message = $email_sent
                ? "Thank you! A confirmation email was sent to {$form_data['email']}."
                : "Thank you! Your submission was received but email could not be sent.";
            $form_data = ['firstName'=>'','lastName'=>'','email'=>'','company'=>'','interest'=>'','message'=>''];
        } else {
            $error_message = "Error saving submission.";
        }
    } else {
        $error_message = implode("<br>", $errors);
    }
}

// Save to JSON fallback
function saveToFile($data) {
    $file = 'submissions.json';
    $existing = file_exists($file) ? json_decode(file_get_contents($file), true) : [];
    $existing[] = [
        'id' => uniqid(),
        'first_name' => $data['firstName'],
        'last_name' => $data['lastName'],
        'email' => $data['email'],
        'company' => $data['company'],
        'interest_type' => $data['interest'],
        'message' => $data['message'],
        'submitted_at' => date('Y-m-d H:i:s')
    ];
    return file_put_contents($file, json_encode($existing, JSON_PRETTY_PRINT));
}

// Send email via PHPMailer + Gmail SMTP
function sendConfirmationEmail($data, $smtp_host, $smtp_port, $smtp_username, $smtp_password) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = $smtp_host;
        $mail->SMTPAuth = true;
        $mail->Username = $smtp_username;
        $mail->Password = $smtp_password;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = $smtp_port;

        $mail->setFrom($smtp_username, 'Bug2Build');
        $mail->addAddress($data['email'], $data['firstName'] . ' ' . $data['lastName']);
        $mail->isHTML(true);
        $mail->Subject = 'Thank you for contacting Bug2Build';
        $mail->Body = "
            <h2>Hello " . htmlspecialchars($data['firstName']) . "!</h2>
            <p>We received your " . htmlspecialchars($data['interest']) . " request.</p>
            <p>We'll reach out soon!<br>— Bug2Build PR Team</p>
        ";
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Email send failed: " . $mail->ErrorInfo);
        return false;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Enquiry with Bug2Build</title>
<link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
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
    <header class="header">
        <a href="./" class="logo"><img src="images/logo_dark_transparent.png" height="50" width="50" /></a>
        <nav class="nav">
            <a href="https://bug2build.in/">Home</a>
            <a href="https://bug2build.in/about_us.html">About</a>
            <a href="https://events.bug2build.in">Events</a>
            <a href="https://teams.bug2build.in/">Team</a>
            <a href="https://contributors.bug2build.in">Contributors</a>
            <a href="https://partnership.bug2build.in/">Partnership</a>
            <a href="https://bug2build.in/index.html#contact">Contact</a>
        </nav>
        <div class="hamburger" aria-label="Open menu" role="button">
            <span></span><span></span><span></span>
        </div>
    </header>
    <h1>Enquiry with Bug2Build</h1>
<div class="container">

<?php if ($success_message): ?>
<div class="alert success"><?= $success_message ?></div>
<?php endif; ?>

<?php if ($error_message): ?>
<div class="alert error"><?= $error_message ?></div>
<?php endif; ?>

<form method="POST">
    <div class="wrapper">
        <div class="left">
            <label>First Name *</label>
            <input name="firstName" value="<?= htmlspecialchars($form_data['firstName']) ?>" required>
        </div>
        
        <div class="right">
            <label>Last Name *</label>
            <input name="lastName" value="<?= htmlspecialchars($form_data['lastName']) ?>" required>
        </div>
    </div>
    <div class="wrapper">
        <div class="left">
            <label>Email *</label>
            <input type="email" name="email" value="<?= htmlspecialchars($form_data['email']) ?>" required>
        </div>

        <div class="right">
            <label>Company</label>
            <input name="company" value="<?= htmlspecialchars($form_data['company']) ?>">
        </div>
    </div>

    <label>Opting For *</label>
    <select name="interest" required>
    <option value="">Select...</option>
    <option value="sponsorship" selected <?= $form_data['interest']=='sponsorship'?'selected':'' ?>>Sponsorship</option>
    <option value="collaboration" <?= $form_data['interest']=='collaboration'?'selected':'' ?>>Collaboration</option>
    </select>

    <label>Message *</label>
    <textarea name="message" rows="4" required><?= htmlspecialchars($form_data['message']) ?></textarea>

    <button type="submit">Submit</button>
</form>
</div>

<!-- Footer Section  -->
    <section class="contact-footer">
        <div class="footer-container">
            <!-- Left Side - Categories -->
            <div class="footer-left" data-aos="fade-right" data-aos-delay="300">
                <h2 class="footer-title">Where we are?</h2>

                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d109802.68309989605!2d76.52336477493627!3d30.6808816975677!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390fe5b795735cfd%3A0xb287b4430b6720fb!2sCGC%20University%2C%20Mohali!5e0!3m2!1sen!2sin!4v1761480127712!5m2!1sen!2sin"
                    width="500" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>


                <!-- <ul class="footer-links">
                    <li><a href="#">Home</a></li>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">All Events</a></li>
                    <li><a href="#">Our Team</a></li>
                    <li><a href="#">Our Blogs</a></li>
                </ul> -->

                <!-- <h2 class="footer-title">More</h2>
                <ul class="footer-links">
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Blogs</a></li>
                </ul> -->
            </div>
            <!-- Right Side - Contact -->
            <div class="footer-right" data-aos="fade-left" data-aos-delay="300">
                <h2 class="footer-title">Contact Us</h2>
                <p class="footer-desc">Have questions or want to collaborate? Reach out to us!</p>
                <p class="footer-desc">Email: <a href="#" style="color: #006aff;">contact@bug2build.in</a></p>

                <!-- <form class="contact-form">
                    <input type="text" placeholder="Your Name" required />
                    <input type="email" placeholder="Your Email" required />
                    <textarea rows="4" placeholder="Your Message" required></textarea>
                    <button type="submit" class="join-btn">
                        <div class="btn-shine"></div>Send Message
                    </button>
                </form> -->

                <div class="footer-social">
                    <a target="_blank" href="https://github.com/bug2build-group"><i class="fab fa-github fa-2x"></i></a>
                    <a target="_blank" href="https://bit.ly/bug2build-group"><i
                            class="fa-brands fa-whatsapp fa-2x"></i></a>
                    <a target="_blank" href="https://www.linkedin.com/company/bug2builds/"><i
                            class="fab fa-linkedin fa-2x"></i></a>
                    <a target="_blank" href="https://www.instagram.com/_bug2build_/"><i
                            class="fa-brands fa-instagram fa-2x"></i></a>
                </div>
            </div>
        </div>

    </section>
    <div class="footer-rights">
        &copy; 2025 Bug2Build. All rights reserved.
    </div>
    <!-- Footer Section  -->

    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script src="js/script.js"></script>
</body>
</html>
