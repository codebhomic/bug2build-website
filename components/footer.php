<section class="contact-footer">
    <div class="footer-container">

        <!-- Left Column -->
        <div class="footer-left" data-aos="fade-right" data-aos-delay="300">
            <h2 class="footer-title">Where we are?</h2>

            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3431.226599605278!2d76.59849284999999!3d30.683899899999997!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390fe5b4792036c3%3A0x43dc4f9b168ff64a!2sMajatri%2C%20Punjab%20140307!5e0!3m2!1sen!2sin!4v1761561553444!5m2!1sen!2sin"
                width="500"
                height="450"
                style="border:0"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>

        <!-- Right Column -->
        <div class="footer-right" data-aos="fade-left" data-aos-delay="300">
            <h2 class="footer-title">Contact Us</h2>
            <p class="footer-desc">
                Have questions or want to collaborate? Reach out to us!
            </p>

            <ul class="footer-links">
                <li>Email: <a href="mailto:contact@bug2build.in" style="color:#006aff">contact@bug2build.in</a></li>
                <li><a href="<?= SITE_URL . 'partnership' ?>">Collaborate with Us!</a></li>
                <li>
                    <a href="#contact"
                        onclick='Swal.fire({
                            title: "Public Board Meeting & Disclosure Report",
                            text: "This section will display our official board meeting summaries, decisions, announcements, and transparency-related documents. Our team is finalizing the content. Please check back soon!",
                            icon: "info"
                        })'>
                        Public Board Meeting & Disclosure Report
                    </a>
                </li>

            </ul>

            <div class="footer-social">
                <a target="_blank" href="https://github.com/bug2build-group">
                    <i class="fab fa-github fa-2x"></i>
                </a>
                <a target="_blank" href="https://bit.ly/bug2build-group">
                    <i class="fa-brands fa-whatsapp fa-2x"></i>
                </a>
                <a target="_blank" href="https://www.linkedin.com/company/bug2builds/">
                    <i class="fab fa-linkedin fa-2x"></i>
                </a>
                <a target="_blank" href="https://www.instagram.com/_bug2build_/">
                    <i class="fa-brands fa-instagram fa-2x"></i>
                </a>
            </div>
        </div>

    </div>
</section>

<div class="footer-rights">
    &copy; <?= date("Y"); ?> Bug2Build. All rights reserved.
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script src="<?= ASSETS_URL ?>js/script.js"></script>
</body>

</html>