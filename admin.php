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
<body>

<div class="admin-panel">

    <aside class="admin-sidebar">
        <div class="sidebar-header">
            <a href="index.html" class="logo">
                 <img src="images/logo.png" alt="Logo" style="height: 35px; margin-right: 8px;"> Admin
            </a>
        </div>
        <nav class="sidebar-nav">
            <ul>
                <li><a href="#dashboard-content" class="nav-link active"><i class="fas fa-tachometer-alt fa-fw"></i> Dashboard</a></li>
                <li><a href="#users-content" class="nav-link"><i class="fas fa-users fa-fw"></i> User Management</a></li>
                <li><a href="#verifications-content" class="nav-link"><i class="fas fa-user-check fa-fw"></i> Verifications</a></li>
                <li><a href="#reports-content" class="nav-link"><i class="fas fa-flag fa-fw"></i> Reported Profiles</a></li>
                <li><a href="#settings-content" class="nav-link"><i class="fas fa-cog fa-fw"></i> Settings</a></li>
                <li><a href="index.html" class="nav-link logout-link"><i class="fas fa-sign-out-alt fa-fw"></i> Logout (to Home)</a></li>
            </ul>
        </nav>
    </aside>

    <div class="admin-main">
        <header class="admin-header">
            <button id="admin-menu-toggle" class="admin-menu-toggle"><i class="fas fa-bars"></i></button>
            <h2>Admin Dashboard</h2>
            <div class="admin-user-info">
                <span>Welcome, Admin!</span>
                <i class="fas fa-user-circle fa-lg"></i>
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
                            <p>1,234</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <i class="fas fa-user-clock fa-3x text-orange"></i>
                        <div class="stat-info">
                            <h4>Pending Verifications</h4>
                            <p>56</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <i class="fas fa-user-plus fa-3x text-green"></i>
                        <div class="stat-info">
                            <h4>New Signups (24h)</h4>
                            <p>15</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <i class="fas fa-exclamation-triangle fa-3x text-red"></i>
                        <div class="stat-info">
                            <h4>Reported Profiles</h4>
                            <p>8</p>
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

            </section>

            <section class="admin-content" id="users-content">
                <h3>User Management</h3>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Joined Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Anita Sharma</td>
                                <td>anita.s@email.com</td>
                                <td><span class="badge badge-success">Active</span></td>
                                <td>2025-04-15</td>
                                <td>
                                    <button class="btn btn-sm btn-info"><i class="fas fa-eye"></i></button>
                                    <button class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></button>
                                    <button class="btn btn-sm btn-danger"><i class="fas fa-user-slash"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td>Rahul Verma</td>
                                <td>rahul.v@email.com</td>
                                <td><span class="badge badge-success">Active</span></td>
                                <td>2025-04-10</td>
                                 <td>
                                    <button class="btn btn-sm btn-info"><i class="fas fa-eye"></i></button>
                                    <button class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></button>
                                    <button class="btn btn-sm btn-danger"><i class="fas fa-user-slash"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td>Priya Singh</td>
                                <td>priya.s@email.com</td>
                                <td><span class="badge badge-warning">Pending</span></td>
                                <td>2025-04-20</td>
                                <td>
                                    <button class="btn btn-sm btn-info"><i class="fas fa-eye"></i></button>
                                    <button class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></button>
                                    <button class="btn btn-sm btn-danger"><i class="fas fa-user-slash"></i></button>
                                </td>
                            </tr>
                             <tr>
                                <td>Sameer Khan</td>
                                <td>sam.k@email.com</td>
                                <td><span class="badge badge-danger">Suspended</span></td>
                                <td>2025-03-01</td>
                                 <td>
                                    <button class="btn btn-sm btn-info"><i class="fas fa-eye"></i></button>
                                    <button class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></button>
                                    <button class="btn btn-sm btn-success"><i class="fas fa-user-check"></i></button> </td>
                            </tr>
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

        </main>
    </div>

</div><script src="js/script.js"></script>
</body>
</html>