<?php
/**
 * Shared site footer and script tags (jQuery CDN + js/script.js).
 */
?>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <div class="footer-brand">
                <a href="index.php" class="brand-logo footer-logo">
                    <span class="brand-name">Campus<span class="text-gradient">Connect</span></span>
                </a>
                <p class="footer-tagline">Campus Event Registration Portal &mdash; Student Activity Center, Main Campus.</p>
            </div>

            <div class="footer-links" aria-label="Footer Navigation">
                <a href="index.php">Home</a>
                <a href="events.php">Browse Events</a>
                <a href="register.php">Register</a>
            </div>

            <div class="footer-contact">
                <p class="footer-contact-heading">Contact</p>
                <p>
                    <a href="mailto:events@campusconnect.edu">events@campusconnect.edu</a>
                    <span aria-hidden="true"> &middot; </span>
                    <a href="tel:+918041237890">+91 80 4123 7890</a>
                </p>
                <p class="footer-copy">&copy; <?= date('Y') ?> CampusConnect. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="js/script.js"></script>
</body>
</html>
