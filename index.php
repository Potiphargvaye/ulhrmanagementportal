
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
    <?php if (isset($_SESSION["notify"])): ?>
<div id="notification" class="notify <?= $_SESSION["notify"]["type"]; ?>">
    <i class="fas <?= $_SESSION["notify"]["type"] === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>"></i>
    <span><?= $_SESSION["notify"]["message"]; ?></span>
</div>
<?php unset($_SESSION["notify"]); endif; ?>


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


    <header class="hero-section">
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <h1>Employee Database</h1>

        <p style="max-width: 700px; line-height: 1.7;">
            Secure, centralized, and professional Human Resource Management System
            designed for the University of Liberia.
            
        </p>

        <div class="hero-form-container">
            <h3>Let’s get you started — Create your employee account</h3>

<form id="quick-register-form" class="quick-register-form" enctype="multipart/form-data">
    <!-- Employee Full Name -->
    <div class="form-group">
        <label for="emp-name">Full Name</label>
        <input type="text" id="emp-name" name="full_name" placeholder="Enter your full name" required>
    </div>

    <!-- Employee Email -->
    <div class="form-group">
        <label for="emp-email">Official Email Address</label>
        <input type="email" id="emp-email" name="email" placeholder="example@ul.edu.lr" required>
    </div>

    <!-- Employee ID -->
    <div class="form-group">
        <label for="emp-id">Employee ID</label>
        <input type="text" id="emp-id" name="employee_id" placeholder="UL-EMP-XXXX" required>
    </div>

    <!-- Gender -->
    <div class="form-group">
        <label for="hero-gender">Gender</label>
        <select id="hero-gender" name="gender" required>
            <option value="" disabled selected>Select Gender</option>
            <option value="male">Male</option>
            <option value="female">Female</option>
            <option value="other">Other</option>
        </select>
    </div>

    <!-- Department -->
    <div class="form-group">
        <label for="emp-department">Department</label>
        <input type="text" id="emp-department" name="department" placeholder="e.g. Human Resources" required>
    </div>

    <!-- Position -->
    <div class="form-group">
        <label for="emp-position">Position / Role</label>
        <input type="text" id="emp-position" name="position" placeholder="e.g. Administrative Officer" required>
    </div>

    <!-- Profile Image (Optional) -->
    <div class="form-group">
        <label for="emp-image">Profile Image (Optional)</label>
        <input type="file" id="emp-image" name="profile_image" accept="image/*">
    </div>

    <!-- Password -->
    <div class="form-group">
        <label for="emp-password">Create Password</label>
        <input type="password" id="emp-password" name="password" placeholder="Create a secure password" required>
    </div>

    <!-- Submit -->
    <button type="submit" class="btn btn-primary" id="createAccountBtn">
        Create account
    </button>
</form>

        </div>
    </div>
</header>

<section class="system-overview" style="background:#ffffff;">
    <div class="container">
        <div class="overview-content" style="display:flex; align-items:center; gap:40px; flex-wrap:wrap;">

            <!-- LEFT CONTENT -->
            <div class="overview-text" style="flex:1; min-width:300px;">
                <h1 style="font-size:2.5rem; line-height:1.2;">
                    <span style="color:#0033a0;">Human Resources</span>
                    <span style="color:#c8102e;"> Employee Database</span>
                </h1>

                <p style="margin-top:15px; font-weight:500; color:#555;">
                    Secure • Centralized • Professional Staff Management System
                </p>

                <p style="margin-top:15px; line-height:1.7; color:#666; max-width:600px;">
                    Designed to modernize and simplify Human Resource operations at the
                    University of Liberia. Our system provides a reliable platform for
                    managing faculty and administrative staff records with accuracy,
                    security, and real-time accessibility.
                </p>

                <div class="overview-buttons" style="margin-top:25px; display:flex; gap:15px; flex-wrap:wrap;">
                    <a href="signup.php" id="secureAccessBtn" class="btn btn-primary">
    <i class="fas fa-lock"></i>
    <span class="btn-text">Access Secure Portal</span>
