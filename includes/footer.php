<?php
declare(strict_types=1);
?>
</main>
<footer class="site-footer">
    <div class="container footer-grid">
        <div><a class="logo footer-logo" href="<?= e(url()) ?>"><span class="logo-mark"><i class="fa-solid fa-link"></i></span>LINKORA</a><p>Making trusted local services easier to find, compare and request across Cameroon.</p></div>
        <div><h3>Explore</h3><a href="<?= e(url('#services')) ?>">Services</a><a href="<?= e(url('#providers')) ?>">Providers</a><a href="<?= e(url('#how-it-works')) ?>">How it works</a></div>
        <div><h3>Join Linkora</h3><a href="<?= e(url('register.php')) ?>">Find a provider</a><a href="<?= e(url('register.php')) ?>">Become a provider</a><a href="<?= e(url('login.php')) ?>">Sign in</a></div>
        <div><h3>Stay connected</h3><p><i class="fa-solid fa-location-dot"></i> Yaoundé, Cameroon</p><p><i class="fa-regular fa-envelope"></i> hello@linkora.test</p><div class="social-links"><a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a><a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a><a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a></div></div>
    </div>
    <div class="container footer-bottom"><span>© <?= date('Y') ?> LINKORA. All rights reserved.</span><span><a href="#">Privacy</a><a href="#">Terms</a></span></div>
</footer>
<script src="<?= e(url('assets/js/main.js')) ?>"></script>
</body>
</html>
