<?php
ob_start();
session_start(); 
include 'config.php';
include 'config_input.php';
include 'config_update.php';
?>
<br><br>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
      min-height: 100vh;
      max-width: 4400px;
    }
    .container{
      max-width: 2000px;
    }
    .page-wrapper {
      max-width: 780px;
      margin: 0 auto;
    }

    /* ── Card ── */
    .form-card {
      background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
      border-radius: 16px;
      box-shadow: 0 6px 24px rgba(0,0,0,0.09);
      overflow: hidden;
    }

    .form-card-header {
      background: linear-gradient(90deg, #5ea256, #22c55e);
      padding: 18px 28px;
      color: white;
      font-weight: 700;
      font-size: 1rem;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .form-card-body {
      padding: 30px 28px;
    }


    .upload-btn {
      display: inline-block;
      padding: 7px 18px;
      background: #e8f5e9;
      color: #3d7a35;
      border: 1.8px solid #a7d7a0;
      border-radius: 8px;
      font-size: 0.83rem;
      font-weight: 600;
      cursor: pointer;
      transition: 0.2s;
    }

    .upload-btn:hover {
      background: #5ea256;
      color: white;
      border-color: #5ea256;
    }

    /* ── Grid ── */
    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 18px;
    }

    .form-group {
      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    .form-group.full {
      grid-column: 1 / -1;
    }

    /* ── Labels ── */
    label {
      font-size: 0.81rem;
      font-weight: 600;
      color: #181818;
      text-transform: uppercase;
      letter-spacing: 0.4px;
    }

    /* ── Inputs ── */
    input[type="text"],
    input[type="email"],
    input[type="tel"],
    input[type="date"],
    input[type="url"],
    select,
    textarea {
      width: 100%;
      padding: 11px 14px;
      border: 1.8px solid #d4e8d4;
      border-radius: 9px;
      font-size: 0.92rem;
      color: #1a3320;
      background:white;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
      outline: none;
    }

    input:focus,
    select:focus,
    textarea:focus {
      border-color: #5ea256;
      background: white;
      box-shadow: 0 0 0 3px rgba(94,162,86,0.15);
    }

    textarea {
      resize: vertical;
      min-height: 88px;
    }

    select {
      cursor: pointer;
      appearance: none;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%235ea256' stroke-width='2.5'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 14px center;
      padding-right: 38px;
    }

    /* ── Divider label ── */
    .section-divider {
      grid-column: 1 / -1;
      font-size: 0.78rem;
      font-weight: 700;
      color: #5ea256;
      text-transform: uppercase;
      letter-spacing: 0.8px;
      padding: 6px 0 2px;
      border-bottom: 1.5px solid #e0f0e0;
    }

    /* ── Buttons ── */
    .form-actions {
      display: flex;
      gap: 450px;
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
      transition: 0.2s;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin-left: 4px;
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

    /* ── Responsive ── */
    @media (max-width: 600px) {
      .form-grid { grid-template-columns: 1fr; }
      .form-group.full { grid-column: auto; }
      .section-divider { grid-column: auto; }
      .form-actions { flex-direction: column-reverse; }
      .btn-save, .btn-cancel { width: 100%; text-align: center; }
      .avatar-upload { flex-direction: column; text-align: center; }
    }
.is-invalid {
  border-color: #e53935 ;
}

.is-valid {
  border-color: #5ea256;
}

.small.text-danger {
  font-size: 0.78rem;
  font-weight: 600;
  color: #c62828;
  margin-top: 4px;
  display: block;
}
  </style>
  <script src="validation.js">

  </script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script>
// Close alert on button click — no Bootstrap JS needed
document.querySelectorAll('.btn-close').forEach(function(btn) {
    btn.addEventListener('click', function() {
        this.closest('.alert').style.display = 'none';
    });
});

// Auto-hide alerts after 4 seconds
setTimeout(function() {
    document.querySelectorAll('.alert').forEach(function(alert) {
        alert.style.transition = 'opacity 0.5s';
        alert.style.opacity = '0';
        setTimeout(function() { alert.style.display = 'none'; }, 500);
    });
}, 4000);
</script>
<div>
      <?php if (isset($_COOKIE['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Success!</strong> <?= $_COOKIE['success'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php setcookie('success', '', time() - 1, '/'); ?>
    <?php endif; ?>

    <?php if (isset($_COOKIE['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error!</strong> <?= $_COOKIE['error'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php setcookie('error', '', time() - 1, '/'); ?>
    <?php endif; ?>
</div>


  <div class="page-wrapper">
    <div class="form-card">

      <div class="form-card-header">
     Donor – Edit Information
      </div>

      <div class="form-card-body">
        <form action="edit.php" method="POST" enctype="multipart/form-data">
          <input type="hidden" name="update_profile" value="1">

          <!-- Avatar -->
          <div class="avatar-upload">
            <div class="avatar-circle"><img id="avatarPreview" src="<?= htmlspecialchars($donor['avatar']) ?>" ...></div>
            <div class="avatar-upload-info">
              <p>Upload a profile photo (JPG, PNG – max 2MB)</p>
              <label class="upload-btn" for="avatarInput">Edit Photo</label>
              <input type="file" id="avatarInput" name="avatar" accept="image/*" style="display:none" data-validation="required,file" >
              <span id="file" class="small text-danger"></span>
            </div>
          </div>

          <div class="form-grid">

            <!-- Basic Details -->
            <div class="section-divider">Basic Details</div>

<div class="form-group">
  <label for="firstName">First Name</label>
  <input type="text" id="firstName" name="first_name" value="<?= htmlspecialchars($donor['first_name']) ?>" 
         data-validation="required,min" data-min="2">
  <span id="first_name_error" class="small text-danger"></span>
</div>

<div class="form-group">
  <label for="lastName">Last Name</label>
  <input type="text" id="lastName" name="last_name" value="<?= htmlspecialchars($donor['last_name']) ?>" 
         data-validation="required,min" data-min="2">
  <span id="last_name_error" class="small text-danger"></span>
</div>

<div class="form-group">
  <label for="email">Email Address</label>
  <input type="email" id="email" name="email" value="<?= htmlspecialchars($donor['email']) ?>" 
         data-validation="required,email">
  <span id="email_error" class="small text-danger"></span>
</div>

<div class="form-group">
  <label for="phone">Phone Number</label>
  <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($donor['phone']) ?>" 
         data-validation="required,number">
  <span id="phone_error" class="small text-danger"></span>
</div>

<div class="form-group">
  <label for="dob">Date of Birth(follow formate)</label>
  <input type="date" id="dob" name="dob" value="<?= htmlspecialchars($donor['dob']) ?>"
         data-validation="required" >
  <span id="dob_error" class="small text-danger"></span>
</div>

<div class="form-group">
  <label for="gender">Gender</label>
  <select id="gender" name="gender" data-validation="select">
    <option value=""<?= ($donor['gender'] == '') ? ' selected' : '' ?>>Select gender</option>
    <option value="Male"<?= ($donor['gender'] == 'Male') ? ' selected' : '' ?>>Male</option>
    <option value="Female"<?= ($donor['gender'] == 'Female') ? ' selected' : '' ?>>Female</option>
    <option value="Other"<?= ($donor['gender'] == 'Other') ? ' selected' : '' ?>>Other</option>
    <option value="Prefer not to say"<?= ($donor['gender'] == 'Prefer not to say') ? ' selected' : '' ?>>Prefer not to say</option>
  </select>
  <span id="gender_error" class="small text-danger"></span>
</div>

<div class="form-group full">
  <label for="address">Street Address</label>
  <input type="text" id="address" name="address" value="<?= htmlspecialchars($donor['address']) ?>" 
         data-validation="required">
  <span id="address_error" class="small text-danger"></span>
</div>

<div class="form-group">
  <label for="city">City</label>
  <input type="text" id="city" name="city" value  ="<?= htmlspecialchars($donor['city']) ?>" 
         data-validation="required">
  <span id="city_error" class="small text-danger"></span>
</div>

<div class="form-group">
  <label for="state">State</label>
  <input type="text" id="state" name="state" value="<?= htmlspecialchars($donor['state']) ?>" 
         data-validation="required">
  <span id="state_error" class="small text-danger"></span>
</div>

<div class="form-group">
  <label for="country">Country</label>
  <input type="text" id="country" name="country" value="<?= htmlspecialchars($donor['country']) ?>"
         data-validation="required">
  <span id="country_error" class="small text-danger"></span>
</div>

<br><br>
</div><!-- /.form-grid -->

<div class="form-actions">
  <a href="dd.php" class="btn-cancel">Cancel</a>
  <button type="submit" class="btn-save">Save Changes</button>
</div>
        </form>
      </div>

    </div>
  </div>
<br><br>

<!-- DOB validation is handled by validation.js -->
<?php
$content = ob_get_clean();
include 'layout.php';
?>


<script>
document.addEventListener('DOMContentLoaded', function () {

    document.getElementById('avatarInput').addEventListener('change', function () {
        const file = this.files[0];
        const errorEl = document.getElementById('file');
        errorEl.textContent = '';

        const reader = new FileReader();
        reader.onload = function (e) {
            document.getElementById('avatarPreview').src = e.target.result;
        };
        reader.readAsDataURL(file);
    });

});

</script>