</a>

                    <a href="#features" class="btn btn-secondary">
                        <i class="fas fa-info-circle"></i> Learn More
                    </a>
                </div>

                <div class="overview-highlights" style="margin-top:25px; display:flex; gap:20px; flex-wrap:wrap;">
                    <span><i class="fas fa-check-circle" style="color:#0033a0;"></i> 100% Secure</span>
                    <span><i class="fas fa-check-circle" style="color:#c8102e;"></i> Role-Based Access</span>
                    <span><i class="fas fa-check-circle" style="color:#0033a0;"></i> 24/7 Availability</span>
                </div>
            </div>

            <!-- RIGHT CONTENT -->
            <div class="overview-visual" style="flex:1; min-width:300px;">
                <div class="dashboard-preview" style="
                    border:1px solid #e5e5e5;
                    border-radius:10px;
                    overflow:hidden;
                    box-shadow:0 10px 30px rgba(0,0,0,0.08);
                ">
                    <div class="preview-header" style="
                        background:#f8f9fa;
                        padding:10px 15px;
                        display:flex;
                        justify-content:space-between;
                        align-items:center;
                    ">
                        <div class="preview-dots">
                            <span style="background:#c8102e; width:10px; height:10px; border-radius:50%; display:inline-block;"></span>
                            <span style="background:#ffffff; width:10px; height:10px; border-radius:50%; display:inline-block; border:1px solid #ccc;"></span>
                            <span style="background:#0033a0; width:10px; height:10px; border-radius:50%; display:inline-block;"></span>
                        </div>
                        <strong style="font-size:0.9rem;">HR Dashboard Overview</strong>
                        <span style="color:green; font-size:0.8rem;">● Live</span>
                    </div>

                    <div class="preview-content" style="padding:20px;">
                       <div class="preview-stats" style="display:flex; justify-content:space-between; text-align:center;">
    <div>
        <h3 style="color:#0033a0;">
            <span id="employeeCounter" data-target="1250">0</span>+
        </h3>
        <p>Employees</p>
    </div>
                            <div>
                                <h3 style="color:#c8102e;">24/7</h3>
                                <p>System Access</p>
                            </div>
                            <div>
                                <h3 style="color:#0033a0;">100%</h3>
                                <p>Data Security</p>
                            </div>
                        </div>

                        <div style="text-align:center; margin-top:20px;">
                            <a href="dashboard.html" class="btn btn-primary">
                                <i class="fas fa-rocket"></i> View System Demo
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


<section id="features" class="features-section">
    <div class="container">
        <h2 style="color:#0033a0;">Database <span class="blue-text">Features</span></h2>
        <div class="features-grid" style="display:grid; grid-template-columns:repeat(auto-fit,minmax(280px,1fr)); gap:30px;">

            <!-- CARD 1: Employee Records -->
            <div class="feature-item" style="border-top:4px solid #BF0A30; padding:20px; border-radius:10px;">
                <i class="fas fa-user-tie fa-3x" style="color:#BF0A30;"></i>
                <h3>Employee Records</h3>
                <p>Secure digital storage of staff personal, academic, and employment data with advanced search capabilities.</p>
                <ul class="feature-list">
                    <li><i class="fas fa-check-circle blue-text"></i> Complete employment history</li>
                    <li><i class="fas fa-check-circle blue-text"></i> Document management</li>
                    <li><i class="fas fa-check-circle blue-text"></i> Custom reporting</li>
                    <li><i class="fas fa-check-circle blue-text"></i> Bulk import/export</li>
                </ul>
            </div>

            <!-- CARD 2: HR Administration -->
            <div class="feature-item" style="border-top:4px solid #BF0A30; padding:20px; border-radius:10px;">
                <i class="fas fa-tasks fa-3x" style="color:#BF0A30;"></i>
                <h3>HR Administration</h3>
                <p>Manage, edit, approve, and print employee records with role-based access control and workflow automation.</p>
                <ul class="feature-list">
                    <li><i class="fas fa-check-circle red-text"></i> Leave management</li>
                    <li><i class="fas fa-check-circle red-text"></i> Performance tracking</li>
                    <li><i class="fas fa-check-circle red-text"></i> Contract management</li>
                    <li><i class="fas fa-check-circle red-text"></i> Payroll integration</li>
                </ul>
            </div>

            <!-- CARD 3: Data Security -->
            <div class="feature-item" style="border-top:4px solid #BF0A30; padding:20px; border-radius:10px;">
                <i class="fas fa-shield-alt fa-3x blue-text"></i>
                <h3>Data Security</h3>
                <p>Advanced encryption, role-based access, and institutional data protection compliant with national regulations.</p>
                <ul class="feature-list">
                    <li><i class="fas fa-check-circle" style="color:#BF0A30;"></i> AES-256 encryption</li>
                    <li><i class="fas fa-check-circle" style="color:#BF0A30;"></i> Multi-factor authentication</li>
                    <li><i class="fas fa-check-circle" style="color:#BF0A30;"></i> Audit trail logging</li>
                    <li><i class="fas fa-check-circle" style="color:#BF0A30;"></i> Automated backups</li>
                </ul>
            </div>
        </div>
       <div class="features-cta" style="text-align:center; margin-top:30px;">
    <a href="login.html" class="btn btn-primary btn-large" id="featuresCTA" style="background:#BF0A30; color:#ffffff; border:none; transition:0.3s;">
        <i class="fas fa-rocket"></i> Start Using Now
    </a>
