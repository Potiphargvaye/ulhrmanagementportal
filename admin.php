

<?php
session_start();
require_once "db_connection.php";

/**
 * Block access if admin is not logged in
 */
if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit;
}

/**
 * Fetch logged-in admin details
 */
$stmt = $conn->prepare("
    SELECT id, full_name, email, role
    FROM admins
    WHERE id = ?
    LIMIT 1
");
$stmt->bind_param("i", $_SESSION["admin_id"]);
$stmt->execute();
$admin = $stmt->get_result()->fetch_assoc();

if (!$admin) {
    // Safety fallback
    session_destroy();
    header("Location: admin_login.php");
    exit;
}
// === DASHBOARD OVERVIEW STATS ======
/* TOTAL EMPLOYEES */
$totalEmployees = 0;
$result = $conn->query("SELECT COUNT(*) as total FROM employees");
if ($result) {
    $totalEmployees = $result->fetch_assoc()["total"];
}

/* TOTAL ADMINS */
$totalAdmins = 0;
$result = $conn->query("SELECT COUNT(*) as total FROM admins");
if ($result) {
    $totalAdmins = $result->fetch_assoc()["total"];
}

/* NEW EMPLOYEE SIGNUPS (LAST 24 HOURS) */
$newSignups = 0;
$result = $conn->query("
    SELECT COUNT(*) as total
    FROM employees
    WHERE created_at >= NOW() - INTERVAL 1 DAY
");
if ($result) {
    $newSignups = $result->fetch_assoc()["total"];
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UL-HR Management Admin-Panel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<style>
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

/* ===== EDIT MODAL ===== */

.edit-modal-overlay{
position:fixed;
top:0;left:0;right:0;bottom:0;
background:rgba(0,0,0,0.5);
display:none;
align-items:center;
justify-content:center;
z-index:9999;
}

.edit-modal{
background:#fff;
padding:20px;
border-radius:10px;
width:95%;
max-width:420px;
box-shadow:0 10px 30px rgba(0,0,0,0.2);
border-top:5px solid #002868; /* Liberian blue */
}

.edit-modal h3{
color:#002868;
margin-bottom:15px;
}

.edit-modal input,
.edit-modal select{
width:100%;
padding:8px;
margin-bottom:10px;
border-radius:6px;
border:1px solid #ddd;
}

.image-preview{
text-align:center;
margin-bottom:10px;
}

.image-preview img{
width:80px;
height:80px;
border-radius:50%;
object-fit:cover;
border:3px solid #BF0A30; /* Liberian red */
margin-bottom:5px;
}

/* buttons */

.edit-modal-actions{
display:flex;
gap:8px;
}

.save-btn{
flex:1;
background:#002868;
color:white;
border:none;
padding:8px;
border-radius:6px;
cursor:pointer;
}

.save-btn:hover{
background:#001f50;
}

.delete-btn{
flex:1;
background:#BF0A30;
color:white;
border:none;
padding:8px;
border-radius:6px;
cursor:pointer;
}

.cancel-btn{
flex:1;
background:#eee;
border:none;
padding:8px;
border-radius:6px;
}

/* mobile */
@media(max-width:500px){
.edit-modal{
padding:15px;
}
}

</style>
<body>

<div class="admin-panel">

    <aside class="admin-sidebar">
        <div class="sidebar-header">
            <a href="index.html" class="logo">
                 <img src="images/ULIMAGE.jpeg" alt="Logo" style="height: 35px; margin-right: 8px;"> Admin
            </a>
        </div>
        <nav class="sidebar-nav">
            <ul>
                <li><a href="#dashboard-content" class="nav-link active"><i class="fas fa-tachometer-alt fa-fw"></i> Dashboard</a></li>
                <li><a href="#users-content" class="nav-link"><i class="fas fa-users fa-fw"></i> User Management</a></li>
                <li><a href="#verifications-content" class="nav-link"><i class="fas fa-user-check fa-fw"></i> Verifications</a></li>
                <li><a href="#users-content" class="nav-link"><i class="fas fa-flag fa-fw"></i> Reported Profiles</a></li>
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
            <h2>Admin Dashboard</h2>
            <div class="admin-user-info">
    <span>Welcome, <?= htmlspecialchars($admin["full_name"]) ?></span>
    <i class="fas fa-user-circle fa-lg" style="color: red;"></i>
</div>

        </header>

        <main class="admin-content-area">

            <section class="admin-content active" id="dashboard-content">
                <h3>Overview</h3>
                <div class="stats-grid">
                    <div class="stat-card">
                        <i class="fas fa-users fa-3x text-blue"></i>
                        <div class="stat-info">
                            <h4>Total Users</h4>
                           <p><?= number_format($totalEmployees) ?></p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <i class="fas fa-user-clock fa-3x text-orange"></i>
                        <div class="stat-info">
                            <h4>Total Admin User</h4>
                           <p><?= number_format($totalAdmins) ?></p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <i class="fas fa-user-plus fa-3x text-green"></i>
                        <div class="stat-info">
                            <h4>New Signups (24h)</h4>
                           <p><?= number_format($newSignups) ?></p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <i class="fas fa-exclamation-triangle fa-3x text-red"></i>
                        <div class="stat-info">
                            <h4>Reported Profiles</h4>
                            <p>0!</p>
                        </div>
                    </div>
                </div>
                <h4>Recent Activity</h4>
                 <ul class="activity-list">
                    <li><i class="fas fa-user-plus text-green"></i> New user registered: Rohan K.</li>
                    <li><i class="fas fa-user-check text-blue"></i> Profile verified: Priya S.</li>
                    <li><i class="fas fa-flag text-red"></i> Profile reported: [User ID 123]</li>
                     <li><i class="fas fa-user-plus text-green"></i> New user registered: Ahmed P.</li>
                 </ul>
            <thead>
                </section>

            <section class="admin-content" id="users-content">
                <h3>User Management</h3>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                 <th>Employee ID</th>
                                <th>Name</th>
                                <th>Email</th> 
                                <th>Gender</th> 
                                <th>Department</th>  
                                <th>Position</th>  
                                <th>Status</th>
                                <th>Joined Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                       <tbody>

<?php
require_once "db_connection.php";

$query = "SELECT id, employee_id, full_name, email, gender, department, position, status, created_at 
          FROM employees 
          ORDER BY id DESC";

$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) > 0){

    while($row = mysqli_fetch_assoc($result)){
?>

<tr>
<td><?php echo htmlspecialchars($row['employee_id']); ?></td>

<td><?php echo htmlspecialchars($row['full_name']); ?></td>

<td><?php echo htmlspecialchars($row['email']); ?></td>

<td><?php echo ucfirst($row['gender']); ?></td>

<td><?php echo htmlspecialchars($row['department']); ?></td>

<td><?php echo htmlspecialchars($row['position']); ?></td>

<td>
<?php
if($row['status'] == "Active"){
    echo '<span class="badge badge-success">Active</span>';
}elseif($row['status'] == "Pending"){
    echo '<span class="badge badge-warning">Pending</span>';
}else{
    echo '<span class="badge badge-danger">Suspended</span>';
}
?>
</td>

<td><?php echo date("Y-m-d", strtotime($row['created_at'])); ?></td>

<td>
<button class="btn btn-sm btn-info viewEmployeeBtn" data-id="<?php echo $row['id']; ?>">
<i class="fas fa-eye"></i></button>

<button class="btn btn-sm btn-warning editEmployeeBtn" 
        data-id="<?php echo htmlspecialchars($row['id']); ?>">
    <i class="fas fa-edit"></i>
</button>


<button class="btn btn-sm btn-danger deleteEmployeeBtn" data-id="<?php echo $row['id']; ?>">
<i class="fas fa-user-slash"></i></button>


</td>

</tr>

<?php
    }

}else{
    echo "<tr><td colspan='10'>No employees found</td></tr>";
}
?>

</tbody> 

                    </table>
                </div>
                 <div class="pagination" style="justify-content: flex-end;">
                     <a href="#" class="page-link disabled">&laquo; Prev</a>
                     <a href="#" class="page-link active">1</a>
                     <a href="#" class="page-link">2</a>
                     <a href="#" class="page-link">Next &raquo;</a>
                 </div>
            </section>

            <section class="admin-content" id="verifications-content">
                 <h3>Pending Verifications</h3>
                 <div class="table-responsive">
                    <table class="data-table">
                         <thead>
                            <tr>
                                <th>User Name</th>
                                <th>Document Type</th>
                                <th>Submitted Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                         <tbody>
                             <tr>
                                 <td>Priya Singh</td>
                                 <td>ID Proof (Aadhaar)</td>
                                 <td>2025-04-20</td>
                                  <td>
                                     <button class="btn btn-sm btn-success"><i class="fas fa-check"></i> Approve</button>
                                     <button class="btn btn-sm btn-danger"><i class="fas fa-times"></i> Reject</button>
                                 </td>
                             </tr>
                              <tr>
                                 <td>Ramesh Kumar</td>
                                 <td>Address Proof</td>
                                 <td>2025-04-21</td>
                                 <td>
                                     <button class="btn btn-sm btn-success"><i class="fas fa-check"></i> Approve</button>
                                     <button class="btn btn-sm btn-danger"><i class="fas fa-times"></i> Reject</button>
                                 </td>
                             </tr>
                             </tbody>
                    </table>
                </div>
            </section>

            <section class="admin-content" id="reports-content">
                 <h3>Reported Profiles</h3>
                  <div class="table-responsive">
                    <table class="data-table">
                         <thead>
                            <tr>
                                <th>Reported User</th>
                                <th>Reported By</th>
                                <th>Reason</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>User ID: 123</td>
                                <td>User ID: 456</td>
                                <td>Fake Profile</td>
                                <td>2025-04-19</td>
                                <td>
                                    <button class="btn btn-sm btn-info"><i class="fas fa-eye"></i> Review</button>
                                    <button class="btn btn-sm btn-warning"><i class="fas fa-gavel"></i> Suspend User</button>
                                    <button class="btn btn-sm btn-secondary"><i class="fas fa-times-circle"></i> Dismiss</button>
                                </td>
                            </tr>
                             <tr>
                                <td>User ID: 789</td>
                                <td>User ID: 101</td>
                                <td>Inappropriate Behavior</td>
                                <td>2025-04-21</td>
                                 <td>
                                    <button class="btn btn-sm btn-info"><i class="fas fa-eye"></i> Review</button>
                                    <button class="btn btn-sm btn-warning"><i class="fas fa-gavel"></i> Suspend User</button>
                                    <button class="btn btn-sm btn-secondary"><i class="fas fa-times-circle"></i> Dismiss</button>
                                </td>
                            </tr>
                             </tbody>
                    </table>
                </div>
            </section>

             <section class="admin-content" id="settings-content">
                 <h3>Settings</h3>
                 <p>Site configuration options and administrative settings will appear here.</p>
                 {}
                 <div class="settings-mock">
                    <div class="form-group">
                        <label for="site-name">Site Name</label>
                        <input type="text" id="site-name" value="SoulMate Connect" disabled>
                    </div>
                     <div class="form-group">
                         <label for="admin-email">Admin Email</label>
                         <input type="email" id="admin-email" value="admin@soulmateconnect.com" disabled>
                     </div>
                     <button class="btn btn-primary" disabled>Save Settings</button>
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


<!-- EDIT EMPLOYEE MODAL -->
<div id="editEmployeeModal" class="edit-modal-overlay">

<div class="edit-modal">

<h3>Edit Employee</h3>

<form id="editEmployeeForm" enctype="multipart/form-data">

<input type="hidden" id="edit-id" name="id">

<!-- Profile Image -->
<div class="image-preview">
<img id="edit-preview-img" src="" alt="Profile">
<input type="file" name="profile_image">
</div>

<input type="text" id="edit-name" name="full_name" placeholder="Full Name" required>
<input type="email" id="edit-email" name="email" required>
<input type="text" id="edit-employee-id" name="employee_id" required>

<select id="edit-gender" name="gender" required>
<option value="male">Male</option>
<option value="female">Female</option>
<option value="other">Other</option>
</select>

<input type="text" id="edit-department" name="department" required>
<input type="text" id="edit-position" name="position" required>

<select id="edit-status" name="status">
<option value="Active">Active</option>
<option value="Pending">Pending</option>
<option value="Suspended">Suspended</option>
</select>

<div class="edit-modal-actions">

<button type="submit" class="save-btn">Save</button>

<button type="button" id="openDeleteModal" class="delete-btn">
Delete
</button>

<button type="button" id="edit-cancel-btn" class="cancel-btn">
Cancel
</button>

</div>

</form>
</div>
</div>

<!-- VIEW EMPLOYEE MODAL -->
<div id="viewEmployeeModal" class="edit-modal-overlay">

    <div class="edit-modal">

        <h3>View Employee</h3>

        <div class="image-preview">
            <img id="view-preview-img" src="" alt="Profile">
        </div>

        <div class="view-details">
            <p><strong>Full Name:</strong> <span id="view-name"></span></p>
            <p><strong>Email:</strong> <span id="view-email"></span></p>
            <p><strong>Employee ID:</strong> <span id="view-employee-id"></span></p>
            <p><strong>Gender:</strong> <span id="view-gender"></span></p>
            <p><strong>Department:</strong> <span id="view-department"></span></p>
            <p><strong>Position:</strong> <span id="view-position"></span></p>
            <p><strong>Status:</strong> <span id="view-status"></span></p>
            <p><strong>Joined:</strong> <span id="view-created-at"></span></p>
        </div>

        <div class="edit-modal-actions">
            <button type="button" id="view-edit-btn" class="save-btn">
                <i class="fas fa-edit"></i> Edit
            </button>

            <button type="button" id="view-cancel-btn" class="cancel-btn">
                Close
            </button>
        </div>

    </div>
</div>

<!-- DELETE CONFIRMATION MODAL (reuse logout modal) -->
<div id="confirmModal" class="modal-overlay">
  <div class="modal-content">
    <h3 id="confirmModalTitle">Confirm Action</h3>
    <p id="confirmModalMessage">Are you sure you want to proceed?</p>
    <div class="modal-actions">
      <button id="cancelConfirm" class="btn btn-secondary">Cancel</button>
      <button id="confirmActionBtn" class="btn btn-primary">
        <span id="confirmActionText">Confirm</span>
      </button>
    </div>
  </div>
</div>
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
                    window.location.href = "admin_login.php?msg=success&text=" + encodeURIComponent(data.message);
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


// ==========================
// OPEN EDIT MODAL + FETCH EMPLOYEE
// ==========================
document.addEventListener("click", async function(e) {

    const btn = e.target.closest(".editEmployeeBtn");
    if (!btn) return;

    let id = btn.dataset.id;

    try {
        const res = await fetch("fetch_employee.php?id=" + id);
        if (!res.ok) throw new Error("Server returned " + res.status);

        const data = await res.json();

        if (!data || data.error) {
            showNotification("error", data?.error || "Employee not found");
            return;
        }

        // open modal
        const modal = document.getElementById("editEmployeeModal");
        modal.style.display = "flex";

        // fill form fields
        document.getElementById("edit-id").value = data.id;
        document.getElementById("edit-name").value = data.full_name;
        document.getElementById("edit-email").value = data.email;
        document.getElementById("edit-employee-id").value = data.employee_id;
        document.getElementById("edit-gender").value = data.gender;
        document.getElementById("edit-department").value = data.department;
        document.getElementById("edit-position").value = data.position;
        document.getElementById("edit-status").value = data.status || "Active";

        // image preview
        const img = data.profile_image ? data.profile_image : "assets/default-user.png";
        document.getElementById("edit-preview-img").src = img;

    } catch (err) {
        console.error("Fetch error:", err);
        showNotification("error", "Unable to load employee data. Check server connection");
    }

});

// CLOSE MODAL FUNCTIONALITY
const cancelBtn = document.getElementById("edit-cancel-btn");
if(cancelBtn){
    cancelBtn.addEventListener("click", () => {
        document.getElementById("editEmployeeModal").style.display = "none";
    });
}

// Close modal when clicking outside content
window.addEventListener("click", e => {
    const modal = document.getElementById("editEmployeeModal");
    if (e.target === modal) modal.style.display = "none";
});


// ==========================
// UPDATE EMPLOYEE FORM SUBMISSION
// ==========================
const editForm = document.getElementById("editEmployeeForm");
if (editForm) {
    editForm.addEventListener("submit", async function(e) {
        e.preventDefault();

        const submitBtn = editForm.querySelector("button[type='submit']");
        const originalText = submitBtn.innerHTML;

        // Spinner
        submitBtn.disabled = true;
        submitBtn.innerHTML = `<span class="spinner" style="
            display:inline-block;
            width:16px;
            height:16px;
            border:2px solid rgba(255,255,255,0.4);
            border-top-color:#fff;
            border-radius:50%;
            animation:spin 0.8s linear infinite;
            margin-right:8px;
            vertical-align:middle;
        "></span> Updating...`;

        const formData = new FormData(editForm);

        try {
            const res = await fetch("update_employee.php", {
                method: "POST",
                body: formData
            });

            const data = await res.json();

            if (data.status === "error") {
                showNotification("error", data.message);
            } else if (data.status === "success") {
                showNotification("success", data.message);
                // optionally refresh table or update row
                setTimeout(() => {
                    location.reload(); // simple refresh after update
                }, 1200);
            }

        } catch (err) {
            console.error(err);
            showNotification("error", "Server or network error.");
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    });
}

// ==========================
// Spinner animation
// ==========================
const style = document.createElement("style");
style.innerHTML = `
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}`;
document.head.appendChild(style);



// VIEW EMPLOYEE MODAL
document.addEventListener("click", async function(e){

    const btn = e.target.closest(".viewEmployeeBtn");
    if(!btn) return;

    let id = btn.dataset.id;

    try{
        const res = await fetch("fetch_employee.php?id=" + id);
        if(!res.ok) throw new Error("Server returned " + res.status);

        const data = await res.json();

        if(data.error){
            showNotification("error", data.error);
            return;
        }

        // Open View Modal
        const viewModal = document.getElementById("viewEmployeeModal");
        viewModal.style.display = "flex";

        // Fill details
        document.getElementById("view-name").textContent = data.full_name;
        document.getElementById("view-email").textContent = data.email;
        document.getElementById("view-employee-id").textContent = data.employee_id;
        document.getElementById("view-gender").textContent = data.gender;
        document.getElementById("view-department").textContent = data.department;
        document.getElementById("view-position").textContent = data.position;
        document.getElementById("view-status").textContent = data.status;
        document.getElementById("view-created-at").textContent = data.created_at;

        // Profile image
        let img = data.profile_image ? data.profile_image : "assets/default-user.png";
        document.getElementById("view-preview-img").src = img;

        // Edit button inside view modal opens the edit modal
        const editBtn = document.getElementById("view-edit-btn");
        editBtn.onclick = () => {
            // Close view modal
            viewModal.style.display = "none";
            // Trigger the edit modal
            const editBtnTrigger = document.querySelector(`.editEmployeeBtn[data-id='${id}']`);
            if(editBtnTrigger) editBtnTrigger.click();
        }

    }catch(err){
        console.error(err);
        showNotification("error","Unable to load employee data. Check server connection");
    }

});

// Close button
const viewCancelBtn = document.getElementById("view-cancel-btn");
if(viewCancelBtn){
    viewCancelBtn.addEventListener("click", () => {
        document.getElementById("viewEmployeeModal").style.display = "none";
    });
}

// Close modal when clicking outside content
window.addEventListener("click", e => {
    const modal = document.getElementById("viewEmployeeModal");
    if(e.target === modal) modal.style.display = "none";
});

///== DELETE MODEL CONFRIMATION===
let deleteEmployeeId = null; // will hold the ID of the employee to delete

// Open delete confirmation modal
document.addEventListener("click", function(e){
    const btn = e.target.closest(".deleteEmployeeBtn");
    if(!btn) return;

    deleteEmployeeId = btn.dataset.id;

    // Set modal content
    document.getElementById("confirmModalTitle").textContent = "Confirm Delete";
    document.getElementById("confirmModalMessage").textContent = "Are you sure you want to delete this employee?";
    document.getElementById("confirmActionText").textContent = "Delete";

    // Show modal
    document.getElementById("confirmModal").style.display = "flex";
});

// Cancel button closes modal
document.getElementById("cancelConfirm").addEventListener("click", function(){
    deleteEmployeeId = null;
    document.getElementById("confirmModal").style.display = "none";
});

// Close modal when clicking outside content
window.addEventListener("click", function(e){
    const modal = document.getElementById("confirmModal");
    if(e.target === modal){
        deleteEmployeeId = null;
        modal.style.display = "none";
    }
});

// Confirm action (delete employee)
document.getElementById("confirmActionBtn").addEventListener("click", async function(){

    if(!deleteEmployeeId) return;

    const btn = this;
    btn.disabled = true;
    btn.innerHTML = `<span class="spinner" style="
        display:inline-block;
        width:16px;
        height:16px;
        border:2px solid rgba(255,255,255,0.4);
        border-top-color:#fff;
        border-radius:50%;
        animation:spin 0.8s linear infinite;
        margin-right:8px;
        vertical-align:middle;
    "></span> Deleting...`;

    try{
        const formData = new FormData();
        formData.append("id", deleteEmployeeId);

        const res = await fetch("delete_employee.php", {
            method: "POST",
            body: formData
        });

        const data = await res.json();

        if(data.status === "success"){
            showNotification("success", data.message);

            // remove employee row from table
            const row = document.querySelector(`.deleteEmployeeBtn[data-id='${deleteEmployeeId}']`).closest("tr");
            if(row) row.remove();

        }else{
            showNotification("error", data.message || "Delete failed");
        }

    }catch(err){
        console.error(err);
        showNotification("error","Server or network error.");
    }finally{
        btn.disabled = false;
        btn.innerHTML = "Delete";
        deleteEmployeeId = null;
        document.getElementById("confirmModal").style.display = "none";
    }
});


    </script>
<script src="js/script.js"></script>
</body>
</html>