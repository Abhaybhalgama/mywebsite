<?php
ob_start();
session_start(); 
include 'config.php';
include 'config_input.php';
?>

<style>
.form-container {
    background: var(--white);
    padding: 3rem;
    border-radius: 24px;
    box-shadow: var(--card-shadow);
    max-width: 800px;
    margin: auto;
    border: solid #0d8406;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-group label {
    display: block;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 0.75rem;
    font-size: 1rem;
}

.form-group input,
.form-group textarea,
.form-group select {
    width: 100%;
    padding: 1rem;
    border: 2px solid var(--soft-gray);
    border-radius: 12px;
    font-family: 'Manrope', sans-serif;
    font-size: 1rem;
    transition: all 0.3s ease;
    background-color: #fff;
    box-sizing: border-box;
}

.form-group input:focus,
.form-group textarea:focus,
.form-group select:focus {
    outline: none;
    border-color: var(--secondary-green);
    box-shadow: 0 0 0 4px rgba(32, 176, 85, 0.3);
}

.form-group textarea {
    resize: vertical;
    min-height: 120px;
}

.submit-wrap {
    text-align: center;
    margin-top: 1.5rem;
}

.submit-wrap button {
    width: 50%;
    background-color: #28a745;
    color: white;
    padding: 12px 20px;
    font-size: 1.1rem;
    border-radius: 8px;
    cursor: pointer;
    transition: background-color 0.3s ease;
    font-weight: 600;
    border: none;
}

.submit-wrap button:hover {
    background-color: #218838;
}
</style>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="validation.js"></script>

<br>

<!-- ── Cookie alerts ── -->
<div class="container" style="max-width:800px;">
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

<main class="dashboard-container" style="padding: 2px;">
    <div class="welcome-section" style="color: #314e2f;">
        <h2 align="center">Make a Donation</h2>
        <p align="center">Help us make a difference by contributing</p>
    </div>

    <div class="form-container">
        <form id="donationForm" method="POST" action="">

            <!-- Donor Name -->
            <div class="form-group mb-3">
                <label>Your Name</label>
                <input type="text" class="form-control"
                       name="donorName"
                       data-validation="required,min"
                       data-min="2"
                       value="<?= htmlspecialchars($donor['first_name'] . ' ' . $donor['last_name']) ?>"
                       readonly>
                <div id="donorName_error" class="text-danger small"></div>
            </div>

            <!-- Email -->
            <div class="form-group mb-3">
                <label>Email Address</label>
                <input type="text" class="form-control"
                       name="email"
                       placeholder="your.email@example.com"
                       data-validation="required,email"
                       value="<?= htmlspecialchars($donor['email']) ?>"
                       readonly>
                <div id="email_error" class="text-danger small"></div>
            </div>

            <!-- Phone -->
            <div class="form-group mb-3">
                <label>Phone Number</label>
                <input type="text" class="form-control"
                       name="phone"
                       placeholder="1234567890"
                       data-validation="required,min,number"
                       data-min="10"
                       value="<?= htmlspecialchars($donor['phone']) ?>"
                       readonly>
                <div id="phone_error" class="text-danger small"></div>
            </div>

            <!-- Donation Type -->
            <div class="form-group mb-3">
                <label>Donation Type</label>
                <select class="form-control"
                        name="donationType"
                        id="donationType"
                        data-validation="required,select"
                        onchange="togglePayment()">
                    <option value="">Select donation type</option>
                    <option value="money">Money</option>
                    <option value="clothes">Clothes</option>
                    <option value="food">Food</option>
                    <option value="books">Books</option>
                    <option value="other">Other</option>
                </select>
                <div id="donationType_error" class="text-danger small"></div>
            </div>

            <!-- Amount (Money only) -->
            <div class="form-group mb-3" id="amountBox" style="display:none;">
                <label>Amount (₹)</label>
                <input type="number" class="form-control"
                       name="amount"
                       id="amount"
                       placeholder="Enter amount in ₹"
                       min="1" step="1">
                <div id="amount_error" class="text-danger small"></div>
            </div>

            <!-- Payment Method (Money only) -->
            <div class="form-group mb-3" id="paymentBox" style="display:none;">
                <label>Preferred Payment Method</label>
                <select class="form-control" name="paymentMethod" id="paymentMethod">
                    <option value="">Select payment method</option>
                    <option value="upi">UPI</option>
                    <option value="offline">Offline</option>
                </select>
                <div id="paymentMethod_error" class="text-danger small"></div>
            </div>

            <!-- Additional Notes -->
            <div class="form-group mb-3">
                <label>Address</label>
                <textarea class="form-control"
                          name="address"
                          placeholder="Write full address to donate"
                          data-validation="required,max"
                          data-max="500"></textarea>
                <div id="address_error" class="text-danger small"></div>
            </div>

            <!-- Additional Notes -->
            <div class="form-group mb-3">
                <label>Additional Notes</label>
                <textarea class="form-control"
                          name="notes"
                          placeholder="Donated items details, pickup instructions, or any other information (max 500 characters)"
                          data-validation="required,max"
                          data-max="500"></textarea>
                <div id="notes_error" class="text-danger small"></div>
            </div>

            <!-- Submit Button -->
            <div class="submit-wrap">
                <button name="submit" type="submit">
                    Submit Donation
                </button>
            </div>

        </form>
    </div>
    <br>
</main>

<script>
function togglePayment() {
    const type       = document.getElementById('donationType').value;
    const paymentBox = document.getElementById('paymentBox');
    const amountBox  = document.getElementById('amountBox');
    const payment    = document.getElementById('paymentMethod');
    const amount     = document.querySelector('[name="amount"]');

    if (type === 'money') {
        paymentBox.style.display = 'block';
        amountBox.style.display  = 'block';
        payment.setAttribute('data-validation', 'required,select');
        amount.setAttribute('data-validation',  'required,number');
    } else {
        paymentBox.style.display = 'none';
        amountBox.style.display  = 'none';
        payment.removeAttribute('data-validation');
        amount.removeAttribute('data-validation');
        payment.value = '';
        amount.value  = '';
    }
}
</script>

<?php
$content = ob_get_clean();
include 'layout.php';
?>