



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University of Liberia | HR Database</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="logo">
                <img src="images/logo.png" alt="SoulMate Connect Logo"> vay,
            </a>
            
            <button class="nav-toggle" aria-label="Toggle navigation">
                <i class="fas fa-bars">==</i>
            </button>
            <ul class="nav-links">
                <li><a href="index.html" class="active">Home</a></li> <li><a href="search.html">Search</a></li>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="admin.php">Admin</a></li>      <li><a href="signup.html">Sign Up</a></li>
                <li><a href="login.php">Login</a></li>
                <li><a href="index.html#about">About</a></li>
                <li><a href="signup.php" class="btn btn-primary btn-cta">Join Now</a></li>
            </ul>
        </div>
    </nav>

    <header class="hero-section">
        <div class="hero-overlay"></div>
        <div class="container hero-content">
            <h1>Find Your Perfect Match Today</h1>
            <p>Join thousands of others finding their life partners on SoulMate Connect.</p>
            <div class="hero-form-container">
                 <h3>Start Your Journey</h3>
                 <form id="quick-register-form" class="quick-register-form">
                     <div class="form-group">
                         <label for="hero-gender">I'm looking for a</label>
                         <select id="hero-gender" name="gender" required>
                             <option value="" disabled selected>Select Gender</option>
                             <option value="male">Groom</option>
                             <option value="female">Bride</option>
                         </select>
                     </div>
                     <div class="form-group">
                         <label for="hero-age">Aged</label>
                         <input type="number" id="hero-age-min" name="age_min" placeholder="Min Age" min="18" required>
                         <span>to</span>
                         <input type="number" id="hero-age-max" name="age_max" placeholder="Max Age" min="18" required>
                     </div>
                     <div class="form-group">
                         <label for="hero-religion">Of Religion</label>
                         <select id="hero-religion" name="religion" required>
                             <option value="" disabled selected>Select Religion</option>
                             <option value="hindu">Hindu</option>
                             <option value="muslim">Muslim</option>
                             <option value="christian">Christian</option>
                             <option value="sikh">Sikh</option>
                             <option value="other">Other</option>
                         </select>
                     </div>
                     <button type="submit" class="btn btn-primary">Let's Begin</button>
                 </form>
            </div>
        </div>
    </header>

    <section id="features" class="features-section">
        <div class="container">
            <h2>Why Choose Us?</h2>
            <div class="features-grid">
                <div class="feature-item">
                    <i class="fas fa-shield-alt fa-3x"></i>
                    <h3>Secure & Private</h3>
                    <p>Your data is safe with us. Control who sees your profile.</p>
                </div>
                <div class="feature-item">
                    <i class="fas fa-users fa-3x"></i>
                    <h3>Community Focused</h3>
                    <p>Find matches within your community, religion, and caste.</p>
                </div>
                <div class="feature-item">
                    <i class="fas fa-check-circle fa-3x"></i>
                    <h3>Verified Profiles</h3>
                    <p>Authentic profiles verified for genuine connections.</p>
                </div>
                 <div class="feature-item">
                    <i class="fas fa-mobile-alt fa-3x"></i>
                    <h3>Mobile Friendly</h3>
                    <p>Access profiles and connect anytime, anywhere.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="testimonials" class="testimonials-section">
        <div class="container">
            <h2>Success Stories</h2>
            <div class="testimonials-slider">
                <div class="testimonial-item">
                    <img src="images/profile-1.jpg" alt="User Testimonial 1">
                    <blockquote>
                        "We found each other through SoulMate Connect, and it felt like destiny. Thank you!"
                    </blockquote>
                    <cite>– Priya & Rohan</cite>
                </div>
                <div class="testimonial-item">
                    <img src="images/profile-2.jpg" alt="User Testimonial 2">
                    <blockquote>
                        "The platform made it easy to find someone who shared my values. Highly recommended!"
                    </blockquote>
                    <cite>– Aisha & Sameer</cite>
                </div>
            </div>
        </div>
    </section>

     <section id="about" class="about-section">
        <div class="container">
            <h2>About SoulMate Connect</h2>
            <p>SoulMate Connect is dedicated to helping individuals find their life partners through a secure, trusted, and user-friendly platform. We understand the importance of finding someone who shares your values, beliefs, and aspirations. Our mission is to facilitate meaningful connections that lead to lifelong happiness.</p>
            <p>We leverage technology to provide relevant matches while respecting privacy and tradition. Join our growing community and begin your search for a soulmate today.</p>
        </div>
    </section>


    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-links">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="#about">About Us</a></li>
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms & Conditions</a></li>
                    </ul>
                </div>
                <div class="footer-social">
                    <h4>Follow Us</h4>
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                </div>
                <div class="footer-contact">
                     <h4>Contact Us</h4>
                     <p><i class="fas fa-envelope"></i> info@soulmateconnect.com</p>
                     <p><i class="fas fa-phone"></i> +91 12345 67890</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <span id="current-year"></span> <a href="https://www.freetemplatehub.com" target="_blank" rel="noopener noreferrer">FreeTemplateHub</a>. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>