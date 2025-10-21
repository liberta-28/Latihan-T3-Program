<footer class="footer mt-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-4 text-center text-lg-start">
                <img src="Foto/Logo.png" alt="Baskin Robbins Logo" class="footer-logo">
                <p class="brand-tagline">31 Flavors of Happiness</p>
            </div>
            <div class="col-lg-4 text-center">
                <p class="mb-0">&copy; <?= date("Y") ?> Baskin Robbins. All Rights Reserved.</p>
                <p class="small">Made with ❤️ and 🍦</p>
            </div>
            <div class="col-lg-4 text-center text-lg-end">
                <div class="footer-social">
                    <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-tiktok"></i></a>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Back to Top -->
<button id="backToTop" class="back-to-top"><i class="fas fa-chevron-up"></i></button>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="Acces/JS/main.js"></script>

<script>
    const backToTop = document.getElementById('backToTop');
    window.addEventListener('scroll', () => {
        if (window.pageYOffset > 300) backToTop.classList.add('show');
        else backToTop.classList.remove('show');
    });
    backToTop.addEventListener('click', () => window.scrollTo({top: 0, behavior: 'smooth'}));
</script>
</body>
</html>
