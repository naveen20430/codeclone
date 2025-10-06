<?php include 'header.php'; ?>

        <!-- Contact Hero Section -->
        <section class="hero-section" style="background: linear-gradient(135deg, #0066cc 0%, #0052a3 100%); color: white;">
            <div class="container">
                <div class="hero-content" style="grid-template-columns: 1fr; text-align: center;">
                    <div class="hero-text">
                        <h1 style="color: white;">Contact Global FPO</h1>
                        <p class="hero-subtitle" style="color: rgba(255,255,255,0.9);">Get in touch with our team of accounting professionals</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Information Section -->
        <section class="services-overview">
            <div class="container">
                <div class="section-header">
                    <h2>Get In Touch</h2>
                    <p>We're here to help you with all your accounting and bookkeeping needs</p>
                </div>
                
                <div class="services-grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <h3>Call Us</h3>
                        <div style="margin-bottom: 20px;">
                            <p style="margin-bottom: 10px;"><strong>Australia:</strong> +61 (485) 921-100</p>
                            <p style="margin-bottom: 10px;"><strong>USA:</strong> +1 (347) 781-5928</p>
                            <p style="margin-bottom: 10px;"><strong>UK:</strong> +44 (7700) 170-900</p>
                        </div>
                        <p>Available 24/7 for your convenience</p>
                    </div>

                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h3>Email Us</h3>
                        <p style="margin-bottom: 20px;"><strong>contact@globalfpo.com</strong></p>
                        <p>Send us an email and we'll get back to you within 24 hours</p>
                    </div>

                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h3>Business Hours</h3>
                        <div style="margin-bottom: 20px;">
                            <p style="margin-bottom: 5px;"><strong>Monday - Friday:</strong> 8:00 AM - 6:00 PM</p>
                            <p style="margin-bottom: 5px;"><strong>Saturday:</strong> 9:00 AM - 4:00 PM</p>
                            <p style="margin-bottom: 5px;"><strong>Sunday:</strong> Closed</p>
                        </div>
                        <p>All times are in respective local time zones</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Form Section -->
        <section class="team-section">
            <div class="container">
                <div class="section-header">
                    <h2>Send Us a Message</h2>
                    <p>Fill out the form below and we'll respond to your inquiry promptly</p>
                </div>
                
                <div style="max-width: 800px; margin: 0 auto;">
                    <form id="contact-form" class="contact-form" style="background: white; padding: 40px; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                            <div>
                                <label for="name" style="display: block; margin-bottom: 5px; font-weight: 600; color: #333;">Name *</label>
                                <input type="text" id="name" name="name" required style="width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 5px; font-size: 16px; transition: border-color 0.3s ease;">
                            </div>
                            <div>
                                <label for="email" style="display: block; margin-bottom: 5px; font-weight: 600; color: #333;">Email *</label>
                                <input type="email" id="email" name="email" required style="width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 5px; font-size: 16px; transition: border-color 0.3s ease;">
                            </div>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                            <div>
                                <label for="phone" style="display: block; margin-bottom: 5px; font-weight: 600; color: #333;">Phone</label>
                                <input type="tel" id="phone" name="phone" style="width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 5px; font-size: 16px; transition: border-color 0.3s ease;">
                            </div>
                            <div>
                                <label for="company" style="display: block; margin-bottom: 5px; font-weight: 600; color: #333;">Company</label>
                                <input type="text" id="company" name="company" style="width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 5px; font-size: 16px; transition: border-color 0.3s ease;">
                            </div>
                        </div>
                        
                        <div style="margin-bottom: 20px;">
                            <label for="service" style="display: block; margin-bottom: 5px; font-weight: 600; color: #333;">Service Interested In</label>
                            <select id="service" name="service" style="width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 5px; font-size: 16px; transition: border-color 0.3s ease;">
                                <option value="">Select a service...</option>
                                <option value="bookkeeping">Bookkeeping Services</option>
                                <option value="accounting">Accounting Services</option>
                                <option value="tax-preparation">Tax Preparation</option>
                                <option value="cfo-services">CFO Services</option>
                                <option value="vat-services">VAT Services</option>
                                <option value="payroll">Payroll Services</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        
                        <div style="margin-bottom: 30px;">
                            <label for="message" style="display: block; margin-bottom: 5px; font-weight: 600; color: #333;">Message *</label>
                            <textarea id="message" name="message" rows="5" required placeholder="Please describe your accounting needs..." style="width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 5px; font-size: 16px; resize: vertical; transition: border-color 0.3s ease;"></textarea>
                        </div>
                        
                        <div style="text-align: center;">
                            <button type="submit" class="btn btn-primary" style="padding: 15px 40px; font-size: 16px;">Send Message</button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        <!-- Service Areas -->
        <section class="why-choose-us">
            <div class="container">
                <div class="section-header">
                    <h2>Our Service Areas</h2>
                    <p>We provide accounting services to businesses worldwide</p>
                </div>
                
                <div class="features-grid">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-flag"></i>
                        </div>
                        <h3>Australia</h3>
                        <p>Comprehensive accounting services for Australian businesses</p>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-flag-usa"></i>
                        </div>
                        <h3>United States</h3>
                        <p>US tax preparation and accounting services</p>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-flag"></i>
                        </div>
                        <h3>United Kingdom</h3>
                        <p>UK accounting and VAT services</p>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-globe"></i>
                        </div>
                        <h3>International</h3>
                        <p>Global accounting solutions for businesses worldwide</p>
                    </div>
                </div>
            </div>
        </section>

        <style>
            .contact-form input:focus,
            .contact-form select:focus,
            .contact-form textarea:focus {
                border-color: #0066cc;
                outline: none;
            }
            
            .contact-form input.error,
            .contact-form select.error,
            .contact-form textarea.error {
                border-color: #dc3545;
            }
            
            @media (max-width: 768px) {
                .contact-form > div[style*="grid-template-columns"] {
                    grid-template-columns: 1fr !important;
                }
                
                .contact-form {
                    padding: 30px 20px !important;
                }
            }
        </style>

<?php include 'footer.php'; ?>