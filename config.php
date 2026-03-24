<?php
// ── DB Connection ────────────────────────────────────────────────────────────
$host = "localhost";
$user = "root";
$pass = "";
$db   = "donor_management";
 
$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
 
// ── Create Tables if not exist ───────────────────────────────────────────────
$conn->query("
    CREATE TABLE IF NOT EXISTS donors (
        id          INT AUTO_INCREMENT PRIMARY KEY,
        first_name  VARCHAR(100) NOT NULL,
        last_name   VARCHAR(100) NOT NULL,
        email       VARCHAR(150) NOT NULL,
        phone       VARCHAR(15)  NOT NULL,
        dob        DATE         NULL,
        gender     VARCHAR(20)  NULL,
        address    VARCHAR(255) NULL,
        city       VARCHAR(100) NULL,
        state      VARCHAR(100) NULL,
        country    VARCHAR(100) NULL,
        created_at  DATETIME DEFAULT NOW()
    )
");
 
$conn->query("
    CREATE TABLE IF NOT EXISTS donations (
        id             INT AUTO_INCREMENT PRIMARY KEY,
        donor_id       INT           NOT NULL,
        donor_name     VARCHAR(200)  NULL,
        email          VARCHAR(150)  NULL,
        phone          VARCHAR(15)   NULL,
        donation_type  VARCHAR(50)   NOT NULL,
        payment_method VARCHAR(50)   NULL,
        amount         DECIMAL(10,2) NULL,
        notes          TEXT          NULL,
        donated_at     DATE          NOT NULL,
        FOREIGN KEY (donor_id) REFERENCES donors(id)
    )
");

$conn->query("
CREATE TABLE IF NOT EXISTS volunteers (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    first_name      VARCHAR(100),
    last_name       VARCHAR(100),
    email           VARCHAR(150) UNIQUE,
    password        VARCHAR(255),
    phone           VARCHAR(20),
    dob             DATE,
    gender          ENUM('Male', 'Female', 'Other'),
    address         TEXT,
    city            VARCHAR(100),
    state           VARCHAR(100),
    country         VARCHAR(100),
    avatar          VARCHAR(255),
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$conn->query("CREATE TABLE IF NOT EXISTS volunteer_availability (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    volunteer_id    INT,
    volunteer_name  VARCHAR(150),
    email           VARCHAR(150),
    phone           VARCHAR(20),
    available_date  DATE,
    time_slot       ENUM('morning', 'afternoon', 'evening', 'fullday'),
    interests       ENUM('education', 'environment', 'healthcare', 'elderly', 'animals', 'food', 'other'),
    additional_info TEXT,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (volunteer_id) REFERENCES volunteers(id)
)");

$conn->query("CREATE TABLE IF NOT EXISTS volunteer_requests (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    volunteer_id    INT,
    volunteer_name  VARCHAR(150),
    email           VARCHAR(150),
    phone           VARCHAR(20),
    request_type    ENUM('education', 'environment', 'healthcare', 'elderly', 'animals', 'food', 'other'),
    description     TEXT,
    status          ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (volunteer_id) REFERENCES volunteers(id)
)");
 
// ── Insert sample donor if table is empty ────────────────────────────────────
$check = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM donors"));
if ($check['cnt'] == 0) {
    $conn->query("
INSERT INTO donors 
    (first_name, last_name, email, phone, dob, gender, address, city, state, country)
VALUES 
    ('Ananya', 'Sharma', 'ananya.sharma@example.com', '+91 98765 43210', 
     '1998-06-15', 'Female', '42, Green Park Colony, MG Road', 'Pune', 'Maharashtra', 'India');    ");
}
 
// ── Insert sample donations if table is empty ────────────────────────────────
$check2 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM donations"));
if ($check2['cnt'] == 0) {
    $conn->query("
        INSERT INTO donations
            (donor_id, donor_name, email, phone, donation_type, payment_method, amount, notes, donated_at)
        VALUES
            (1, 'Ananya Sharma', 'ananya.sharma@example.com', '9876543210', 'money',   'upi',     500.00, 'Donated Rs500 to Education Fund',   '2026-03-19'),
            (1, 'Ananya Sharma', 'ananya.sharma@example.com', '9876543210', 'food',     NULL,      NULL,   'Donated 10kg rice to food bank',    '2026-03-18'),
            (1, 'Ananya Sharma', 'ananya.sharma@example.com', '9876543210', 'clothes',  NULL,      NULL,   'Donated used clothes to orphanage', '2026-03-17'),
            (1, 'Ananya Sharma', 'ananya.sharma@example.com', '9876543210', 'money',   'offline',  300.00, 'Cash donation to medical aid',      '2026-03-16')
    ");
}