</div>
<!-- Inline CSS for hover -->
<style>
    #featuresCTA:hover {
        background:#ffffff !important;
        color:#BF0A30 !important;
        border:2px solid #0a43bf !important;
    }
</style>

    </div>
</section>


   <header class="hero-section">
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <h1 style="margin-bottom:30px;">How Our HR System Works</h1>

        <div class="hero-form-container" style="display:flex; flex-direction:column; gap:25px;">

            <!-- STEP 1 -->
            <div style="display:flex; align-items:flex-start; gap:15px;">
                <div style="font-size:2rem; color:#BF0A30; font-weight:bold;">1</div>
                <div>
                    <h3 style="margin:0;">Create Account <i class="fas fa-user-plus" style="color:#002868; margin-left:10px;"></i></h3>
                    <p style="margin-top:5px; color:#555;">
                        HR administrators create accounts with role-based permissions.
                    </p>
                </div>
            </div>

            <!-- STEP 2 -->
            <div style="display:flex; align-items:flex-start; gap:15px;">
                <div style="font-size:2rem; color:#BF0A30; font-weight:bold;">2</div>
                <div>
                    <h3 style="margin:0;">Add Employees <i class="fas fa-database" style="color:#002868; margin-left:10px;"></i></h3>
                    <p style="margin-top:5px; color:#555;">
                        Import or manually add employee records with all necessary details.
                    </p>
                </div>
            </div>

            <!-- STEP 3 -->
            <div style="display:flex; align-items:flex-start; gap:15px;">
                <div style="font-size:2rem; color:#BF0A30; font-weight:bold;">3</div>
                <div>
                    <h3 style="margin:0;">Manage & Analyze <i class="fas fa-chart-line" style="color:#002868; margin-left:10px;"></i></h3>
                    <p style="margin-top:5px; color:#555;">
                        Track performance, generate reports, and make data-driven decisions.
                    </p>
                </div>
            </div>

        </div>
         <!-- Statistics Card Section -->
