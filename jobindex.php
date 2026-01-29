
<?php
require 'config.php';

if (isset($_POST["submit"])) {
    $name = mysqli_real_escape_string($conn, $_POST["name"]);
    $username = mysqli_real_escape_string($conn, $_POST["username"]);
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $password = mysqli_real_escape_string($conn, $_POST["password"]);
    $confirmpassword = mysqli_real_escape_string($conn, $_POST["confirmpassword"]);

    // Check for duplicate usernames or emails
    $duplicate = mysqli_query($conn, "SELECT * FROM reglog WHERE username = '$username' OR email = '$email'");

    if (mysqli_num_rows($duplicate) > 0) {
        echo "<script>alert('Username or email has already been taken');</script>";
    } else {
        // Check if passwords match
        if ($password == $confirmpassword) {
            // Hash password before storing
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert registration data into database
            $query = "INSERT INTO reglog (name, username, email, password) VALUES ('$name', '$username', '$email', '$hashed_password')";
            mysqli_query($conn, $query);

            echo "<script>alert('Registration successful');</script>";
        } else {
            echo "<script>alert('Passwords do not match');</script>";
        }
    }
}
?>