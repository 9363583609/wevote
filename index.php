<?php
session_start(); // Start session at the beginning
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WE VOTE - LOGIN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        /* Global Styles */
        body {
            background: linear-gradient(to right, #6a11cb, #2575fc); /* Gradient background */
            font-family: 'Arial', sans-serif;
            color: #333;
        }

        .container {
        
            max-width: 450px;
            margin-top: 100px;
        }

        h1 {
            font-size: 2.5rem;
            font-weight: bold;
            text-align: center;
            color: #fff;
        }

        .login-box {
            background-color: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
             display:flex;
            justify-content:center;
            align-item:center;
        }

        .form-control, .form-select {
            font-size: 1.1rem;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #ddd;
            margin-bottom: 20px;
        }

        .form-control:focus {
            border-color: #2575fc;
            box-shadow: 0 0 8px rgba(37, 117, 252, 0.5);
        }

        .btn-dark {
            background-color: #2575fc;
            color: #fff;
            font-size: 1.1rem;
            padding: 12px 20px;
            border-radius: 8px;
            border: none;
            width: 100%;
            transition: background-color 0.3s ease;
        }

        .btn-dark:hover {
            background-color: #1c62c4;
        }

        .alert {
            font-size: 1.1rem;
            font-weight: bold;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }

        .register-link {
            font-size: 1rem;
            color: #2575fc;
            text-decoration: none;
        }

        .register-link:hover {
            text-decoration: underline;
        }

        /* Mobile responsiveness */
        @media (max-width: 576px) {
            .container {
                max-width: 100%;
                padding: 0 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>WE VOTE</h1>

        <div class="login-box">
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo htmlspecialchars($_SESSION['error']); ?>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success" role="alert">
                    <?php echo htmlspecialchars($_SESSION['success']); ?>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>
            <form action="./actions/login.php" method="post">
                <div class="mb-3">
                    <input type="text" class="form-control" name="username" placeholder="Enter your username" required>
                </div>
                <div class="mb-3">
                    <input type="tel" class="form-control" name="mobile" placeholder="Enter your mobile" pattern="[0-9]{10}" title="Please enter a 10-digit mobile number">
                </div>
                <div class="mb-3">
                    <input type="text" class="form-control" name="aadhaar" placeholder="Enter your Aadhaar number" pattern="[0-9]{12}" title="Aadhaar number should be 12 digits">
                </div>
                <div class="mb-3">
                    <input type="password" class="form-control" name="password" placeholder="Enter your password" required>
                </div>
                <div class="mb-3">
                    <select name="std" class="form-select">
                        <option value="group">GROUP</option>
                        <option value="voter">VOTER</option>
                    </select>
                </div>
                <button type="submit" class="btn-dark">LOGIN</button>
                <p class="mt-4 text-center">Don't have an account? <a href="./partials/registration.php" class="register-link">Register here</a></p>
            </form>
        </div>
    </div>
</body>
</html>
