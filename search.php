


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SoulMate Connect - Find Your Perfect Match</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <nav class="navbar">
        <div class="container">
            <a href="index.html" class="logo">
                <img src="images/logo.png" alt="SoulMate Connect Logo"> SoulMate Connect
            </a>
            <button class="nav-toggle" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>
            <ul class="nav-links">
                <li><a href="index.html" >Home</a></li> <li><a href="search.html"class="active">Search</a></li>
                <li><a href="dashboard.html">Dashboard</a></li>
                <li><a href="admin.html">Admin</a></li>      <li><a href="signup.html">Sign Up</a></li>
                <li><a href="login.html">Login</a></li>
                <li><a href="index.html#about">About</a></li>
                <li><a href="signup.html" class="btn btn-primary btn-cta">Join Now</a></li>
            </ul>
        </div>
    </nav>

<main class="search-page">
    <div class="container search-layout">
        <aside class="search-sidebar">
            <h3>Refine Search</h3>
            <form id="filter-form">
                <div class="filter-group">
                    <h4>Age Range</h4>
                    <label for="filter-age-min">Min:</label>
                    <input type="number" id="filter-age-min" name="age_min" min="18" placeholder="18">
                    <label for="filter-age-max">Max:</label>
                    <input type="number" id="filter-age-max" name="age_max" min="18" placeholder="70">
                </div>
                <div class="filter-group">
                    <h4>Religion</h4>
                    <select id="filter-religion" name="religion">
                         <option value="">Any</option>
                         <option value="hindu">Hindu</option>
                         {/* More options */}
                    </select>
                </div>
                 <div class="filter-group">
                    <h4>Community / Caste</h4>
                    <input type="text" id="filter-caste" name="caste" placeholder="Enter Caste">
                </div>
                 <div class="filter-group">
                    <h4>Mother Tongue</h4>
                    <select id="filter-language" name="language">
                        <option value="">Any</option>
                         <option value="hindi">Hindi</option>
                         {/* More options */}
                    </select>
                </div>
                <div class="filter-group">
                    <h4>Education</h4>
                    <input type="text" id="filter-education" name="education" placeholder="e.g., Bachelor's">
                </div>
                 <div class="filter-group">
                    <h4>Occupation</h4>
                    <input type="text" id="filter-occupation" name="occupation" placeholder="e.g., Engineer">
                </div>
                 <div class="filter-group">
                    <h4>Location</h4>
                    <input type="text" id="filter-location" name="location" placeholder="Enter City/State">
                </div>
                <button type="submit" class="btn btn-primary btn-block">Apply Filters</button>
            </form>
        </aside>

        <section class="search-results">
            <h2>Matching Profiles</h2>
            <div class="profile-grid">
                <div class="profile-card">
                    <img src="images/profile-1.jpg" alt="Profile Photo">
                    <h3>Anita Sharma</h3>
                    <p><i class="fas fa-birthday-cake"></i> 28 | <i class="fas fa-briefcase"></i> Software Engineer</p>
                    <p><i class="fas fa-praying-hands"></i> Hindu | <i class="fas fa-map-marker-alt"></i> Delhi</p>
                    <a href="profile.html" class="btn btn-primary">View Profile</a>
                </div>
                <div class="profile-card">
                    <img src="images/profile-2.jpg" alt="Profile Photo">
                     <h3>Rahul Verma</h3>
                     <p><i class="fas fa-birthday-cake"></i> 30 | <i class="fas fa-user-md"></i> Doctor</p>
                     <p><i class="fas fa-praying-hands"></i> Hindu | <i class="fas fa-map-marker-alt"></i> Mumbai</p>
                    <a href="profile.html" class="btn btn-primary">Connect</a>
                </div>
                 <div class="profile-card">
                     <img src="images/profile-3.jpg" alt="Profile Photo">
                     <h3>Priya Singh</h3>
                     <p><i class="fas fa-birthday-cake"></i> 26 | <i class="fas fa-chalkboard-teacher"></i> Teacher</p>
                     <p><i class="fas fa-praying-hands"></i> Sikh | <i class="fas fa-map-marker-alt"></i> Chandigarh</p>
                     <a href="profile.html" class="btn btn-primary">View Profile</a>
                 </div>
            </div>
            <div class="pagination">
                <a href="#" class="page-link disabled">&laquo; Prev</a>
                <a href="#" class="page-link active">1</a>
                <a href="#" class="page-link">2</a>
                <a href="#" class="page-link">3</a>
                <a href="#" class="page-link">Next &raquo;</a>
            </div>
        </section>
    </div>
</main>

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
</body>
</html>