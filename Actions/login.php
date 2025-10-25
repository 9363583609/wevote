<?php
session_start(); // Start the session at the beginning

// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Include database connection
include('connect.php');

// Function to sanitize input data
function sanitizeInput($data) {
    return htmlspecialchars(trim($data));
}

// Check if POST data is set
if (isset($_POST['username'], $_POST['mobile'], $_POST['password'], $_POST['std'])) {
    // Get POST data and sanitize
    $username = sanitizeInput($_POST['username']);
    $mobile = sanitizeInput($_POST['mobile']);
    $password = sanitizeInput($_POST['password']);
    $std = sanitizeInput($_POST['std']);
    $aadhaar = sanitizeInput($_POST['aadhaar']); // Sanitize Aadhaar number

    // Prepare SQL statement to prevent SQL injection
    // Here we will allow login using username, mobile, or aadhaar number
    $stmt = $con->prepare("SELECT id, password, status FROM userdata WHERE (username = ? OR mobile = ? OR aadhaar = ?) AND standard = ?");
    if (!$stmt) {
        $_SESSION['error'] = "Failed to prepare SQL statement.";
        header("Location: ../");
        exit();
    }

    $stmt->bind_param("ssss", $username, $mobile, $aadhaar, $std);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Fetch user data
        $data = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $data['password'])) {
            $_SESSION['id'] = $data['id'];
            $_SESSION['status'] = $data['status'];

            // Fetch group data
            $stmtGroup = $con->prepare("SELECT username, photo, votes, id FROM userdata WHERE standard = 'group'");
            if (!$stmtGroup) {
                $_SESSION['error'] = "Failed to prepare SQL statement for groups.";
                header("Location: ../");
                exit();
            }

            $stmtGroup->execute();
            $resultGroup = $stmtGroup->get_result();
            
            if ($resultGroup->num_rows > 0) {
                $groups = $resultGroup->fetch_all(MYSQLI_ASSOC);
                $_SESSION['groups'] = $groups;
            }

            // Redirect to dashboard
            header("Location: ../partials/dashboard.php");
            exit();
        } else {
            // Invalid password
            $_SESSION['error'] = "Invalid username, mobile, or Aadhaar number.";
            header("Location: ../");
            exit();
        }
    } else {
        // Invalid details
        $_SESSION['error'] = "Invalid username, mobile number, or Aadhaar number.";
        header("Location: ../");
        exit();
    }

    // Close statements and connections
    $stmt->close();
    if (isset($stmtGroup)) {
        $stmtGroup->close();
    }
    $con->close();
} else {
    $_SESSION['error'] = "All fields are required.";
    header("Location: ../");
    exit();
}
?>
