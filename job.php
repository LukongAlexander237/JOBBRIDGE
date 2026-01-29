<!DOCTYPE html>
<html>
<head>
	<title>Job Portal</title>
	<link rel="stylesheet" href="style.css">

<form action="formprocess.php" method="post">
  <label for="username">Username:</label>
  <input type="text" id="username" name="username"><br><br>
  <label for="password">Password:</label>
  <input type="password" id="password" name="password"><br><br>
  <label for="email">Email:</label>
  <input type="email" id="email" name="email"><br><br>
  <label>

<input type="checkbox" name="terms">
I agree to the terms and conditions 

</label>
  <input type="submit" value="Submit">
</form>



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

</head>

</html>
<?php

$conn = mysqli_connect("localhost", "root", "", "job_portal");

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Display contents of the database in a table
$sql = "SELECT * FROM job process";
$result = mysqli_query($conn, $sql);

echo "<table border='1'>";
echo "<tr>
		<th>Job Title</th>
		<th>Job Description</th>
		<th>Location</th>
		<th>Category</th>
	</tr>";

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
			<td>" . $row["title"] . "</td>
			<td>" . $row["description"] . "</td>
			<td>" . $row["location"] . "</td>
			<td>" . $row["category"] . "</td>
		</tr>";
    }
} else {
    echo "<tr><td colspan='4'>No results found</td></tr>";
}

echo "</table>";

// Close connection
mysqli_close($conn)
?>