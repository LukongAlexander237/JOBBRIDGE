<?php
// Database connection
$conn = new mysqli('localhost', 'root', '', 'job_portal'); // Update 'job_portal' with your actual database name
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $account_type = trim($_POST['account_type']);
    $password = trim($_POST['password']);

    // Basic validation
    if (empty($username) || empty($account_type) || empty($password)) {
        echo "<script>alert('Please fill out all fields correctly.');</script>";
    } else {
        // Check user credentials
        $stmt = $conn->prepare("SELECT password FROM users WHERE BINARY username = ? AND BINARY account_type = ?");
        if (!$stmt) {
            die("Error preparing statement: " . $conn->error);
        }

        $stmt->bind_param("ss", $username, $account_type);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($hashed_password);
            $stmt->fetch();

            // Verify password
            if (password_verify($password, $hashed_password)) {
                // Redirect based on account type
                if ($account_type === 'admin') {
                    header("Location: dashboard2.html");
                } elseif ($account_type === 'employee') {
                    header("Location: dashboard.php");
                } elseif ($account_type === 'employer') {
                    header("Location: dashboard.php");
                }
                exit;
            } else {
                echo "<script>alert('Incorrect password. Please try again.');</script>";
            }
        } else {
            echo "<script>alert('User not found or account type mismatch.');</script>";
        }

        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
            font-family: 'Arial', sans-serif;
        }

        .login-card {
            background-color: white;
            width: 100%;
            max-width: 400px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        .login-card h3 {
            font-weight: bold;
        }

        .input-group-text {
            background-color: #feb47b;
            color: white;
        }

        .btn-primary {
            background-color: rgb(175, 127, 117);
            border-color: rgb(243, 137, 110);
        }

        .btn-primary:hover {
            background-color: rgb(248, 186, 145);
        }

        a {
            color: #ff7e5f;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="login-card text-center">
            <div class="mb-4">
                <i class="fas fa-user-circle fa-4x"></i>
            </div>
            <h3 class="mb-4">Login</h3>
            <form action="" method="POST">
                <!-- Username Field -->
                <div class="mb-3 input-group">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input type="text" class="form-control" name="username" placeholder="Username" required>
                </div>

                <!-- Select Account Type -->
                <div class="mb-3 input-group">
                    <span class="input-group-text"><i class="fas fa-list"></i></span>
                    <select class="form-select" name="account_type" required>
                        <option value="" disabled selected>Select Account Type</option>
                        <option value="admin">Admin</option>
                        <option value="employee">Employee</option>
                        <option value="employer">Employer</option>
                    </select>
                </div>

                <!-- Password Field -->
                <div class="mb-3 input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" class="form-control" name="password" placeholder="Password" required>
                </div>

                <!-- Login Button -->
                <button type="submit" class="btn btn-primary w-100 mb-3">Login Now</button>
            </form>
            <hr>
            <p>Not a member? <a href="signup.php" class="text-decoration-none">Create an account</a></p>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