<div class="stats-container" style="display:flex; justify-content:space-between; flex-wrap:wrap; margin-top:40px; gap:15px;">

    <!-- Stat 1 -->
    <div class="stat-box" style="
        flex:1; 
        min-width:180px; 
        max-width:calc(25% - 15px);
        background:#ffffff; 
        border-left:4px solid #BF0A30; 
        padding:15px; 
        border-radius:8px; 
        box-shadow:0 4px 12px rgba(0,0,0,0.08); 
        text-align:center; 
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    ">
        <div class="stat-number" style="font-size:1.8rem; font-weight:bold; color:#002868;">50+</div>
        <div class="stat-text" style="margin-top:6px; font-weight:500; color:#555;">Years of Service</div>
    </div>

    <!-- Stat 2 -->
    <div class="stat-box" style="
        flex:1; 
        min-width:180px; 
        max-width:calc(25% - 15px);
        background:#ffffff; 
        border-left:4px solid #002868; 
        padding:15px; 
        border-radius:8px; 
        box-shadow:0 4px 12px rgba(0,0,0,0.08); 
        text-align:center;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    ">
        <div class="stat-number" style="font-size:1.8rem; font-weight:bold; color:#BF0A30;">15</div>
        <div class="stat-text" style="margin-top:6px; font-weight:500; color:#555;">University Departments</div>
    </div>

    <!-- Stat 3 (Animated Counter) -->
    <div class="stat-box" style="
        flex:1; 
        min-width:180px; 
        max-width:calc(25% - 15px);
        background:#ffffff; 
        border-left:4px solid #BF0A30; 
        padding:15px; 
        border-radius:8px; 
        box-shadow:0 4px 12px rgba(0,0,0,0.08); 
        text-align:center;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    ">
        <div class="stat-number" id="facultyCounter" style="font-size:1.8rem; font-weight:bold; color:#002868;">2220</div>
        <div class="stat-text" style="margin-top:6px; font-weight:500; color:#555;">Faculty & Staff</div>
    </div>

    <!-- Stat 4 -->
    <div class="stat-box" style="
        flex:1; 
        min-width:180px; 
        max-width:calc(25% - 15px);
        background:#ffffff; 
        border-left:4px solid #002868; 
        padding:15px; 
        border-radius:8px; 
        box-shadow:0 4px 12px rgba(0,0,0,0.08); 
        text-align:center;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    ">
        <div class="stat-number" style="font-size:1.8rem; font-weight:bold; color:#BF0A30;">24/7</div>
        <div class="stat-text" style="margin-top:6px; font-weight:500; color:#555;">System Availability</div>
    </div>

</div>

<!-- Hover Animation -->
<style>
.stats-container .stat-box:hover {
    transform: translateY(-5px) scale(1.03);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

/* Responsive adjustments */
@media screen and (max-width: 992px) {
    .stats-container .stat-box {
        max-width:48%; 
        flex:1 1 48%;
    }
}

@media screen and (max-width: 600px) {
    .stats-container .stat-box {
        max-width:100%; 
        flex:1 1 100%;
        padding:12px;
    }
    .stats-container .stat-number {
        font-size:1.5rem !important;
    }
}
</style>
    </div>
</header>


    <section id="testimonials" class="testimonials-section">
        <div class="container">
            <h2 style="color:#0033a0;">Success Stories What Our Staff Say</h2>
            <div class="testimonials-slider">
                <div class="testimonial-item">
                    <img src="images/ULIMAGE.jpeg" alt="User Testimonial 1">
                    <blockquote>
                        "The HR database has revolutionized how we manage employee records. Everything is now centralized and accessible."
                    </blockquote>
                    <cite>– Dr. Jane Smith
D             ean, Faculty of Science</cite>
                </div>
                <div class="testimonial-item">
                    <img src="images/ULIMAGE.jpeg" alt="User Testimonial 2">
                    <blockquote>
                        "With this system, compliance reporting is faster and more accurate, saving us time while maintaining high standards."
                    </blockquote>
                    <cite>– John Doe HR Director</cite>
                </div>
            </div>
        </div>
    </section>

     <section id="about" class="about-section">
        <div class="container">
            <h2>About SoulMate Connect</h2>
            <p> The University of Liberia Human Resources Management System is dedicated to supporting effective workforce administration through a secure, reliable, and user-friendly digital platform. We recognize the importance of accurate employee records, transparency, and efficient HR processes in achieving institutional excellence.</p>
            <p>By leveraging modern technology, the system centralizes staff data, improves operational efficiency, and ensures data privacy and compliance with institutional policies. Join the University of Liberia as we modernize human resource management and strengthen service delivery across all departments.</p>
        </div>
    </section>

<!-- WhatsApp Floating Button -->
<div class="whatsapp-float" id="whatsappFloat">
    <a href="https://wa.me/250788123456
" target="_blank" class="whatsapp-link" 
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



    <script>
        //My counter script 
document.addEventListener("DOMContentLoaded", function () {
    const counter = document.getElementById("employeeCounter");
    if (!counter) return;

    const target = +counter.getAttribute("data-target");
    const duration = 1700; // ms
    const increment = Math.ceil(target / (duration / 16));

    let current = 0;

    const updateCounter = () => {
        current += increment;
        if (current >= target) {
            counter.textContent = target.toLocaleString();
        } else {
            counter.textContent = current.toLocaleString();
            requestAnimationFrame(updateCounter);
        }
    };

    updateCounter();
});

// the loading spinner script logic 

document.addEventListener("DOMContentLoaded", resetButtonState);
window.addEventListener("pageshow", resetButtonState);

function resetButtonState() {
    const btn = document.getElementById("secureAccessBtn");
    if (!btn) return;

    btn.classList.remove("loading");
    btn.innerHTML = `
        <i class="fas fa-lock"></i>
        <span class="btn-text">Access Secure Portal</span>
    `;
}

document.addEventListener("DOMContentLoaded", function () {
    const btn = document.getElementById("secureAccessBtn");
    if (!btn) return;

    btn.addEventListener("click", function (e) {
        e.preventDefault();

        btn.classList.add("loading");
        btn.innerHTML = `
            <span class="spinner"></span>
            Redirecting...
        `;

        setTimeout(() => {
            window.location.href = btn.getAttribute("href");
        }, 1200);
    });
});

//=== loading spinner logic for the creat account button AND NOTIFICATION SYSTEM=====

document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("quick-register-form");
    const btn  = document.getElementById("createAccountBtn");

    if (!form || !btn) return;

    const resetButton = () => {
        btn.disabled = false;
        btn.innerHTML = "Create account";
    };

    window.addEventListener("pageshow", resetButton);
    resetButton();

    form.addEventListener("submit", async function (e) {
        e.preventDefault();

        btn.disabled = true;
        btn.innerHTML = `
            <span class="spinner" style="
                display:inline-block;
                width:16px;
                height:16px;
                border:2px solid rgba(255,255,255,0.4);
                border-top-color:#fff;
                border-radius:50%;
                animation:spin 0.8s linear infinite;
                margin-right:8px;
                vertical-align:middle;
            "></span>
            Creating account…
        `;

        const formData = new FormData(form);

        try {
               const res = await fetch("process_register.php", {
                method: "POST",
                body: formData
            });

            const data = await res.json();

            if (data.status === "error") {
                showNotification("error", data.message);
                resetButton();
            } else if (data.status === "success") {
                showNotification("success", data.message);
                setTimeout(() => {
                    window.location.href = "login.php";
                }, 1500);
            }
        } catch (err) {
            console.error(err);
            showNotification("error", "Server or network error.");
            resetButton();
        }
    });
});

