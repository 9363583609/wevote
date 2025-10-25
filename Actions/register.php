<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Function to sanitize input
    function sanitizeInput($data) {
        return htmlspecialchars(trim($data));
    }

    // Validate and sanitize input data
    $username = sanitizeInput($_POST['username']);
    $mobile = sanitizeInput($_POST['mobile']);
    $password = sanitizeInput($_POST['password']);
    $cpassword = sanitizeInput($_POST['cpassword']);
    $std = sanitizeInput($_POST['std']);
    $aadhaar = sanitizeInput($_POST['aadhaar']); // Sanitize Aadhaar number

    // Initialize file variables
    $image = null;

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
        $file_ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        $image = basename($_FILES['photo']['name']);
        $tmp_name = $_FILES['photo']['tmp_name'];

        // Validate file extension
        if (!in_array($file_ext, $allowed_ext)) {
            $_SESSION['error'] = "Invalid file type. Only JPG, JPEG, PNG, and GIF are allowed.";
            header("Location: ../partials/registration.php");
            exit();
        }

        // Validate file size
        if ($_FILES['photo']['size'] > 2 * 1024 * 1024) {
            $_SESSION['error'] = "File size exceeds 2MB.";
            header("Location: ../partials/registration.php");
            exit();
        }

        // Sanitize filename to prevent directory traversal attacks
        $image = preg_replace('/[^a-zA-Z0-9_\.\-]/', '', $image);

        // Move the uploaded file securely
        $upload_path = "../uploads/";
        if (!move_uploaded_file($tmp_name, $upload_path . $image)) {
            $_SESSION['error'] = "Failed to upload file.";
            header("Location: ../partials/registration.php");
            exit();
        }
    }

    // Check if passwords match
    if ($password !== $cpassword) {
        $_SESSION['error'] = "Passwords do not match.";
        header("Location: ../partials/registration.php");
        exit();
    }

    // Validate Aadhaar number (should be 12 digits)
    if (!preg_match('/^\d{12}$/', $aadhaar)) {
        $_SESSION['error'] = "Aadhaar number must be 12 digits.";
        header("Location: ../partials/registration.php");
        exit();
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Prepare and execute SQL statement
    $sql = "INSERT INTO userdata (username, mobile, password, photo, standard, status, votes, aadhaar) VALUES (?, ?, ?, ?, ?, 0, 0, ?)";
    if ($stmt = $con->prepare($sql)) {
        $stmt->bind_param("ssssss", $username, $mobile, $hashed_password, $image, $std, $aadhaar);

        if ($stmt->execute()) {
            $_SESSION['success'] = "Registration successful.";
            header("Location: ../");
            exit();
        } else {
            $_SESSION['error'] = "Registration failed: " . $stmt->error;
            header("Location: ../partials/registration.php");
            exit();
        }

        $stmt->close();
    } else {
        $_SESSION['error'] = "Failed to prepare statement: " . $con->error;
        header("Location: ../partials/registration.php");
        exit();
    }

    $con->close();
}
?>
