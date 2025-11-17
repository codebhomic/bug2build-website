<?php
// Try database first, then file
$db_host = 'db';
$db_user = 'admin';
$db_pass = 'password';
$db_name = 'bug2build';

$submissions = [];
$message = '';

// Handle delete action
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];
    
    try {
        $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $stmt = $pdo->prepare("DELETE FROM collaborations WHERE id = ?");
        $stmt->execute([$id]);
        
        if ($stmt->rowCount() > 0) {
            $message = "<div class='alert success'>Submission deleted successfully!</div>";
        } else {
            $message = "<div class='alert error'>Submission not found.</div>";
        }
        
    } catch(PDOException $e) {
        // If database delete fails, try file deletion
        $data_file = 'submissions.json';
        if (file_exists($data_file)) {
            $submissions = json_decode(file_get_contents($data_file), true) ?: [];
            $filtered_submissions = array_filter($submissions, function($sub) use ($id) {
                return $sub['id'] !== $id;
            });
            
            if (count($filtered_submissions) < count($submissions)) {
                file_put_contents($data_file, json_encode(array_values($filtered_submissions), JSON_PRETTY_PRINT));
                $message = "<div class='alert success'>Submission deleted successfully!</div>";
            } else {
                $message = "<div class='alert error'>Submission not found.</div>";
            }
        }
    }
    
    // Redirect to avoid resubmission on refresh
    header("Location: view_submissions.php");
    exit();
}

// Load submissions
try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $pdo->query("SELECT * FROM collaborations ORDER BY submitted_at DESC");
    $submissions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $source = "MySQL Database";
    
} catch(PDOException $e) {
    // Fallback to file
    $data_file = 'submissions.json';
    if (file_exists($data_file)) {
        $submissions = json_decode(file_get_contents($data_file), true) ?: [];
        $source = "File Storage";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Submissions - Bug2Build</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
        <link rel="stylesheet" href="css/header.css">
    <style>
        :root {
    --primary: #6C63FF;
    --primary-dark: #5952d6;
    --secondary: #FF6B6B;
    --success: #4CAF50;
    --error: #f44336;
    --dark-bg: #1a1a2e;
    --dark-card: #16213e;
    --text-primary: #E0E0E0;
    --text-secondary: #A0A0A0;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

body {
    background: radial-gradient(
        ellipse at top,
        #1a1a2e 0%,
        #16213e 25%,
        #0f0f23 100%
    );
    color: var(--text-primary);
    padding: 30px;
    line-height: 1.6;
    min-height: 100vh;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.back-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--primary);
    text-decoration: none;
    font-weight: 600;
    padding: 12px 20px;
    background: rgba(108, 99, 255, 0.1);
    border-radius: 20px;
    transition: all 0.3s ease;
    border: 1px solid rgba(108, 99, 255, 0.2);
    backdrop-filter: blur(5px);
}

.back-btn:hover {
    background: rgba(108, 99, 255, 0.2);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(108, 99, 255, 0.3);
}

.page-title {
    font-size: 3vw;
    font-weight: 800;
    background: linear-gradient(
        135deg,
        #667eea 0%,
        #764ba2 25%,
        #f093fb 50%,
        #f5576c 75%,
        #4facfe 100%
    );
    background-size: 300% 300%;
    background-clip: text;
    -webkit-background-clip: text;
    color: transparent;
    animation: colorShift 10s ease infinite;
}

@keyframes colorShift {
    0% {
        background-position: 0% 50%;
    }
    50% {
        background-position: 100% 50%;
    }
    100% {
        background-position: 0% 50%;
    }
}

.source {
    color: var(--success);
    margin-bottom: 20px;
    padding: 12px 20px;
    background: rgba(76, 175, 80, 0.1);
    border-radius: 20px;
    display: inline-block;
    border: 1px solid rgba(76, 175, 80, 0.3);
    backdrop-filter: blur(5px);
}

.alert {
    padding: 15px 20px;
    border-radius: 20px;
    margin-bottom: 20px;
    font-weight: 600;
    backdrop-filter: blur(5px);
}

.alert.success {
    background: rgba(76, 175, 80, 0.1);
    border: 1px solid var(--success);
    color: var(--success);
}

.alert.error {
    background: rgba(244, 67, 54, 0.1);
    border: 1px solid var(--error);
    color: var(--error);
}

.submission {
    background: rgba(255, 255, 255, 0.1);
    padding: 25px;
    margin: 20px 0;
    border-radius: 20px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    position: relative;
    transition: all 0.3s ease;
    border: 1px solid rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
}

.submission:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
    border-color: rgba(108, 99, 255, 0.3);
}

.submission-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 20px;
}

.submission-info {
    flex: 1;
}

.submission-name {
    font-size: 1.4rem;
    font-weight: 700;
    margin-bottom: 8px;
    color: var(--text-primary);
}

.submission-meta {
    color: var(--text-secondary);
    font-size: 0.95rem;
    display: flex;
    align-items: center;
    gap: 15px;
}

.submission-meta i {
    color: var(--primary);
}

