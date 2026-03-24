<?php
ob_start();
session_start();
include 'config.php';
include 'config_input.php';
?>
<br><br>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
      min-height: 100vh;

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

    .form-card-header .header-actions {
      margin-left: auto;
    }

    .btn-edit-header {
      display: inline-block;
      padding: 6px 18px;
      background: rgba(255,255,255,0.2);
      color: white;
      border: 1.5px solid rgba(255,255,255,0.5);
      border-radius: 7px;
      font-size: 0.82rem;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      transition: 0.2s;
    }

    .btn-edit-header:hover {
      background: rgba(255,255,255,0.35);
    }

    .form-card-body {
      padding: 30px 28px;
    }


    /* ── View Grid ── */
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
      color: #111211;
      text-transform: uppercase;
      letter-spacing: 0.4px;
    }

    /* ── View Field (read-only display) ── */
    .view-field {
      width: 100%;
      padding: 11px 14px;
      border: 1.8px solid #d4e8d4;
      border-radius: 9px;
      font-size: 0.92rem;
      color: #1a3320;
      background: white;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      min-height: 42px;
      display: flex;
      align-items: center;
      word-break: break-word;
    }

    .view-field.empty {
      color: #aac4aa;
      font-style: italic;
    }

    .view-field.textarea-field {
      align-items: flex-start;
      min-height: 88px;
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

    /* ── Availability badges ── */
    .badge-list {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      padding: 9px 14px;
      border: 1.8px solid #d4e8d4;
      border-radius: 9px;
      background: #f8fdf8;
      min-height: 42px;
    }

    .badge {
      display: inline-block;
      background: #e8f5e9;
      color: #3d7a35;
      border: 1.5px solid #a7d7a0;
      border-radius: 20px;
      padding: 3px 12px;
      font-size: 0.78rem;
      font-weight: 600;
    }

    /* ── Actions ── */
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
      transition: 0.2s;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      text-decoration: none;
      display: inline-block;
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
      margin-right: 420px;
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
  </style>

  <div class="page-wrapper">
    <div class="form-card">

      <div class="form-card-header">
        &#128100; Donor– Profile
      </div>

      <div class="form-card-body">

        <!-- Avatar + Name -->
        <div class="avatar-upload">
          <div class="avatar-circle">
          <img src=<?= ($donor['avatar']) ?> alt="Profile Photo">
          </div>
          <div class="avatar-info">
            <h2><?=($donor['first_name'] . ' ' . $donor['last_name']) ?></h2>
            <span class="volunteer-badge">&#10003; Donor</span>
          </div>
        </div>

        <div class="form-grid">

          <!-- Basic Details -->
          <div class="section-divider">Basic Details</div>

          <div class="form-group">
            <label>First Name</label>
            <div class="view-field"><?= ($donor['first_name']) ?></div>
          </div>

          <div class="form-group">
            <label>Last Name</label>
            <div class="view-field"><?= ($donor['last_name']) ?></div>
          </div>

          <div class="form-group">
            <label>Email Address</label>
            <div class="view-field"><?= ($donor['email']) ?></div>
          </div>

          <div class="form-group">
            <label>Phone Number</label>
            <div class="view-field"><?= ($donor['phone']) ?></div>
          </div>

          <div class="form-group">
            <label>Date of Birth</label>
            <div class="view-field"><?= ($donor['dob']) ?></div>
          </div>

          <div class="form-group">
            <label>Gender</label>
            <div class="view-field"><?= ($donor['gender']) ?></div>
          </div>

          <!-- Address -->
          <div class="section-divider">Address</div>

          <div class="form-group full">
            <label>Street Address</label>
            <div class="view-field"><?= ($donor['address']) ?></div>
          </div>

          <div class="form-group">
            <label>City</label>
            <div class="view-field"><?= ($donor['city']) ?></div>
          </div>

          <div class="form-group">
            <label>State</label>
            <div class="view-field"><?=($donor['state']) ?></div>
          </div>

          <div class="form-group">
            <label>Country</label>
            <div class="view-field"><?= ($donor['country']) ?></div>
          </div>



        </div><!-- /.form-grid -->

        <!-- Actions -->
        <div class="form-actions">
          <a href="dd.php" class="btn-cancel">&#8592; Back</a>
          <a href="edit.php" class="btn-save">&#9998; Edit Profile</a>
        </div>

      </div><!-- /.form-card-body -->
    </div><!-- /.form-card -->
  </div><!-- /.page-wrapper -->
<br><br>

<?php
$content = ob_get_clean();
include 'layout.php';
?>