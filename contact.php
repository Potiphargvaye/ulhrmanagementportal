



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
                <img src="images/ULIMAGE.jpeg" alt="SoulMate Connect Logo"> UL HR MANAGEMENT 
            </a>
            
            <button class="nav-toggle" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>
            <ul class="nav-links">
                <li><a href="index.php" class="active">Home</a></li> 
                <li><a href="dashboard.php">Demo</a></li>
                <li><a href="about_us.php">About Us</a></li>      
                <li><a href="contact.php">Contact</a></li>
                 <li><a href="admin.php" style="color: #c8102e;">Admin</a></li> 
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


   


<section class="page-header" style="background:#f8fafc; padding:60px 20px; text-align:center;">
    <div class="container">
        <h1 style="color:#002868;">Contact Human Resources</h1>
        <p style="max-width:700px; margin:15px auto; color:#555; line-height:1.7;">
            We are here to support faculty, staff, and stakeholders. Reach out to the University of Liberia
            Human Resources Department for inquiries, support, or official correspondence.
        </p>
    </div>
</section>

<section class="contact-info-section" style="padding:60px 20px; background:#ffffff;">
    <div class="container" style="display:flex; flex-wrap:wrap; gap:30px;">

        <!-- Address -->
        <div style="flex:1; min-width:260px;">
            <h3 style="color:#002868;"><i class="fas fa-map-marker-alt" style="color:#BF0A30;"></i> Office Address</h3>
            <p style="margin-top:10px; color:#555;">
                University of Liberia<br>
                Capitol Hill Campus<br>
                Monrovia, Liberia
            </p>
        </div>

        <!-- Contact -->
        <div style="flex:1; min-width:260px;">
            <h3 style="color:#002868;"><i class="fas fa-phone" style="color:#BF0A30;"></i> Contact Details</h3>
            <p style="margin-top:10px; color:#555;">
                Phone: +231 770 123 456<br>
                Email: <a href="mailto:hr@ul.edu.lr" style="color:#002868;">hr@ul.edu.lr</a>
            </p>
        </div>

        <!-- Hours -->
        <div style="flex:1; min-width:260px;">
            <h3 style="color:#002868;"><i class="fas fa-clock" style="color:#BF0A30;"></i> Business Hours</h3>
            <p style="margin-top:10px; color:#555;">
                Monday – Friday<br>
                8:00 AM – 5:00 PM
            </p>
        </div>

    </div>
</section>
<section class="contact-form-section" style="padding:60px 20px; background:#f8fafc;">
    <div class="container" style="max-width:800px;">

        <h2 style="text-align:center; color:#002868;">Send Us a Message</h2>
        <p style="text-align:center; margin:10px auto 30px; color:#555;">
            Fill out the form below and our HR team will respond promptly.
        </p>

        <form style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
            
            <input type="text" placeholder="Full Name" required
                   style="grid-column:span 2; padding:14px; border:1px solid #e2e8f0; border-radius:8px;">

            <input type="email" placeholder="Email Address" required
                   style="padding:14px; border:1px solid #e2e8f0; border-radius:8px;">

            <input type="text" placeholder="Subject" required
                   style="padding:14px; border:1px solid #e2e8f0; border-radius:8px;">

            <textarea placeholder="Your Message" rows="5" required
                      style="grid-column:span 2; padding:14px; border:1px solid #e2e8f0; border-radius:8px;"></textarea>

            <button type="submit" class="btn btn-primary"
                    style="grid-column:span 2; background:#BF0A30; color:#fff;">
                <i class="fas fa-paper-plane"></i> Send Message
            </button>
        </form>

    </div>
</section>

<section class="map-section" style="width:100%; height:450px;">
    <iframe
        src="https://www.google.com/maps?q=University%20of%20Liberia%20Capitol%20Hill&output=embed"
        width="100%"
        height="100%"
        style="border:0;"
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
    </iframe>
</section>

   

     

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
                    <li><a href="index.html">Home</a></li>
                    <li><a href="#features">Features</a></li>
                    <li><a href="login.html">Login</a></li>
                    <li><a href="dashboard.html">Live Demo</a></li>
                    <li><a href="#about">About Us</a></li>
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

<style>
    html, body {
    max-width: 100%;
    overflow-x: hidden;
}

.container {
    width: 100%;
    max-width: 1200px;
    padding-left: 16px;
    padding-right: 16px;
    margin-left: auto;
    margin-right: auto;
    box-sizing: border-box;
}

.contact-form-section form {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

/* Mobile fix */
@media (max-width: 600px) {
    .contact-form-section form {
        grid-template-columns: 1fr;
    }

    .contact-form-section form input,
    .contact-form-section form textarea,
    .contact-form-section form button {
        grid-column: span 1 !important;
        width: 100%;
    }
}

.map-section {
    width: 100%;
    max-width: 100%;
    overflow: hidden;
}

.map-section iframe {
    width: 100%;
    height: 100%;
    border: 0;
}

.contact-info-section * {
    box-sizing: border-box;
}

</style>
    <script src="js/script.js"></script>
</body>
</html>