.delete-btn {
    background: linear-gradient(135deg, var(--secondary), #e53935);
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 20px;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    backdrop-filter: blur(5px);
}

.delete-btn:hover {
    transform: translateY(-2px);
    background: linear-gradient(135deg, #ff5252, #d32f2f);
    box-shadow: 0 5px 15px rgba(244, 67, 54, 0.4);
}

.submission-details {
    margin-top: 20px;
}

.detail-row {
    margin-bottom: 12px;
    display: flex;
    align-items: flex-start;
}

.detail-label {
    font-weight: 600;
    min-width: 120px;
    color: var(--text-secondary);
    padding: 5px 0;
}

.detail-value {
    flex: 1;
    padding: 5px 0;
}

.message-content {
    background: rgba(255, 255, 255, 0.05);
    padding: 20px;
    border-radius: 15px;
    margin-top: 15px;
    border-left: 4px solid var(--primary);
    line-height: 1.8;
    backdrop-filter: blur(5px);
}

.empty-state {
    text-align: center;
    padding: 80px 20px;
    color: var(--text-secondary);
}

.empty-state i {
    font-size: 5rem;
    margin-bottom: 25px;
    color: var(--primary);
    opacity: 0.7;
}

.empty-state h3 {
    font-size: 1.8rem;
    margin-bottom: 15px;
    color: var(--text-primary);
}

.empty-state p {
    font-size: 1.1rem;
    max-width: 400px;
    margin: 0 auto;
    line-height: 1.6;
}

h2 {
    color: var(--text-primary);
    margin-bottom: 25px;
    font-size: 1.5rem;
    font-weight: 600;
}

/* Custom scrollbar */
::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.1);
    border-radius: 4px;
}

::-webkit-scrollbar-thumb {
    background: var(--primary);
    border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
    background: var(--primary-dark);
}

/* Responsive design */
@media (max-width: 768px) {
    body {
        padding: 15px;
    }
    
    .header {
        flex-direction: column;
        gap: 20px;
        text-align: center;
    }
    
    .page-title {
        font-size: 2rem;
    }
    
    .submission-header {
        flex-direction: column;
        gap: 15px;
    }
    
    .delete-btn {
        align-self: stretch;
        justify-content: center;
    }
    
    .detail-row {
        flex-direction: column;
        gap: 5px;
    }
    
    .detail-label {
        min-width: auto;
    }
    
    .submission-meta {
        flex-direction: column;
        gap: 8px;
        align-items: flex-start;
    }
}

@media (max-width: 480px) {
    .container {
        padding: 15px;
    }
    
    .submission {
        padding: 20px;
    }
    
    .submission-name {
        font-size: 1.2rem;
    }
    
    .empty-state {
        padding: 40px 15px;
    }
    
    .empty-state i {
        font-size: 3.5rem;
    }
    
    .empty-state h3 {
        font-size: 1.4rem;
    }
    
    .empty-state p {
        font-size: 1rem;
    }
}
    </style>
    <link rel="stylesheet" href="css/login.css">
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
    <div class="container">
        <div class="header">
            <a href="logout.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Logout
            </a>
            <h1 class="page-title">Submissions</h1>
        </div>

        <?php echo $message; ?>

        <div class="source">
            <i class="fas fa-database"></i> Data Source: <?php echo $source; ?>
        </div>

        <h2>Total Submissions: <?php echo count($submissions); ?></h2>

        <?php if (empty($submissions)): ?>
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <h3>No submissions yet</h3>
                <p>When people submit the collaboration form, their submissions will appear here.</p>
            </div>
        <?php else: ?>
            <?php foreach($submissions as $submission): ?>
                <div class="submission">
                    <div class="submission-header">
                        <div class="submission-info">
                            <div class="submission-name">
                                <?php echo htmlspecialchars($submission['first_name'] . ' ' . $submission['last_name']); ?>
                            </div>
                            <div class="submission-meta">
                                <i class="fas fa-envelope"></i> <?php echo htmlspecialchars($submission['email']); ?>
                                • <i class="fas fa-calendar"></i> <?php echo htmlspecialchars($submission['submitted_at']); ?>
                            </div>
                        </div>
                        <a href="view_submissions.php?action=delete&id=<?php echo $submission['id']; ?>" 
                           class="delete-btn"
                           onclick="return confirm('Are you sure you want to delete this submission? This action cannot be undone.')">
                            <i class="fas fa-trash"></i> Delete
                        </a>
                    </div>
                    
                    <div class="submission-details">
                        <div class="detail-row">
                            <span class="detail-label">Company:</span>
                            <span class="detail-value">
                                <?php echo htmlspecialchars($submission['company'] ?: 'Not provided'); ?>
                            </span>
                        </div>
                        
                        <div class="detail-row">
                            <span class="detail-label">Interest:</span>
                            <span class="detail-value">
                                <span style="color: var(--primary); font-weight: 600;">
                                    <?php echo ucfirst(htmlspecialchars($submission['interest_type'])); ?>
                                </span>
                            </span>
                        </div>
                        
                        <div class="detail-row">
                            <span class="detail-label">Message:</span>
                        </div>
                        <div class="message-content">
                            <?php echo nl2br(htmlspecialchars($submission['message'])); ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    
    <script>
        // Auto-hide success messages after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                if (alert.classList.contains('success')) {
                    setTimeout(() => {
                        alert.style.opacity = '0';
                        alert.style.transition = 'opacity 0.5s';
                        setTimeout(() => alert.remove(), 500);
                    }, 5000);
                }
            });
        });
    </script>
</body>
</html>