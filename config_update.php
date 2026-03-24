<?php

if (isset($_POST['update_profile']) && !empty($id1)) {

    $first_name = trim($_POST['first_name'] ?? '');
    $last_name  = trim($_POST['last_name']  ?? '');
    $email      = trim($_POST['email']      ?? '');
    $phone      = trim($_POST['phone']      ?? '');
    $dob        = trim($_POST['dob']        ?? '');
    $gender     = trim($_POST['gender']     ?? '');
    $address    = trim($_POST['address']    ?? '');
    $city       = trim($_POST['city']       ?? '');
    $state      = trim($_POST['state']      ?? '');
    $country    = trim($_POST['country']    ?? '');

    if (empty($first_name) || empty($last_name) || empty($email)) {
        setcookie('error', 'First name, last name, and email are required.', time() + 5, '/');
        header("Location: edit.php");   // ✅ removed ?id=
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        setcookie('error', 'Invalid email format.', time() + 5, '/');
        header("Location: edit.php");   // ✅ removed ?id=
        exit;
    }

    // Handle avatar upload
    $targetPath = null;

    if (!empty($_FILES['avatar']['name']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {

        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $max_size      = 2 * 1024 * 1024;

        if ($_FILES['avatar']['size'] > $max_size) {
            setcookie('error', 'File size exceeds 2MB limit.', time() + 5, '/');
            header("Location: edit.php");   // ✅ removed ?id=
            exit;
        }

        if (!in_array($_FILES['avatar']['type'], $allowed_types)) {
            setcookie('error', 'Invalid file type. Only JPG, PNG, and GIF are allowed.', time() + 5, '/');
            header("Location: edit.php");   // ✅ removed ?id=
            exit;
        }

        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $ext        = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));
        $fileName   = 'avatar_' . intval($id1) . '_' . time() . '.' . $ext;
        $targetPath = $uploadDir . $fileName;

        if (!move_uploaded_file($_FILES['avatar']['tmp_name'], $targetPath)) {
            setcookie('error', 'Image upload failed. Check folder permissions.', time() + 5, '/');
            header("Location: edit.php");   // ✅ removed ?id=
            exit;
        }
    }

    if ($targetPath) {
        $sql  = "UPDATE donors SET
                    first_name = ?, last_name = ?, email = ?, phone = ?,
                    dob = ?, gender = ?, address = ?, city = ?,
                    state = ?, country = ?, avatar = ?
                 WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('sssssssssssi',
            $first_name, $last_name, $email, $phone,
            $dob, $gender, $address, $city,
            $state, $country, $targetPath, $id1
        );
    } else {
        $sql  = "UPDATE donors SET
                    first_name = ?, last_name = ?, email = ?, phone = ?,
                    dob = ?, gender = ?, address = ?, city = ?,
                    state = ?, country = ?
                 WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ssssssssssi',
            $first_name, $last_name, $email, $phone,
            $dob, $gender, $address, $city,
            $state, $country, $id1
        );
    }

    if ($stmt->execute()) {
        setcookie('success', 'Profile updated successfully! 🎉', time() + 5, '/');
    } else {
        setcookie('error', 'Update failed. Please try again.', time() + 5, '/');
    }

    $stmt->close();
    header("Location: edit.php");   // ✅ removed ?id=
    exit;
}
?>