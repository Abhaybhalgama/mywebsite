<?php
// ❌ REMOVE these 3 lines - already included by dd.php/other pages
// ob_start();
// include 'config.php';
// include 'config_input.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SevaSetu - Donor</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
        }
        .nav-link {
            color: #e8ebe9 !important;
            text-decoration: none;
            transition: 0.3s;
            border-radius: 8px;
        }
        .nav-link:hover {
            background: #22c55e !important;
            color: white;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: #5ea256;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            margin-top: 15px;
            transition: 0.3s;
            border: none;
            cursor: pointer;
            font-size: 1em;
        }
        .btn:hover { background: #22c55e; }
        .profile-btn {
            background: white;
            color: #5ea256;
            padding: 4px 10px;
            border-radius: 35px;
            border: none;
            cursor: pointer;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s;
        }
        .profile-btn:hover { background: #22c55e; color: white; }
        .avatar-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #5ea256, #22c55e);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            font-weight: 700;
            color: white;
            flex-shrink: 0;
            overflow: hidden;
        }
        .avatar-circle img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        footer {
            background: #25755e;
            padding: 60px;
            color: #ccc;
        }
        .footer-container {
            display: flex;
            justify-content: space-between;
        }
        .footer-section h4 { margin-bottom: 15px; color: #22c55e; }
        .footer-section a {
            display: block;
            color: #ccc;
            text-decoration: none;
            margin-bottom: 8px;
            font-size: 14px;
        }
        .footer-section a:hover { color: #22c55e; }
        .footer-bottom {
            text-align: center;
            margin-top: 25px;
            font-size: 14px;
            opacity: 0.7;
        }
  </style>
</head>

<body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="validation.js"></script>

<nav class="navbar navbar-expand-lg" style="background:#5ea256; padding: 18px 60px; position: sticky; top:0; z-index:1000;">

    <a href="../index.php" class="navbar-brand">
        <img src="logo.png" alt="logo" width="90" height="50">
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navBar">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navBar">
        <div class="navbar-nav me-auto" style="margin-left: 400px;">
            <a href="dd.php" class="nav-link">Dashboard</a>
            <a href="donation_form.php" class="nav-link">Donate</a>
            <a href="history.php" class="nav-link">History</a>
            <a href="help.php" class="nav-link">Help</a>
        </div>

        <div class="dropdown">
            <button class="profile-btn dropdown-toggle" data-bs-toggle="dropdown">
                <div class="avatar-circle">
                    <?php if (!empty($donor['avatar'])): ?>
                        <img src="<?= htmlspecialchars($donor['avatar']) ?>" alt="Profile Photo">
                    <?php else: ?>
                        <?= strtoupper(substr($donor['first_name'], 0, 1)) ?>  <!-- ✅ fallback initial -->
                    <?php endif; ?>
                </div>
                <span><?= htmlspecialchars($donor['first_name'] . ' ' . $donor['last_name']) ?></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="profile.php">View Profile</a></li>
                <li><a class="dropdown-item" href="edit.php">Edit Profile</a></li>
                <li><a class="dropdown-item" href="cpassword.php">Change Password</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="../logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <?php echo $content; ?>
</div>

<footer>
    <div class="footer-container">
        <div class="footer-logo">
            <img src="logo.png" alt="logo" width="120" height="60">
            <p>Making a difference in our community through dedicated service and compassion.</p>
            <p>Join us in our mission to create positive change.</p>
        </div>
        <div class="footer-section">
            <h4>Information</h4>
            <a href="privacy.php">Privacy Policy</a>
            <a href="terms.php">Terms & Conditions</a>
            <a href="faqs.php">FAQs</a>
        </div>
        <div class="footer-section">
            <h4>Support</h4>
            <a href="contact.php">Contact Us</a>
            <a href="about.php">About Us</a>
            <a href="feedback.php">Feedback</a>
        </div>
    </div>
    <div class="footer-bottom">
        © 2026 SevaSetu | A Social Welfare Platform
    </div>
</footer>

</body>
</html>