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
</head>

<body>
    <?php include_once '../components/header.php'; ?>
    <section class="main-header">
        <h1 class="main-title" id="header">
            Thanks for Your Contribution
            <div class="title-underline"></div>
        </h1>
    </section>
    <main class="container">
        <!-- Contributors -->
        <div class="member-card" id="membercard">
            <span class="particle-effect"></span>
            <span class="particle-effect"></span>
            <span class="particle-effect"></span>

            <div class="card-left">
                <img id="image" src="" class="profile-photo" />
            </div>

            <div class="card-right">
                <div class="name-row">
                    <h3 class="member-name" id="name"></h3>
                </div>

                <p class="member-position"></p>

                <p class="contribution-date">Contribution From: <span id="date"></span></p>
                <p class="contribution-details" id="details">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Ab voluptate deserunt quasi neque
                    libero beatae aliquid quam adipisci dicta, asperiores veniam illum voluptatibus assumenda omnis
                    nobis consectetur voluptas rem pariatur!
                </p>

                <!-- Download Button -->
                <a href="certificate.pdf" class="certificate-btn" id="certificate-btn" download>
                    Download Certificate
                </a>

                <!-- Verification Button -->
                <button id="verify-btn" class="verify-btn">
                    Verify Certificate
                </button>
                <p class="certificate-date">
                    Certificate Issued on: 08 - 01 - 2024
                </p>
            </div>
        </div>
        <!-- Contributors END -->
    </main>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const params = new URLSearchParams(window.location.search);
        const userId = params.get('id');
        document.getElementById("verify-btn").addEventListener('click', function() {
            fetch('contributors.json')
                .then(res => res.json())
                .then(data => {
                    const contributor = data.find(item => item.uniqueId === userId);
                    if (!contributor) {
                        Swal.fire({
                            title: "Not Verified",
                            text: "Your Certificate is not able to verified by Bug2Build!",
                            icon: "error"
                        });
                    } else {
                        Swal.fire({
                            title: "Verified",
                            text: "Your Certificate is verified by Bug2Build!",
                            icon: "success"
                        });
                    }
                });


        });
        console.log(params, userId)
        fetch('contributors.json')
            // fetch('https://contributors.bug2build.in/contributors.json')
            .then(res => res.json())
            .then(data => {
                const contributor = data.find(item => item.uniqueId === userId);
                if (!contributor) {
                    document.getElementById("membercard").style.display = "none";
                    document.getElementById("header").innerHTML = "Contributor Not Found";
                    Swal.fire({
                        title: "Not Found",
                        text: "Contributor is not able to verified by Bug2Build!",
                        icon: "error"
                    });
                    // window.location.href = "/";    
                }
                console.log(contributor)
                document.getElementById("name").innerHTML =
                    `${contributor.name} <span class="uid">${contributor.uniqueId}</span>`;

                document.getElementById("image").src = contributor.profileImage;
                document.getElementById("date").innerText = contributor.date;
                document.getElementById("details").innerText = contributor.details;
                document.getElementById("certificate-btn").href = contributor.certificateUrl;
                // document.getElementById("verify-btn").href = contributor.verificationUrl;
            });
    </script>


    <?php include_once '../components/footer.php'; ?>