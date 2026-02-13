<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SoulMate Connect</title>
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
                <img src="images/ULIMAGE.jpeg" alt="SoulMate Connect Logo"> UL HR MANAGEMENT 
            </a>
            
            <button class="nav-toggle" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>
            <ul class="nav-links">
                <li><a href="index.php" class="active">Home</a></li> 
                <li><a href="index.php">Demo</a></li>
                <li><a href="about_us.php">About Us</a></li>      
                <li><a href="contact.php">Contact</a></li>
                 <li><a href="admin_login.php" style="color: #c8102e;">Admin</a></li> 
                 <li>
  <a href="signup.php"
     style="
        display:inline-block;
        padding:6px 14px;
        font-size:0.85rem;
        background:#BF0A30;
        color:#ffffff;
        border-radius:5px;
        text-decoration:none;
        font-weight:500;
        transition:background 0.25s ease, transform 0.2s ease;
     "
     onmouseover="this.style.background='#0033a0'; this.style.transform='translateY(-1px)'"
     onmouseout="this.style.background='#BF0A30'; this.style.transform='none'">
     Sign Up
  </a>
</li>
            </ul>
        </div>
    </nav>



   <!-- ABOUT US PAGE CONTENT -->
<section id="about" class="about-section">
    <div class="container">

        <!-- Page Header -->
        <div class="section-header" style="text-align:center; margin-bottom:40px;">
            <h1 style="color:#0033a0;">About the Human Resources Management System</h1>
            
            <p style="max-width:800px; margin:15px auto; color:#555;">
                Empowering the University of Liberia with modern, secure, and efficient human resource management solutions.
            </p>
        </div>

        <!-- Introduction -->
        <div style="max-width:900px; margin:0 auto 50px auto; text-align:center;">
            <p>
                The University of Liberia Human Resources Management System (HRMS) is a centralized digital platform 
                designed to manage employee records, streamline HR operations, and support data-driven decision-making 
                across all university departments.
            </p>
        </div>

        <!-- Mission / Vision / Values -->
        <div class="features-grid" style="margin-bottom:60px;">

            <div class="feature-item">
                <i class="fas fa-bullseye fa-3x " style="color:#0033a0;"></i>
                <h3>Our Mission</h3>
                <p>
                    To provide a secure, efficient, and transparent HR system that supports institutional growth,
                    accountability, and staff development.
                </p>
            </div>

            <div class="feature-item">
                <i class="fas fa-eye fa-3x red-text"></i>
                <h3>Our Vision</h3>
                <p>
                    To be a model HR digital platform for higher education institutions across Liberia and West Africa.
                </p>
            </div>

            <div class="feature-item">
                <i class="fas fa-handshake fa-3x" style="color:#0033a0;"></i>
                <h3>Our Core Values</h3>
                <p>
                    Integrity, transparency, data security, professionalism, and service excellence.
                </p>
            </div>

        </div>

        <!-- What We Do -->
        <div style="margin-bottom:60px;">
            <h2 style="color:#0033a0; text-align:center;">What This System Does</h2>

            <div class="features-grid" style="margin-top:30px;">
                <div class="feature-item">
                    <i class="fas fa-user-tie fa-3x " style="color:#BF0A30;"></i>
                    <h3>Employee Management</h3>
                    <p>
                        Maintain accurate digital records for academic and non-academic staff, including employment history and documents.
                    </p>
                </div>

                <div class="feature-item">
                    <i class="fas fa-tasks fa-3x t" style="color:#0033a0;"></i>
                    <h3>HR Operations</h3>
                    <p>
                        Manage leave, contracts, performance evaluations, and approvals with role-based access.
                    </p>
                </div>

                <div class="feature-item">
                    <i class="fas fa-shield-alt fa-3x" style="color:#BF0A30;"></i>
                    <h3>Data Security</h3>
                    <p>
                        Protect sensitive staff information with advanced security controls and audit trails.
                    </p>
                </div>

                <div class="feature-item">
                    <i class="fas fa-chart-line fa-3x " style="color:#0033a0;"></i>
                    <h3>Reporting & Analytics</h3>
                    <p>
                        Generate accurate HR reports to support strategic planning and compliance.
                    </p>
                </div>
            </div>
        </div>

        <!-- Who Uses the System -->
        <div style="margin-bottom:60px; text-align:center;">
            <h2 style="color:#0033a0;">Who Uses This Platform</h2>
            <p style="max-width:800px; margin:15px auto; color:#555;">
                This system is designed for HR administrators, university management,department heads,
                and authorized staff responsible for human resource operations.
            </p>
        </div>

        <!-- Commitment -->
        <div style="background:#f9f9f9; padding:40px; border-radius:10px; text-align:center;">
            <h2 style="color:#BF0A30;">Our Commitment</h2>
            <p style="max-width:850px; margin:15px auto;">
                The University of Liberia is committed to continuous improvement, data integrity, and the
                adoption of modern technologies that enhance service delivery, staff welfare, and institutional excellence.
            </p>
        </div>


        
        <!-- LEADERSHIP SECTION -->
<section class="leadership-section" style="margin:70px 0;">
    <div class="container">

        <div class="section-header" style="text-align:center; margin-bottom:40px;">
            <h2 style="color:#0033a0;">Leadership & Administration</h2>
            <p style="max-width:800px; margin:12px auto; color:#555;">
                Meet the leadership team guiding human resources excellence at the University of Liberia.
            </p>
        </div>

        <div class="features-grid">
<!-- Leader 2 -->
<div class="feature-item" style="
    text-align:center;
    border-top:4px solid #BF0A30;
    padding-top:20px;
    transition:transform 0.3s ease, box-shadow 0.3s ease;
