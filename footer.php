    </main>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <div class="footer-logo">
                        <img src="images/logo-white.svg" alt="Global FPO Logo">
                        <h3>Global FPO</h3>
                    </div>
                    <p>Global FPO is an outsourced accounting firm. We have experts who can provide comprehensive accounting, bookkeeping, tax preparation, and CFO services to businesses worldwide.</p>
                    <div class="social-links">
                        <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>

                <div class="footer-section">
                    <h4>Services</h4>
                    <ul class="footer-links">
                        <li><a href="bookkeeping.php">Bookkeeping Services</a></li>
                        <li><a href="accounting.php">Accounting Services</a></li>
                        <li><a href="tax-preparation.php">Tax Preparation</a></li>
                        <li><a href="cfo-services.php">CFO Services</a></li>
                        <li><a href="vat-services.php">VAT Services</a></li>
                        <li><a href="payroll.php">Payroll Services</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h4>Company</h4>
                    <ul class="footer-links">
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="team.php">Our Team</a></li>
                        <li><a href="careers.php">Careers</a></li>
                        <li><a href="blog.php">Blog</a></li>
                        <li><a href="testimonials.php">Testimonials</a></li>
                        <li><a href="case-studies.php">Case Studies</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h4>Contact Info</h4>
                    <div class="contact-details">
                        <div class="contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <p>Global FPO Office<br>Business District<br>International Plaza</p>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-phone"></i>
                            <div>
                                <p>+61 (485) 921-100</p>
                                <p>+1 (347) 781-5928</p>
                                <p>+44 (7700) 170-900</p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-envelope"></i>
                            <p>contact@globalfpo.com</p>
                        </div>
                    </div>
                </div>

                <div class="footer-section">
                    <h4>Our Team</h4>
                    <div class="team-highlights">
                        <div class="team-badge">
                            <i class="fas fa-certificate"></i>
                            <span>Certified Bookkeepers & Accountants</span>
                        </div>
                        <div class="team-badge">
                            <i class="fas fa-graduation-cap"></i>
                            <span>Qualified CA/CPA Tax Professionals</span>
                        </div>
                        <div class="team-badge">
                            <i class="fas fa-user-graduate"></i>
                            <span>MBA Graduates</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="container">
                <div class="footer-bottom-content">
                    <div class="copyright">
                        <p>&copy; <?php echo date('Y'); ?> Global FPO. All rights reserved.</p>
                    </div>
                    <div class="footer-bottom-links">
                        <a href="privacy-policy.php">Privacy Policy</a>
                        <a href="terms-of-service.php">Terms of Service</a>
                        <a href="cookie-policy.php">Cookie Policy</a>
                        <a href="sitemap.php">Sitemap</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button id="back-to-top" class="back-to-top" title="Go to top">
        <i class="fas fa-chevron-up"></i>
    </button>

    <!-- Scripts -->
    <script src="script.js"></script>
    
    <!-- Additional Scripts for Analytics -->
    <script>
        // Hide loading screen when page is loaded
        window.addEventListener('load', function() {
            const loadingScreen = document.getElementById('loading-screen');
            if (loadingScreen) {
                loadingScreen.style.opacity = '0';
                setTimeout(() => {
                    loadingScreen.style.display = 'none';
                }, 500);
            }
        });
    </script>
</body>
</html>