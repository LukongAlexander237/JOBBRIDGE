<!DOCTYPE html>
<html>
<head>
	<title>Job Portal</title>
	<link rel="stylesheet" href="style.css">
	<style>

body {
	font-family: Arial, sans-serif;
	margin: 0;
	padding: 0;
}

header {
	background-color:rgb(235, 239, 243);
	color:rgb(15, 15, 15);
	padding: 20px;
	text-align: center;
}

nav {
	background-color:rgb(191, 174, 238);
	color: #ffffff;
	padding: 20px;
	text-align: center;
}

nav ul {
	list-style: none;
	margin: 0;
	padding: 0;
}

nav li {
	display: inline-block;
	margin-right: 20px;
}

nav a {
	color: #ffffff;
	text-decoration: none;
}

main {
	display: flex;
	flex-direction: column;
	align-items: center;
	padding: 20px;
}

section {
	background-color: #f7f7f7;
	padding: 20px;
	margin-bottom: 20px;
	box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

footer {
	background-color:rgb(231, 192, 192);
	color: Black;
	margin-top: 4cm;
	padding: 10px;
	text-align: center;
	clear: both;
}
</style>
</head>
<body>
	<header>
		<h1>Job Portal</h1>
	</header>
	<nav>
		<ul>
			<li><a href="user.php">Home</a></li>
			<li><a href="#">Jobs</a></li>
			<li><a href="#">Admin</a></li>
			<li><a href="#">Recruiter</a></li>
			<li><a href="#">Job Seeker</a></li>
		</ul>
	</nav>
	<main>
		<section>
			<h2>Job Listings</h2>
			<?php include 'jobs'; ?>
		</section>
	</main>
	


<?php

$conn = mysqli_connect("localhost", "root", "", "job_portal");

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Display contents of the database in a table
$sql = "SELECT * FROM jobs";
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

<footer>
		<p>&copy; 2025 Job Portal</p>
	</footer>
</body>
</html>

