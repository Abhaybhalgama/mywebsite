<?php
session_start();          
ob_start();
include 'config.php';
include 'config_input.php';  
?>
<style>
.help-container {
    background: var(--white);
    padding: 3rem;
    border-radius: 24px;
    box-shadow: var(--card-shadow);
    max-width: 900px;
    margin: auto;
    border: solid #0d8406;
    font-family: 'Manrope', sans-serif;
    background-color:white ;
}

.help-container h2 {
    text-align: center;
    color: #0d8406;
    margin-bottom: 1rem;
}

.help-container p {
    font-size: 1rem;
    line-height: 1.6;
}

.faq-item {
    margin-bottom: 2rem;
    border-bottom: 1px solid #c8e8cd;
    padding-bottom: 1rem;
}

.faq-item h5 {
    font-weight: 600;
    color: #145214;
}

.faq-item p {
    margin-top: 0.5rem;
}

.contact-btn {
    display: block;
    width: 50%;
    margin: 2rem auto 0;
    padding: 12px 20px;
    background-color: #28a745;
    color: white;
    text-align: center;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    transition: background-color 0.3s ease;
}

.contact-btn:hover {
    background-color: #218838;
}
a.btn {
    display: inline-block;
    background: #28a745;
    color: white;
    padding: 12px 30px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    transition: background-color 0.3s ease;
    margin-top: 25px;
    margin-left: 260px;
}

a.btn:hover {
    background: #218838;
}

</style>
<br>
<main class="dashboard-container">
    <div class="help-container">
        <h2>Donor Help & FAQ</h2>

        <div class="faq-item">
            <h5>1. How do I make a donation?</h5>
            <p>You can donate by filling out the donation form on our Donor page. Choose the donation type (money, clothes, food, books, or other), enter the necessary details, and submit the form. For monetary donations, you can select the amount or specify a custom amount.</p>
        </div>

        <div class="faq-item">
            <h5>2. What payment methods are accepted?</h5>
            <p>We accept Credit Card, PayPal, and Bank Transfer for monetary donations. For in-kind donations like clothes, food, or books, please contact us to arrange delivery or pickup.</p>
        </div>

        <div class="faq-item">
            <h5>3. Can I donate items instead of money?</h5>
            <p>Yes! You can donate clothes, food, books, or other items. Choose the "Other" or specific item type in the donation form and provide details so we know what you are contributing.</p>
        </div>

        <div class="faq-item">
            <h5>4. Who can I contact for help?</h5>
            <p>If you need assistance with your donation, technical issues with the form, or want to arrange in-kind donation pickup, you can contact our support team via email or phone. We are happy to assist you.</p>
        </div>

    <h3>Need More Help?</h3>
    <p>If you have any questions or issues, please contact our volunteer support team at:</p>
    <p><strong>Email:</strong> support@volunteerhelp.org<br>
       <strong>Phone:</strong> (123) 456-7890</p>
    <a href="dd.php" class="btn">Back to Dashboard</a>
    
    </div>

</main>
<br>
<?php
$content = ob_get_clean();
include 'layout.php';
?>
