<?php
session_start();          // ✅ MUST be first line
ob_start();
include 'config.php';
include 'config_input.php';
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
}

.container {
    max-width: 1200px;
    margin: 0 auto 40px;
    padding: 2px;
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

h2 {
    text-align: center;
    color: #2d5016;
    margin-bottom: 40px;
    padding-top: 2px;
    font-size: 2em;
}

.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
    margin-bottom: 40px;
}

.card {
    background: white;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s, box-shadow 0.3s;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.card-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #5ea256, #22c55e);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    color: white;
    margin-bottom: 15px;
    box-shadow: 0 4px 12px rgba(94,162,86,0.3);
}
.card h3 {
    color: #2d5016;
    margin-bottom: 10px;
    font-size: 1.3em;
}

.card-value {
    font-size: 2.5em;
    font-weight: bold;
    color: #5ea256;
    margin: 10px 0;
}

.card p {
    color: #666;
    line-height: 1.6;
}

.recent-activity {
    background: white;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    margin-bottom: 40px;
}

.recent-activity h3 {
    color: #2d5016;
    margin-bottom: 20px;
    font-size: 1.5em;
}

.activity-item {
    padding: 15px;
    border-left: 4px solid #5ea256;
    background: #f8f9fa;
    margin-bottom: 15px;
    border-radius: 5px;
}

.activity-item:last-child { margin-bottom: 0; }

.activity-date {
    color: #999;
    font-size: 0.85em;
    margin-bottom: 5px;
}

.activity-text {
    color: #333;
    font-weight: 500;
}

.no-data {
    color: #aaa;
    font-style: italic;
    text-align: center;
    padding: 20px;
}
</style>

<div class="container">

    <h2>Welcome, <?= $donor_name ?>!</h2>

<div class="dashboard-grid">

    <div class="card">
        <div class="card-icon">
            <i class="fas fa-indian-rupee-sign"></i>
        </div>
        <h3>Total Donated</h3>
        <div class="card-value">Rs<?= $total_donated ?></div>
        <p>Total contributions this year</p>
        <a href="history.php" class="btn">View Details</a>
    </div>

    <div class="card">
        <div class="card-icon">
            <i class="fas fa-gift"></i>
        </div>
        <h3>Donations Made</h3>
        <div class="card-value"><?= $total_count ?></div>
        <p>Successful donations completed</p>
        <a href="history.php" class="btn">See History</a>
    </div>

    <div class="card">
        <div class="card-icon">
            <i class="fas fa-heart-pulse"></i>
        </div>
        <h3>Lives Impacted</h3>
        <div class="card-value"><?= $total_count * 3 ?></div>
        <p>People helped by your donations</p>
        <a href="#" class="btn">View Impact</a>
    </div>

</div>
    <div class="recent-activity">
        <h3>Recent Donations</h3>

        <?php if (mysqli_num_rows($recent_result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($recent_result)): ?>
                <div class="activity-item">
                    <div class="activity-date">
                        <?= date('F d, Y', strtotime($row['donated_at'])) ?>
                    </div>
                    <div class="activity-text">
                        <?= htmlspecialchars($row['notes']) ?>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="no-data">No donations yet. <a href="donation_form.php" style="color:#5ea256;font-weight:700;">Make your first donation →</a></div>
        <?php endif; ?>

    </div>

</div>

<?php
$content = ob_get_clean();
include 'layout.php';
?>