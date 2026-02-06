<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - SoulMate Connect</title>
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
                <img src="images/logo.png" alt="SoulMate Connect Logo"> SoulMate Connect
            </a>
            <button class="nav-toggle" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="search.php">Search</a></li>
                <li><a href="signup.php" class="active">Sign Up</a></li> <li><a href="login.php">Login</a></li>
                <li><a href="index.php#about">About</a></li> <li><a href="signup.html" class="btn btn-primary btn-cta">Join Now</a></li>
            </ul>
        </div>
    </nav>

    <main class="form-page">
        <div class="container">
            <div class="form-container">
                <h2>Create Your Account</h2>
                <form id="signup-form" novalidate> <div class="form-group">
                        <label for="fullname">Full Name <span class="required">*</span></label>
                        <input type="text" id="fullname" name="fullname" required>
                        <span class="error-message"></span>
                    </div>

                    <div class="form-group">
                        <label for="gender">Gender <span class="required">*</span></label>
                        <select id="gender" name="gender" required>
                            <option value="" disabled selected>Select Gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                         <span class="error-message"></span>
                    </div>

                    <div class="form-group">
                        <label for="dob">Date of Birth <span class="required">*</span></label>
                        <input type="date" id="dob" name="dob" required max="2007-04-21"> <span class="error-message"></span>
                    </div>

                     <div class="form-group">
                        <label for="religion">Religion <span class="required">*</span></label>
                        <select id="religion" name="religion" required>
                             <option value="" disabled selected>Select Religion</option>
                             <option value="hindu">Hindu</option>
                             <option value="muslim">Muslim</option>
                             <option value="christian">Christian</option>
                             <option value="sikh">Sikh</option>
                             <option value="jain">Jain</option>
                             <option value="buddhist">Buddhist</option>
                             <option value="parsi">Parsi</option>
                             <option value="jewish">Jewish</option>
                             <option value="other">Other</option>
                             <option value="no-religion">No Religion</option>
                        </select>
                         <span class="error-message"></span>
                    </div>

                     <div class="form-group">
                        <label for="caste">Community / Caste (Optional)</label>
                        <input type="text" id="caste" name="caste" placeholder="e.g., Brahmin, Rajput, Syed, etc.">
                        </div>

                     <div class="form-group">
                        <label for="language">Mother Tongue <span class="required">*</span></label>
                        <input type="text" id="language" name="language" required placeholder="e.g., Hindi, Tamil, Bengali">
                         <span class="error-message"></span>
                    </div>

                     <div class="form-group">
                        <label for="education">Highest Education (Optional)</label>
                        <input type="text" id="education" name="education" placeholder="e.g., Bachelor's Degree, PhD">
                    </div>

                    <div class="form-group">
                        <label for="email">Email <span class="required">*</span></label>
                        <input type="email" id="email" name="email" required placeholder="your.email@example.com">
                         <span class="error-message"></span>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number (Optional)</label>
                        <input type="tel" id="phone" name="phone" placeholder="+91 XXXXXXXXXX">
                    </div>

                    <div class="form-group">
                        <label for="password">Create Password <span class="required">*</span></label>
                        <input type="password" id="password" name="password" required minlength="6">
                         <span class="error-message"></span>
                    </div>

                    <div class="form-group">
                        <label for="profile-photo">Upload Profile Photo (Optional)</label>
                        <input type="file" id="profile-photo" name="profile_photo" accept="image/jpeg, image/png, image/gif">
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary btn-block">Sign Up</button>
                    </div>
                </form>

                <p class="switch-form">
                    Already have an account? <a href="login.html">Login Here</a>
                </p>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-links">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="index.html#about">About Us</a></li>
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