// Spinner animation
const style = document.createElement("style");
style.innerHTML = `
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}`;
document.head.appendChild(style);

// Notification system
function showNotification(type, message) {
    let existing = document.querySelector('.notification');
    if (existing) existing.remove();

    const div = document.createElement('div');
    div.className = `notification ${type}`;
    div.innerText = message;

    div.style.cssText = `
        position:fixed;
        top:20px;
        right:20px;
        padding:15px 20px;
        border-radius:6px;
        background:${type==='success'?'#0033a0':'#BF0A30'};
        color:#fff;
        font-weight:500;
        box-shadow:0 4px 12px rgba(0,0,0,0.15);
        z-index:9999;
        opacity:0;
        transition:opacity 0.4s, transform 0.4s;
    `;

    document.body.appendChild(div);
    requestAnimationFrame(() => {
        div.style.opacity = 1;
        div.style.transform = "translateY(0)";
    });

    setTimeout(() => {
        div.style.opacity = 0;
        div.style.transform = "translateY(-20px)";
        setTimeout(() => div.remove(), 400);
    }, 8000);
}


// Animate number counters for selected stats
function animateStatCounters() {
    const counters = document.querySelectorAll('.stat-number');
    counters.forEach(counter => {
        // Skip 24/7 card
        if (counter.innerText.includes('24/7')) return;

        const target = parseInt(counter.innerText.replace(/[^0-9]/g, '')) || parseInt(counter.getAttribute('data-target')) || 0;
        let count = 0;
        const duration = 2000; // animation duration in ms
        const increment = Math.ceil(target / (duration / 20)); // increment per 20ms

        const updateCounter = setInterval(() => {
            count += increment;
            if (count > target) count = target;
            counter.innerText = count.toLocaleString();
            if (count >= target) clearInterval(updateCounter);
        }, 20);
    });
}
// Run counter when page loads
window.addEventListener('DOMContentLoaded', animateStatCounters);

</script>

    <script src="js/script.js"></script>
</body>
</html>


