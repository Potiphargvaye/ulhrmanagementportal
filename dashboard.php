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
                <li><a href="index.html" >Home</a></li> <li><a href="search.html">Search</a></li>
                <li><a href="dashboard.html" class="active">Dashboard</a></li>
                <li><a href="admin.html">Admin</a></li>      <li><a href="signup.html">Sign Up</a></li>
                <li><a href="login.html">Login</a></li>
                <li><a href="index.html#about">About</a></li>
                <li><a href="signup.html" class="btn btn-primary btn-cta">Join Now</a></li>
            </ul>
        </div>
    </nav>

<main class="dashboard-page">
    <div class="container">
        <header class="dashboard-header">
             <h1>Welcome, [User Name]!</h1>
             <a href="#" class="btn btn-secondary">Edit Profile</a>
        </header>

        <div class="dashboard-tabs">
            <button class="tab-button active" data-tab="matches">Recent Matches</button>
            <button class="tab-button" data-tab="messages">Messages <span class="badge">3</span></button>
            <button class="tab-button" data-tab="notifications">Notifications <span class="badge">5</span></button>
             <button class="tab-button" data-tab="viewed">Who Viewed My Profile</button>
        </div>

        <div class="dashboard-content">
            <div id="matches-content" class="tab-content active" style="display: block;">
                <h2>Recently Matched Profiles</h2>
                <div class="profile-grid">
                    <div class="profile-card mini">
                        <img src="images/profile-1.jpg" alt="Profile Photo">
                        <h4>Anita Sharma</h4>
                        <p>28, Software Engineer</p>
                        <a href="profile.html" class="btn btn-primary btn-sm">View</a>
                    </div>
                    <div class="profile-card mini">
                        <img src="images/profile-2.jpg" alt="Profile Photo">
                        <h4>Rahul Verma</h4>
                        <p>30, Doctor</p>
                         <a href="profile.html" class="btn btn-primary btn-sm">View</a>
                    </div>
                    <div class="profile-card mini">
                        <img src="images/profile-3.jpg" alt="Profile Photo">
                        <h4>Priya Singh</h4>
                        <p>26, Teacher</p>
                         <a href="profile.html" class="btn btn-primary btn-sm">View</a>
                    </div>
                     <div class="profile-card mini">
                        <img src="images/profile-4.jpg" alt="Profile Photo"> <h4>Sameer Khan</h4>
                        <p>31, Businessman</p>
                         <a href="profile.html" class="btn btn-primary btn-sm">View</a>
                    </div>
                    </div>
            </div>

             <div id="messages-content" class="tab-content" style="display: none;">
                 <h2>Messages <span class="badge">3</span></h2>
                 <ul class="message-list">
                     <li class="message-item unread">
                         <img src="images/profile-2.jpg" alt="Sender Photo">
                         <div class="message-details">
                             <span class="sender-name">Rahul Verma</span>
                             <p class="message-snippet">Hey! Thanks for accepting the request. How are you doing?</p>
                         </div>
                         <span class="message-time">1h ago</span>
                     </li>
                     <li class="message-item unread">
                         <img src="images/profile-1.jpg" alt="Sender Photo">
                         <div class="message-details">
                             <span class="sender-name">Anita Sharma</span>
                             <p class="message-snippet">Just wanted to follow up on my interest request...</p>
                         </div>
                         <span class="message-time">3h ago</span>
                     </li>
                     <li class="message-item">
                         <img src="images/profile-3.jpg" alt="Sender Photo">
                         <div class="message-details">
                             <span class="sender-name">Priya Singh</span>
                             <p class="message-snippet">Okay, sounds good. Talk later!</p>
                         </div>
                         <span class="message-time">Yesterday</span>
                     </li>
                      <li class="message-item unread">
                         <img src="images/profile-2.jpg" alt="Sender Photo"> <div class="message-details">
                             <span class="sender-name">Admin Support</span>
                             <p class="message-snippet">Welcome to Premium! Your benefits are now active.</p>
                         </div>
                         <span class="message-time">2 days ago</span>
                     </li>
                     </ul>
                 <button class="btn btn-secondary btn-sm" style="margin-top: 15px;">View All Messages</button>
             </div>

             <div id="notifications-content" class="tab-content" style="display: none;">
                 <h2>Notifications <span class="badge">5</span></h2>
                  <ul class="notification-list">
                     <li class="notification-item unread">
                         <i class="fas fa-heart fa-lg text-primary"></i>
                         <p><strong>Rahul Verma</strong> sent you an interest.</p>
                         <span class="notification-time">1 day ago</span>
                     </li>
                     <li class="notification-item unread">
                         <i class="fas fa-star fa-lg text-accent"></i>
                         <p><strong>Anita Sharma</strong> shortlisted your profile.</p>
                         <span class="notification-time">2 days ago</span>
                     </li>
                     <li class="notification-item">
                         <i class="fas fa-check-circle fa-lg text-success"></i>
                         <p>Your profile verification is complete.</p>
                         <span class="notification-time">3 days ago</span>
                     </li>
                     <li class="notification-item unread">
                          <i class="fas fa-envelope fa-lg text-secondary"></i>
                         <p>You have a new message from <strong>Priya Singh</strong>.</p>
                          <span class="notification-time">4 days ago</span>
                     </li>
                     <li class="notification-item unread">
                         <i class="fas fa-camera fa-lg text-info"></i>
                         <p><strong>Sameer Khan</strong> viewed your photos.</p>
                         <span class="notification-time">5 days ago</span>
                     </li>
                      <li class="notification-item unread">
                         <i class="fas fa-heart fa-lg text-primary"></i>
                         <p><strong>User 12345</strong> sent you an interest.</p>
                         <span class="notification-time">5 days ago</span>
                     </li>
                     </ul>
                 <button class="btn btn-secondary btn-sm" style="margin-top: 15px;">Mark All as Read</button>
             </div>

              <div id="viewed-content" class="tab-content" style="display: none;">
                 <h2>Who Viewed My Profile</h2>
                  <div class="profile-grid">
                    <div class="profile-card mini viewer-card">
                        <img src="images/profile-3.jpg" alt="Profile Photo">
                        <h4>Priya Singh</h4>
                        <p>26, Teacher</p>
                        <span class="view-time">Viewed 2h ago</span>
                        <a href="profile.html" class="btn btn-primary btn-sm">View Profile</a>
                    </div>
                    <div class="profile-card mini viewer-card">
                        <img src="images/profile-1.jpg" alt="Profile Photo">
                        <h4>Anita Sharma</h4>
                        <p>28, Software Engineer</p>
                        <span class="view-time">Viewed 5h ago</span>
                        <a href="profile.html" class="btn btn-primary btn-sm">View Profile</a>
                    </div>
                    <div class="profile-card mini viewer-card">
                        <img src="images/profile-2.jpg" alt="Profile Photo">
                        <h4>Rahul Verma</h4>
                        <p>30, Doctor</p>
                        <span class="view-time">Viewed Yesterday</span>
                         <a href="profile.html" class="btn btn-primary btn-sm">View Profile</a>
                    </div>
                     <div class="profile-card mini viewer-card">
                        <img src="images/profile-1.jpg" alt="Profile Photo"> <h4>Sameer Khan</h4>
                        <p>31, Businessman</p>
                        <span class="view-time">Viewed 2 days ago</span>
                         <a href="profile.html" class="btn btn-primary btn-sm">View Profile</a>
                    </div>
                     </div>
             </div>
        </div>

         <section class="membership-plans">
             <h2>Upgrade Your Membership</h2>
              <div class="plans-grid">
                  <div class="plan-card">
                      <h3>Silver</h3>
                      <p class="price">$19 / month</p>
                      <ul>
                          <li>View 50 Profiles</li>
                          <li>Send 10 Interests</li>
                          <li>Basic Filters</li>
                      </ul>
                      <button class="btn btn-secondary">Choose Plan</button>
                  </div>
                   <div class="plan-card popular">
                       <h3>Gold</h3>
                       <p class="price">$29 / month</p>
                       <ul>
                          <li>View Unlimited Profiles</li>
                          <li>Send Unlimited Interests</li>
                          <li>Advanced Filters</li>
                          <li>View Contact Info</li>
                      </ul>
                      <button class="btn btn-primary">Choose Plan</button>
                   </div>
                   <div class="plan-card">
                      <h3>Platinum</h3>
                      <p class="price">$49 / month</p>
                      <ul>
                          <li>All Gold Features</li>
                          <li>Profile Highlight</li>
                          <li>Dedicated Support</li>
                      </ul>
                      <button class="btn btn-secondary">Choose Plan</button>
                  </div>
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

<script src="/js/script.js"></script>
</body>
</html>