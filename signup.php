<?php
// Database connection
$conn = new mysqli('localhost', 'root', '', 'job_portal'); // Update 'job_portal' with your actual database name
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $phone_number = trim($_POST['phone_number']);
    $account_type = trim($_POST['account_type']);
    $password = trim($_POST['password']);

    // Basic validation
    if (empty($username) || empty($phone_number) || empty($account_type) || empty($password)) {
        echo "<script>alert('Please fill out all fields correctly.');</script>";
        exit;
    }

    // Validate phone number (e.g., length and format)
    if (!preg_match('/^\d{9}$/', $phone_number)) {
        echo "<script>alert('Please enter a valid 9-digit phone number.');</script>";
        exit;
    }

    // Hash the password securely
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // Check if the username or phone number already exists
    $checkStmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR phone_number = ?");
    $checkStmt->bind_param("ss", $username, $phone_number);
    $checkStmt->execute();
    $result = $checkStmt->get_result();

    if ($result->num_rows > 0) {
        echo "<script>alert('Username or phone number already exists. Please try again.');</script>";
        $checkStmt->close();
        exit;
    }

    // Insert into the database
    $stmt = $conn->prepare("INSERT INTO users (username, phone_number, account_type, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $username, $phone_number, $account_type, $hashed_password);

    if ($stmt->execute()) {
        // Redirect based on account type
        if ($account_type === 'admin') {
            header("Location: dashboard2.html"); // Admin dashboard
        } else {
            header("Location: dashboard.php"); // Employee/employer dashboard
        }
        exit;
    } else {
        echo "<script>alert('Error saving data. Please try again.');</script>";
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }
        button {
            font-weight: bold;
        }
        .bi-cloud {
            font-size: 3rem;
            color: orange;
        }
    </style>
</head>
<body>
    <div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">
        <div class="card p-4" style="width: 400px;">
            <div class="text-center mb-4">
                <i class="bi bi-cloud"></i>
                <h3>Register</h3>
            </div>
            <form action="" method="POST">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" placeholder="Enter your username" required>
                </div>
                <div class="mb-3">
                    <label for="phone_number" class="form-label">Phone Number</label>
                    <input type="text" class="form-control" id="phone_number" name="phone_number" placeholder="Enter your phone number" required>
                </div>
                <div class="mb-3">
                    <label for="account_type" class="form-label">Account Type</label>
                    <select class="form-select" id="account_type" name="account_type" required>
                        <option value="" disabled selected>Select your account type</option>
                        <option value="admin">Admin</option>
                        <option value="employee">Employee</option>
                        <option value="employer">Employer</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                </div>
                <button type="submit" class="btn btn-warning w-100">Register Now</button>
                <hr>
                <p style="text-align: center; font-size: 24px;">Already a member? <a href="login.php" class="text-decoration-none">Login here</a></p>
            </form>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
