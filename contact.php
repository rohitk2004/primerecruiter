<?php
$page_title = "Contact Us | PrimeRecruiter";
$page_desc = "Get in touch with PrimeRecruiter. Reach out to our expert recruitment consultants for a free consultation.";
include 'header.php';

$message = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars(trim($_POST['name'] ?? ''));
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));
    $phone = htmlspecialchars(trim($_POST['phone'] ?? ''));
    $company = htmlspecialchars(trim($_POST['company'] ?? ''));
    $service = htmlspecialchars(trim($_POST['service'] ?? ''));
    $inquiry = htmlspecialchars(trim($_POST['inquiry'] ?? ''));
    
    if (!empty($name) && !empty($email) && !empty($inquiry)) {
        $message = "<div class='alert success'><i class='fas fa-check-circle'></i> Thank you, $name! Your inquiry has been successfully submitted. Our team will contact you within 24 hours.</div>";
    } else {
        $message = "<div class='alert error'><i class='fas fa-exclamation-circle'></i> Please fill out all required fields to submit your inquiry.</div>";
    }
}
?>

    <!-- Page Banner -->
    <section class="page-banner" style="background: linear-gradient(135deg, rgba(15, 23, 42, 0.92), rgba(30, 41, 59, 0.95));">
        <div class="banner-content">
            <span class="section-tag light">Get In Touch</span>
            <h1>Let's Start a Conversation</h1>
            <p>Whether you're hiring or exploring new career opportunities, we'd love to hear from you</p>
        </div>
    </section>

    <!-- Contact Info Cards -->
    <section class="contact-info-section">
        <div class="contact-info-grid">
            <div class="contact-info-card">
                <div class="contact-info-icon"><i class="fas fa-map-marker-alt"></i></div>
                <h4>Visit Us</h4>
                <p>123 Business Avenue, Suite 500<br>New York, NY 10001</p>
            </div>
            <div class="contact-info-card">
                <div class="contact-info-icon"><i class="fas fa-phone-alt"></i></div>
                <h4>Call Us</h4>
                <p>+1 (555) 234-5678<br>Mon - Fri, 9am - 6pm EST</p>
            </div>
            <div class="contact-info-card">
                <div class="contact-info-icon"><i class="fas fa-envelope"></i></div>
                <h4>Email Us</h4>
                <p>info@primerecruiter.com<br>careers@primerecruiter.com</p>
            </div>
            <div class="contact-info-card">
                <div class="contact-info-icon"><i class="fas fa-clock"></i></div>
                <h4>Business Hours</h4>
                <p>Monday – Friday: 9am – 6pm<br>Saturday: 10am – 2pm</p>
            </div>
        </div>
    </section>

    <!-- Contact Form Section -->
    <section class="contact-form-section">
        <div class="contact-form-container">
            <div class="contact-form-left">
                <span class="section-tag">Free Consultation</span>
                <h2>Send Us Your Inquiry</h2>
                <p>Fill out the form and one of our senior recruitment consultants will get back to you within 24 hours with a personalized proposal.</p>
                
                <div class="contact-perks">
                    <div class="perk-item">
                        <i class="fas fa-shield-alt"></i>
                        <span>100% Confidential</span>
                    </div>
                    <div class="perk-item">
                        <i class="fas fa-bolt"></i>
                        <span>24hr Response Time</span>
                    </div>
                    <div class="perk-item">
                        <i class="fas fa-hand-holding-usd"></i>
                        <span>No Obligation Quote</span>
                    </div>
                </div>
            </div>
            <div class="contact-form-right">
                <?php echo $message; ?>
                <form action="contact.php" method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" name="name" class="form-control" placeholder="Jane Doe" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="jane@company.com" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" class="form-control" placeholder="+1 (555) 000-0000">
                        </div>
                        <div class="form-group">
                            <label for="company">Company Name</label>
                            <input type="text" id="company" name="company" class="form-control" placeholder="Your Company Inc.">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="service">Service Interested In</label>
                        <select id="service" name="service" class="form-control">
                            <option value="">Select a Service</option>
                            <option value="executive">Executive Search</option>
                            <option value="professional">Professional Recruiting</option>
                            <option value="consulting">HR Consulting</option>
                            <option value="assessment">Talent Assessment</option>
                            <option value="rpo">RPO (Recruitment Process Outsourcing)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="inquiry">Your Message *</label>
                        <textarea id="inquiry" name="inquiry" class="form-control" placeholder="Tell us about your hiring needs, timeline, and any specific requirements..." required></textarea>
                    </div>
                    <button type="submit" class="btn-submit"><i class="fas fa-paper-plane"></i> Send Inquiry</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="map-section">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3022.215!2d-73.985!3d40.748!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c259a9b3117469%3A0xd134e199a405a163!2sEmpire%20State%20Building!5e0!3m2!1sen!2sus!4v1600000000000!5m2!1sen!2sus" 
            width="100%" 
            height="450" 
            style="border:0;" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </section>

<?php include 'footer.php'; ?>
