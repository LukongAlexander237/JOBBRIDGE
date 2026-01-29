<?php
// Connect to database
$conn = mysqli_connect("localhost", "root", "", "job_portal");

// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

// Define variables and initialize with empty values
$username = $password = $confirm_password = $email = $name = "";

// Processing form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = mysqli_real_escape_string($conn, $_POST["username"]);
  $password = mysqli_real_escape_string($conn, $_POST["password"]);
  $confirm_password = mysqli_real_escape_string($conn, $_POST["confirm_password"]);
  $email = mysqli_real_escape_string($conn, $_POST["email"]);
  $name = mysqli_real_escape_string($conn, $_POST["name"]);

  // Validate form data
  if (empty($username) || empty($password) || empty($confirm_password) || empty($email) || empty($name)) {
    $error = "Please fill in all fields.";
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Invalid email format.";
  } elseif ($password != $confirm_password) {
    $error = "Passwords do not match.";
  } else {
    // Check for duplicate username
    $sql = "SELECT * FROM user WHERE username = '$username'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
      $error = "Username already taken.";
    } else {
      // Insert new user into database
      $sql = "INSERT INTO user (username, password, email, name) VALUES ('$username', '$password', '$email', '$name')";
      if (mysqli_query($conn, $sql)) {
        $success = "Registration successful!";
      } else {
        $error = "Registration failed: " . mysqli_error($conn);
      }
    }
  }
}

// Close connection
mysqli_close($conn);
?>

<!-- Registration form HTML code -->
<center> <h1>REGISTRATION</h1></center>
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
  <label for="name">Name:</label>
  <input type="text" id="name" name="name" required>
  
  <label for="username">Username:</label>
  <input type="text" id="username" name="username" required>
  
  <label for="password">Password:</label>
  <input type="password" id="password" name="password" required>
  
  <label for="confirm_password">Confirm Password:</label>
  <input type="password" id="confirm_password" name="confirm_password" required>
  
  <label for="email">Email:</label>
  <input type="email" id="email" name="email" required>
  
  <input type="submit" value="Register">
  <a href="login.php">LOGIN</a>
</form>

<!-- Display error or success message -->
<?php if (isset($error)) { ?>
  <p style="color: red;"><?php echo $error; ?></p>
<?php } elseif (isset($success)) { ?>
  <p style="color: green;"><?php echo $success; ?></p>
<?php } ?>
<style>

form {
  width: 50%;
  margin: 0 auto;
  padding: 20px;
  background-color: #f2f2f2;
  border: 1px solid #ccc;
  border-radius: 5px;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}
label {
  display: block;
  margin-bottom: 10px;
}
input[type="text"], input[type="password"], input[type="email"] {
  width: 100%;
  height: 40px;
  margin-bottom: 20px;
  padding: 10px;
  border: 1px solid #ccc;
}
input[type="submit"] {
  width: 100%;
  height: 40px;
  background-color: #4CAF50;
  color: #fff;
  padding: 10px;
  border: none;
  border-radius: 5px;
  cursor: pointer;
}

input[type="submit"]:hover {
  background-color: #3e8e41;
}

</style>
