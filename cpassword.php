<?php
session_start();          // ✅ ADD
ob_start();
include 'config.php';
include 'config_input.php';   // ✅ ADD - provides $id1, $donor via session
?>

<br><br>
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    min-height: 100vh;
  }

  .page-wrapper { max-width: 500px; margin: 0 auto; }

  .form-card {
    background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
    border-radius: 16px;
    box-shadow: 0 6px 24px rgba(0,0,0,0.09);
    overflow: hidden;
    color: black;
  }

  .form-card-header {
    background: linear-gradient(90deg, #5ea256, #22c55e);
    padding: 18px 28px;
    color: white;
    font-weight: 700;
    font-size: 1rem;
  }

  .form-card-body {
    padding: 30px 28px;
  }

  .alert {
    padding: 12px 16px;
    border-radius: 9px;
    font-size: 0.88rem;
    font-weight: 600;
    margin-bottom: 20px;
  }

  .alert-success { background: #e8f5e9; color: #2e7d32; border: 1.5px solid #a5d6a7; }
  .alert-error   { background: #fdecea; color: #c62828; border: 1.5px solid #ef9a9a; }

  .form-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
    margin-bottom: 18px;
  }

  label {
    font-size: 0.81rem;
    font-weight: 600;
    color: #0f100f;
    text-transform: uppercase;
    letter-spacing: 0.4px;
  }

  input[type="password"] {
    width: 100%;
    padding: 11px 14px;
    border: 1.8px solid #fff;
    border-radius: 9px;
    font-size: 0.92rem;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
  }

  input[type="password"]:focus { background: white; }

  .form-actions {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
    margin-top: 26px;
    padding-top: 22px;
    border-top: 2px solid #f0f7f0;
  }

  .btn-save {
    padding: 11px 32px;
    background: #5ea256;
    color: white;
    border: none;
    border-radius: 9px;
    font-size: 0.93rem;
    font-weight: 700;
    cursor: pointer;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    transition: 0.2s;
  }

  .btn-save:hover { background: #22c55e; }

  .btn-cancel {
    padding: 11px 26px;
    background: transparent;
    color: #5ea256;
    border: 2px solid #5ea256;
    border-radius: 9px;
    font-size: 0.93rem;
    font-weight: 600;
    cursor: pointer;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    transition: 0.2s;
    text-decoration: none;
  }

  .btn-cancel:hover { background: #5ea256; color: white; }

  .is-invalid { border-color: #e53935 !important; }
  .is-valid   { border-color: #5ea256 !important; }

  .small.text-danger {
    font-size: 0.78rem;
    font-weight: 600;
    color: #c62828;
    margin-top: 4px;
    display: block;
  }
</style>

<script src="validation.js"></script>

<?php
$user_email = $donor['email'];

if (isset($_POST['change'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Check if current password matches
    if ($current_password === $donor['password']) {
        // Check if new passwords match
        if ($new_password === $confirm_password) {
            // Update password in database
            $update_query = "UPDATE donors SET password='$new_password' WHERE email='$user_email'";
            if (mysqli_query($conn, $update_query)) {
                setcookie('success', "Password changed successfully", time() + 4);
            } else {
                setcookie('error', "Failed to change password. Please try again.", time() + 4);
            }
        } else {
            setcookie('error', "New password and confirm password do not match", time() + 4);
        }
    } else {
        setcookie('error', "Current password is incorrect", time() + 4);
    }
    
    // Redirect to same page
    header('Location: cpassword.php');
    exit();
}
?>
      <?php if (!empty($_COOKIE['success'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_COOKIE['success']) ?></div>
        <?php setcookie('success', '', time() - 1, '/'); ?>
      <?php elseif (!empty($_COOKIE['error'])): ?>
        <div class="alert alert-error"><?= htmlspecialchars($_COOKIE['error']) ?></div>
        <?php setcookie('error', '', time() - 1, '/'); ?>
      <?php endif; ?>


<div class="page-wrapper">

  <div class="form-card">

    <div class="form-card-header">&#128274; Change Password</div>

    <div class="form-card-body">

      <!-- ── Flash messages ── -->

      <!-- ── Form posts to itself, not dd.php ── -->
      <form action="cpassword.php" method="POST">

        <div class="form-group">
          <label for="current_password">Current Password</label>
          <input type="password" id="current_password" name="current_password"
                 placeholder="Enter current password" data-validation="required">
          <span id="current_password_error" class="small text-danger"></span>
        </div>

        <div class="form-group">
          <label for="new_password">New Password</label>
          <input type="password" id="new_password" name="new_password"
                 placeholder="Enter new password" data-validation="required min" data-min="8" >
          <span id="new_password_error" class="small text-danger"></span>
        </div>

        <div class="form-group">
          <label for="confirm_password">Confirm New Password</label>
          <input type="password" id="confirm_password" name="confirm_password"
                 placeholder="Re-enter new password" data-validation="required">
          <span id="confirm_password_error" class="small text-danger"></span>
        </div>

        <div class="form-actions">
          <a href="dd.php" class="btn-cancel">Cancel</a>
          <button type="submit" class="btn-save" name="change">Save Changes</button>
        </div>

      </form>
    </div>
  </div>
</div>
<br><br>

<?php
$content = ob_get_clean();
include 'layout.php';
?>