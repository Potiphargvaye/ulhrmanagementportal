<?php
session_start();
require_once "db_connection.php";

if (!isset($_SESSION['employee_id'])) {
    header("Location: login.php");
    exit;
}

$employee_id = $_SESSION['employee_id'];

$stmt = $conn->prepare("
    SELECT full_name, email, employee_id, gender, department, position, profile_image
    FROM employees
    WHERE id = ?
    LIMIT 1
");
$stmt->bind_param("i", $employee_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    session_destroy();
    header("Location: login.php");
    exit;
}

$employee = $result->fetch_assoc();

// Profile image fallback: if no image, generate initials
if (!empty($employee['profile_image']) && file_exists("uploads/" . $employee['profile_image'])) {
    $profileImage = "uploads/" . $employee['profile_image'];
    $useInitials = false;
} else {
    $profileImage = null;
    $useInitials = true;

    // Generate initials from full name
    $names = explode(" ", $employee['full_name']);
    $initials = "";
    foreach ($names as $n) {
        $initials .= strtoupper($n[0]);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - SoulMate Connect</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<style>
    /* ===== Employee Dashboard ===== */
.employee-dashboard {
    max-width: 900px;
    margin: 0 auto;
    padding: 40px 20px;  
}

.employee-welcome {
    text-align: center;
    margin-bottom: 40px;
}

.employee-welcome h3 {
    font-size: 1.8rem;
    color: #002868; /* Liberian blue */
    margin-bottom: 8px;
}

.employee-welcome p {
    color: #555;
    font-size: 1rem;
}

/* Profile Card */
.employee-profile-card {
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    padding: 25px;
    display: flex;
    flex-direction: column;
    gap: 25px;
}

/* Header */
.profile-header {
    display: flex;
    align-items: center;
    gap: 20px;
}

.profile-header img,
.profile-avatar-initials {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    border: 3px solid #BF0A30; /* Red border */
    object-fit: cover;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 1.5rem;
    color: #fff;
    background-color: #002868; /* Liberian blue fallback */
}

.profile-name h4 {
    margin: 0;
    color: #002868;
    font-size: 1.3rem;
}

.profile-name span {
    font-size: 0.95rem;
    color: #BF0A30; /* Red accent for position */
}

/* Profile details grid */
.profile-details {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 15px;
}

.detail-item {
    background-color: #f8fafc;
    padding: 14px 16px;
    border-radius: 8px;
}

.detail-item strong {
    display: block;
    font-weight: 600;
    color: #002868;
    margin-bottom: 4px;
}

.detail-item span {
    color: #333;
}

/* Responsive tweaks */
@media (max-width: 600px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
}

/*  user image in the head section */
.admin-user-info {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #002868; /* Liberian blue */
    font-weight: 500;
}

.admin-user-info img.user-avatar-img,
.admin-user-info .user-avatar-initials {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 0.9rem;
    color: #fff;
    background-color: #002868; /* Fallback color if using initials */
    border: 2px solid #BF0A30; /* Red border */
    object-fit: cover;
}

/* LOGOUT MODEL CONFRIMATION */
/* LOGOUT MODAL CONFIRMATION - COMPACT VERSION */
.modal-overlay {
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(0, 0, 0, 0.45);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 9999;
}

.modal-content {
    background: #fff;
    padding: 15px 20px;      /* smaller padding */
    border-radius: 6px;      /* slightly smaller radius */
    max-width: 300px;        /* smaller max-width */
    width: 85%;
    text-align: center;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
    font-size: 0.9rem;       /* slightly smaller font */
}

.modal-content h3 {
    margin-bottom: 10px;
    font-size: 1.1rem;
}

.modal-content p {
    margin-bottom: 15px;
}

.modal-actions {
    display: flex;
    justify-content: space-between;
    gap: 8px;                /* small gap between buttons */
}

.modal-actions button {
    flex: 1;
    padding: 6px 10px;       /* smaller button size */
    font-size: 0.85rem;      /* smaller font inside button */
    border-radius: 4px;      /* smaller button radius */
    cursor: pointer;
}


</style>
<body>

<div class="admin-panel">
    <aside class="admin-sidebar">
        <div class="sidebar-header">
            <a href="index.html" class="logo">
                 <img src="images/ULIMAGE.jpeg" alt="Logo" style="height: 35px; margin-right: 8px;"> Employee
            </a>
        </div>
        <nav class="sidebar-nav">
            <ul>
                <li><a href="employees_dashboard.php" class="nav-link active"><i class="fas fa-tachometer-alt fa-fw"></i> Dashboard</a></li>
                <li><a href="#users-content" class="nav-link"><i class="fas fa-user fa-fw"></i> Disable!</a></li>
                <li><a href="#verifications-content" class="nav-link"><i class="fas fa-user-check fa-fw"></i> Verifications</a></li>
                <li><a href="#reports-content" class="nav-link"><i class="fas fa-flag fa-fw"></i> Reported Profiles</a></li>
                <li><a href="#settings-content" class="nav-link"><i class="fas fa-cog fa-fw"></i> Settings</a></li>
                <li>
  <a href="#" class="nav-link logout-link" id="logoutBtn">
    <i class="fas fa-sign-out-alt fa-fw"></i> Logout (to Home)
  </a>
</li>

            </ul>
        </nav>
    </aside>

    <div class="admin-main">
        <header class="admin-header">
            <button id="admin-menu-toggle" class="admin-menu-toggle"><i class="fas fa-bars"></i></button>
            <h2>Employee Dashboard</h2>
            <div class="admin-user-info">
    <?php if ($useInitials): ?>
        <div class="user-avatar-initials"><?php echo $initials; ?></div>
    <?php else: ?>
        <img src="<?php echo $profileImage; ?>" alt="Profile Image" class="user-avatar-img">
    <?php endif; ?>
    <span>Welcome, <?php echo htmlspecialchars($employee['full_name']); ?>!</span>
</div>

        </header>

        <main class="admin-content-area">
<section class="employee-dashboard">
    <!-- Welcome -->
    <div class="employee-welcome">
        <h3>Welcome back, <?php echo htmlspecialchars($employee['full_name']); ?> 👋</h3>
        <p>Here’s a summary of your profile details.</p>
    </div>

    <!-- Profile Card -->
    <div class="employee-profile-card">
        <div class="profile-header">
            <?php if ($useInitials): ?>
                <div class="profile-avatar-initials"><?php echo $initials; ?></div>
            <?php else: ?>
                <img src="<?php echo $profileImage; ?>" alt="Profile Image">
            <?php endif; ?>
            <div class="profile-name">
                <h4><?php echo htmlspecialchars($employee['full_name']); ?></h4>
                <span><?php echo htmlspecialchars($employee['position']); ?></span>
            </div>
        </div>

        <div class="profile-details">
            <div class="detail-item">
                <strong>Email:</strong> <span><?php echo htmlspecialchars($employee['email']); ?></span>
            </div>
            <div class="detail-item">
                <strong>Employee ID:</strong> <span><?php echo htmlspecialchars($employee['employee_id']); ?></span>
            </div>
            <div class="detail-item">
                <strong>Gender:</strong> <span><?php echo htmlspecialchars($employee['gender']); ?></span>
            </div>
            <div class="detail-item">
                <strong>Department:</strong> <span><?php echo htmlspecialchars($employee['department']); ?></span>
            </div>
            <div class="detail-item">
                <strong>Position:</strong> <span><?php echo htmlspecialchars($employee['position']); ?></span>
            </div>
        </div>
    </div>
</section>

          

<!-- Logout Confirmation Modal -->
<div id="logoutModal" class="modal-overlay">
  <div class="modal-content">
    <h3>Confirm Logout</h3>
    <p>Are you sure you want to log out?</p>
    <div class="modal-actions">
      <button id="cancelLogout" class="btn btn-secondary">Cancel</button>
      <button id="confirmLogout" class="btn btn-primary">
        <span class="logout-text">Logout</span>
      </button>
    </div>
  </div>
</div>

        </main>
    </div>


    <script>
        document.addEventListener("DOMContentLoaded", function() {
    const logoutBtn = document.getElementById("logoutBtn");
    const modal = document.getElementById("logoutModal");
    const cancelBtn = document.getElementById("cancelLogout");
    const confirmBtn = document.getElementById("confirmLogout");
    const logoutText = confirmBtn.querySelector(".logout-text");

    // Show modal
    logoutBtn.addEventListener("click", (e) => {
        e.preventDefault();
        modal.style.display = "flex";
    });

    // Cancel logout
    cancelBtn.addEventListener("click", () => {
        modal.style.display = "none";
    });

    // Confirm logout
    confirmBtn.addEventListener("click", () => {
        // Show spinner
        logoutText.innerHTML = `<span style="
            display:inline-block;
            width:16px;
            height:16px;
            border:2px solid rgba(255,255,255,0.4);
            border-top-color:#fff;
            border-radius:50%;
            animation:spin 0.8s linear infinite;
            margin-right:8px;
            vertical-align:middle;
        "></span> Logging out...`;

        // Send logout request via fetch
        fetch("logout.php", { method: "POST" })
            .then(res => res.json())
            .then(data => {
                if (data.status === "success") {
                    window.location.href = "login.php?msg=success&text=" + encodeURIComponent(data.message);
                } else {
                    showNotification("error", data.message);
                    logoutText.textContent = "Logout";
                }
            })
            .catch(() => {
                showNotification("error", "Server error during logout.");
                logoutText.textContent = "Logout";
            });
    });
});

    </script>
</div><script src="js/script.js"></script>
</body>
</html>