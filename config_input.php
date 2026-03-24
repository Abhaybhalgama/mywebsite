<?php
// ── Session-based Donor ID ────────────────────────────────────────────────────
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'donor') {  // ✅ was $_SESSION['']
    header("Location: ../login.php");
    exit();
}

$id1 = (int)$_SESSION['id'];
$id2 = $id1;
// ── Donor info ───────────────────────────────────────────────────────────────
$donor_result = mysqli_query($conn, "SELECT first_name, last_name, email, phone, dob, gender, address, city, state, country, avatar, password FROM donors WHERE id = $id1 LIMIT 1");
$donor        = mysqli_fetch_assoc($donor_result);
$donor_name   = $donor['first_name'] . ' ' . $donor['last_name'];

// ── Total amount donated ─────────────────────────────────────────────────────
$total_result  = mysqli_query($conn, "SELECT SUM(amount) AS total FROM donations WHERE donor_id = $id2");
$total_row     = mysqli_fetch_assoc($total_result);
$total_donated = $total_row['total'] ? number_format($total_row['total'], 0) : '0';

// ── Total donations count ────────────────────────────────────────────────────
$count_result = mysqli_query($conn, "SELECT COUNT(id) AS total_count FROM donations WHERE donor_id = $id2");
$count_row    = mysqli_fetch_assoc($count_result);
$total_count  = $count_row['total_count'] ?? 0;

// ── Recent 4 donations ───────────────────────────────────────────────────────
$recent_result = mysqli_query($conn, "
    SELECT notes, donated_at
    FROM   donations
    WHERE  donor_id = $id2
    ORDER  BY id DESC
    LIMIT 4
");

// ── Full donation history (for history page) ─────────────────────────────────
$history_result = mysqli_query($conn, "
    SELECT donation_type, payment_method, amount, notes, donated_at, address, status
    FROM   donations
    WHERE  donor_id = $id2
    ORDER  BY id DESC
");

// ── Message variables ────────────────────────────────────────────────────────
$successMessage = '';
$errorMessage   = '';

// ── Handle INSERT first before any SELECT ────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['update_profile'])) {
    $donorName = $_POST['donorName'];
    $email     = $_POST['email'];
    $phone     = $_POST['phone'];
    $type      = $_POST['donationType'];
    $amount    = !empty($_POST['amount']) ? $_POST['amount'] : "NULL";
    $payment   = !empty($_POST['paymentMethod']) ? "'" . $_POST['paymentMethod'] . "'" : "NULL";
    $address   = $_POST['address'];
    $notes     = $_POST['notes'];

    $sql = "INSERT INTO donations 
            (donor_id, donor_name, email, phone, donation_type, payment_method, amount, address, notes, donated_at, status)
            VALUES 
            ($id2, '$donorName', '$email', '$phone', '$type', $payment, $amount, '$address', '$notes', NOW(), 'pending')";

    $vol_result = mysqli_query($conn, "SELECT id FROM volunteers");
    while ($volunteer = mysqli_fetch_assoc($vol_result)) {
        $sql2 = "INSERT INTO volunteer_requests 
                (volunteer_id, organization, opportunity_name, event_date, location, description, status)
                VALUES 
                ('{$volunteer['id']}', '$donor_name', '$type', NOW(), '$address', '$notes', 'new')";
        mysqli_query($conn, $sql2);
    }

    if (mysqli_query($conn, $sql)) {
        setcookie('success', 'Your donation has been submitted successfully! Thank you. 🎉', time() + 5, '/');
        echo "<script>window.location.href='" . $_SERVER['PHP_SELF'] . "';</script>";
        exit;
    } else {
        setcookie('error', 'Failed to submit donation: ' . mysqli_error($conn), time() + 5, '/');
        echo "<script>window.location.href='" . $_SERVER['PHP_SELF'] . "';</script>";
        exit;
    }
}
?>