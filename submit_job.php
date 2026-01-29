<?php
$conn = mysqli_connect("localhost", "root", "", "job_portal");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['submit'])) {
    $employer_name = $_POST['employer_name'];
    $job = $_POST['job'];
    $description = $_POST['description'];
    $location = $_POST['location'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];

    // Insert job into database with pending status
    $sql = "INSERT INTO job_process (employer_name, job, description, location, email, contact, status) VALUES ('$employer_name', '$job', '$description', '$location', '$email', '$contact', 'pending')";
    
    if (mysqli_query($conn, $sql)) {
        echo "Job submitted successfully. Waiting for admin approval.";
        // Redirect to a confirmation page or back to the form
        header("Location: confirmation.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>