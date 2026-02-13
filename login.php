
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
<?php
if (isset($_GET['msg']) && $_GET['msg'] === 'success' && !empty($_GET['text'])) {
    $logoutMessage = htmlspecialchars($_GET['text']);
}
?>
<script>
document.addEventListener("DOMContentLoaded", () => {
    <?php if (!empty($logoutMessage)): ?>
        showNotification("success", "<?php echo $logoutMessage; ?>");
    <?php endif; ?>
});
</script>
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
                 <li><a href="admin.php">Admin</a></li> 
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


    <main class="form-page">
        <div class="container">
            <div class="form-container">
                <h2>Login to Your Account</h2>
                
        <form id="login-form" method="POST" action="login_process.php" novalidate>
    <div class="form-group">
        <label for="email">Email <span class="required">*</span></label>
        <input type="email" id="email" name="email" required placeholder="your.email@example.com">
        <span class="error-message"></span>
    </div>

    <div class="form-group">
        <label for="password">Password <span class="required">*</span></label>
        <input type="password" id="password" name="password" required>
        <span class="error-message"></span>
    </div>

    <div class="form-group">
        <button type="submit" class="btn btn-primary btn-block">Login</button>
    </div>
</form>

                <p class="forgot-password" style="text-align: center; margin-top: 15px; font-size: 0.9em;">
                    <a href="#">Forgot Password?</a> </p>

                <p class="switch-form">
                    Don't have an account? <a href="signup.html">Sign Up Here</a> </p>
            </div>
        </div>
    </main>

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
document.addEventListener("DOMContentLoaded", function () {

    /* =========================
       LOGIN SUBMIT + SPINNER
    ========================== */
    const form = document.getElementById("login-form");
    if (!form) return;

    const btn = form.querySelector("button[type='submit']");
    const originalText = btn.innerHTML;

    form.addEventListener("submit", function (e) {
        e.preventDefault();

        // 🔄 Start spinner
        btn.disabled = true;
        btn.innerHTML = `
            <span style="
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
            Logging in...
        `;

        const formData = new FormData(form);

        fetch("process_login.php", {
            method: "POST",
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === "success") {
                showNotification("success", data.message);

                // ✅ Redirect after success
                setTimeout(() => {
                    window.location.href = "employees_dashboard.php";
                }, 1200);
            } else {
                showNotification("error", data.message);
                resetButton();
            }
        })
        .catch(() => {
            showNotification("error", "Server or network error.");
            resetButton();
        });
    });

    function resetButton() {
        btn.disabled = false;
        btn.innerHTML = originalText;
    }

    // Fix spinner stuck when using browser back
    window.addEventListener("pageshow", resetButton);


    /* =========================
       FLOATING ICON BACKGROUND
    ========================== */
    const page = document.querySelector(".form-page");
    if (page) {
        const icons = ['🎓','📘','📚','✏️','🧠','🏫'];

        function createIcon() {
            const icon = document.createElement("span");
            icon.className = "floating-icon";
            icon.textContent = icons[Math.floor(Math.random() * icons.length)];

            icon.style.left = Math.random() * 100 + "vw";
            icon.style.animationDuration = (12 + Math.random() * 10) + "s";

            page.appendChild(icon);
            setTimeout(() => icon.remove(), 22000);
        }

        setInterval(createIcon, 900);
    }
});


/* =========================
   SPINNER ANIMATION
========================= */
const style = document.createElement("style");
style.innerHTML = `
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}`;
document.head.appendChild(style);


/* =========================
   NOTIFICATION SYSTEM
========================= */
function showNotification(type, message) {
    const existing = document.querySelector(".notify");
    if (existing) existing.remove();

    const div = document.createElement("div");
    div.className = `notify notify-${type}`;
    div.textContent = message;

    Object.assign(div.style, {
        position: "fixed",
        top: "20px",
        right: "20px",
        padding: "14px 18px",
        borderRadius: "6px",
        color: "#fff",
        fontSize: "0.95rem",
        zIndex: 9999,
        background: type === "success" ? "#16a34a" : "#dc2626",
        boxShadow: "0 8px 25px rgba(0,0,0,0.15)"
    });

    document.body.appendChild(div);
    setTimeout(() => div.remove(), 3500);
}
</script>

  
    <script src="js/script.js"></script>
</body>
</html>