" 
onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 10px 22px rgba(0,0,0,0.15)';"
onmouseout="this.style.transform='none'; this.style.boxShadow='none';">

    <img src="images/ULIMAGE.jpeg" alt="Deputy HR Director"
         style="
            width:120px;
            height:120px;
            border-radius:50%;
            object-fit:cover;
            margin-bottom:15px;
            border:4px solid #BF0A30;
         ">

    <h3>Mr. John Doe</h3>
    <p style="font-weight:600; color:#0033a0;">Deputy HR Director</p>
    <p>
        Manages daily HR operations, employee relations, and performance management.
    </p>

    <div style="margin-top:10px;">
        <a href="#" style="color:#0033a0; margin:0 6px;"><i class="fab fa-linkedin"></i></a>
        <a href="#" style="color:#0033a0; margin:0 6px;"><i class="fab fa-twitter"></i></a>
        <a href="#" style="color:#0033a0; margin:0 6px;"><i class="fas fa-envelope"></i></a>
    </div>
</div>


<!-- Leader 2 -->
<div class="feature-item" style="
    text-align:center;
    border-top:4px solid #BF0A30;
    padding-top:20px;
    transition:transform 0.3s ease, box-shadow 0.3s ease;
" 
onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 10px 22px rgba(0,0,0,0.15)';"
onmouseout="this.style.transform='none'; this.style.boxShadow='none';">

    <img src="images/ULIMAGE.jpeg" alt="Deputy HR Director"
         style="
            width:120px;
            height:120px;
            border-radius:50%;
            object-fit:cover;
            margin-bottom:15px;
            border:4px solid #BF0A30;
         ">

    <h3>Mr. John Doe</h3>
    <p style="font-weight:600; color:#0033a0;">Deputy HR Director</p>
    <p>
        Manages daily HR operations, employee relations, and performance management.
    </p>

    <div style="margin-top:10px;">
        <a href="#" style="color:#0033a0; margin:0 6px;"><i class="fab fa-linkedin"></i></a>
        <a href="#" style="color:#0033a0; margin:0 6px;"><i class="fab fa-twitter"></i></a>
        <a href="#" style="color:#0033a0; margin:0 6px;"><i class="fas fa-envelope"></i></a>
    </div>
</div>


            <!-- Leader 3 -->
           <!-- Leader 2 -->
<div class="feature-item" style="
    text-align:center;
    border-top:4px solid #BF0A30;
    padding-top:20px;
    transition:transform 0.3s ease, box-shadow 0.3s ease;
" 
onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 10px 22px rgba(0,0,0,0.15)';"
onmouseout="this.style.transform='none'; this.style.boxShadow='none';">

    <img src="images/ULIMAGE.jpeg" alt="Deputy HR Director"
         style="
            width:120px;
            height:120px;
            border-radius:50%;
            object-fit:cover;
            margin-bottom:15px;
            border:4px solid #BF0A30;
         ">

    <h3>Mr. John Doe</h3>
    <p style="font-weight:600; color:#0033a0;">Deputy HR Director</p>
    <p>
        Manages daily HR operations, employee relations, and performance management.
    </p>

    <div style="margin-top:10px;">
        <a href="#" style="color:#0033a0; margin:0 6px;"><i class="fab fa-linkedin"></i></a>
        <a href="#" style="color:#0033a0; margin:0 6px;"><i class="fab fa-twitter"></i></a>
        <a href="#" style="color:#0033a0; margin:0 6px;"><i class="fas fa-envelope"></i></a>
    </div>
</div>
        </div>
    </div>
</section>

    </div>
</section>


    <!-- WhatsApp Floating Button -->
<div class="whatsapp-float" id="whatsappFloat">
    <a href="https://wa.me/YOUR_ACTUAL_NUMBER" target="_blank" class="whatsapp-link" 
       aria-label="Chat with us on WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>
</div>


    <footer class="footer">
    <div class="container">
        <div class="footer-content">

            <!-- Logo / Location Section -->
           <div class="footer-logo">
    <div style="
        width:60px;
        height:60px;
        border-radius:50%;
        background:#ffffff;
        display:flex;
        align-items:center;
        justify-content:center;
        margin-bottom:10px;
        box-shadow:0 4px 10px rgba(0,0,0,0.15);
        overflow:hidden;
    ">
        <img 
            src="images/ULIMAGE.jpeg" 
            alt="University of Liberia Logo"
            style="width:100%; height:100%; object-fit:cover;"
        >
    </div>
    <h4>University of Liberia</h4>
    <p>Capitol Hill, Monrovia<br>Liberia, West Africa</p>
</div>
            <div class="footer-links">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="#features">Features</a></li>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="dashboard.php">Live Demo</a></li>
                    <li><a href="about_us.php">About Us</a></li>
                </ul>
            </div>

            <!-- Social Links -->
            <div class="footer-social">
                <h4>Follow Us</h4>
                <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            </div>

            <!-- Contact Info -->
            <div class="footer-contact">
                <h4>Contact Us</h4>
                <p><i class="fas fa-envelope"></i> hr@ul.edu.lr</p>
                <p><i class="fas fa-phone"></i> +231 770 123 456</p>
                <p><i class="fas fa-clock"></i> Mon – Fri: 8:00AM – 5:00PM</p>
            </div>

        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <p>
                &copy; <span id="current-year"></span> University of Liberia — Human Resources Department.  
                All Rights Reserved.
            </p>
            <p style="margin-top:6px;">
                Developed by: <strong>Richman R. Gaye</strong>
            </p>
        </div>
    </div>
</footer>

    <script src="js/script.js"></script>
</body>
</html>