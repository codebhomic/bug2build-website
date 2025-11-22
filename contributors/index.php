<?php include_once "../components/settings.php" ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Our Team - Bug2Build</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/contributor.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="apple-touch-icon" sizes="180x180" href="images/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="images/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="images/favicon-16x16.png">
    <link rel="manifest" href="images/site.webmanifest">
    <style>
        .main-header {
            text-align: center;
        }
    </style>
</head>

<body>
    <?php include_once '../components/header.php'; ?>
    <section class="main-header">
        <h1 class="main-title">
            Our Awesome Contributors
            <div class="title-underline"></div>
        </h1>
    </section>
    <main class="container">
        <!-- Contributors -->
        <ul id="contributors-list" class="contributors"></ul>

        <!-- Contributors END -->
    </main>
    <script>
        fetch('contributors.json')
            .then(res => res.json())
            .then(contributors => {
                const list = document.getElementById('contributors-list');

                list.innerHTML = contributors.map(person => `
      <li>
        <a class="contributor-name" 
           href="contributor.php?id=${person.uniqueId}">
           ${person.name}
        </a>
      </li>
    `).join('');
            });
    </script>

    <?php include '../components/footer.php'; ?>