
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

    <main class="form-page">
        <div class="container">
            <div class="form-container">
                <h2>Create Your Account</h2>
                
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

                <p class="switch-form">
                    Already have an account? <a href="login.php" >Login Here</a>
                </p>
            </div>
        </div>
    </main>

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
                    <li><a href="dashboard.html">Live Demo</a></li>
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


    <script>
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

    </script>
    <script src="js/script.js"></script>
</body>
</html>


















