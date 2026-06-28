<footer class="site-footer text-white pt-6 pb-4">
    <div class="container">
        <div class="row g-4 align-items-start">
            <div class="col-md-5">
                <div class="footer-brand mb-4">
                    <h4 class="mb-2">Study Summit</h4>
                    <p class="footer-text lead mb-0">
                        <?= CheckLang('مركز الدعم الطلابي الذي يحول أفكارك إلى مشاريع وأبحاث وأطروحات جاهزة للتسليم.', 'The student support hub that turns your ideas into projects, research papers, and theses ready for submission.') ?>
                    </p>
                </div>
                <div class="footer-contact">
                    <p class="mb-2"><i class="fas fa-phone-alt me-2"></i>+962 7 1234 5678</p>
                    <p class="mb-2"><i class="fas fa-envelope me-2"></i>info@study-summit.com</p>
                    <p class="mb-0"><i class="fas fa-map-marker-alt me-2"></i><?= CheckLang('عمان، الأردن', 'Amman, Jordan') ?></p>
                </div>
            </div>
            <div class="col-md-3">
                <h5 class="footer-title mb-3"><?= CheckLang('روابط سريعة', 'Quick Links') ?></h5>
                <ul class="list-unstyled footer-links">
                    <li><a href="home" class="footer-link"><?= CheckLang('الرئيسية', 'Home') ?></a></li>
                    <li><a href="home#services" class="footer-link"><?= CheckLang('الخدمات', 'Services') ?></a></li>
                    <li><a href="home#about" class="footer-link"><?= CheckLang('من نحن', 'About') ?></a></li>
                    <li><a href="home#contact" class="footer-link"><?= CheckLang('اتصل بنا', 'Contact') ?></a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5 class="footer-title mb-3"><?= CheckLang('تابعنا', 'Follow Us') ?></h5>
                <p class="footer-text mb-3">
                    <?= CheckLang('تابعنا على السوشيال للحصول على تحديثات خاصة وعروض حصرية.', 'Follow us on social media for private updates and exclusive offers.') ?>
                </p>
                <div class="footer-social d-flex flex-wrap gap-2">
                    <a href="https://www.facebook.com" target="_blank" rel="noreferrer" class="social-btn">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://www.instagram.com" target="_blank" rel="noreferrer" class="social-btn">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="https://wa.me/1234567890" target="_blank" rel="noreferrer" class="social-btn whatsapp-btn">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                    <a href="https://www.linkedin.com" target="_blank" rel="noreferrer" class="social-btn">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                </div>
            
            </div>
        </div>
        <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center pt-4 mt-4 border-top border-white border-opacity-10">
            <p class="mb-2 mb-md-0 small text-white-50">
                © <?= date('Y') ?> study-summit. <?= CheckLang('جميع الحقوق محفوظة.', 'All rights reserved.') ?>
            </p>
            <p class="mb-0 small text-white-50">
                <?= CheckLang('خدمة طلابية احترافية بأعلى جودة.', 'Professional student service with premium quality.') ?>
            </p>
        </div>
    </div>
</footer>
    <!-- Bootstrap Bundle JS -->
    <script src="<?= $base_url ?>assets/js/bootstrap.bundle.min.js"></script>
    <!-- Main JS File العام -->
    <script src="<?= $base_url ?>assets/js/main.js?time=<?= date('H:i') ?>"></script>
    <script>
        function change_language(lang) {
            document.cookie = "lang=" + lang + "; path=/";
            location.reload();
        }
    </script>
</body>
</html>