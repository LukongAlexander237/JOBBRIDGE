<?php
// Connect to database
$conn = mysqli_connect("localhost", "root", "", "job_portal");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch pending jobs
$sql = "SELECT * FROM job_process WHERE status = 'pending'";
$result = mysqli_query($conn, $sql);

// Display pending jobs
while($row = mysqli_fetch_assoc($result)) {
    echo "<h2>Job ID: " . $row['id'] . "</h2>";
    echo "<p>Employer Name: " . $row['employer_name'] . "</p>";
    echo "<p>Job: " . $row['job'] . "</p>";
    echo "<p>Description: " . $row['description'] . "</p>";
    echo "<p>Location: " . $row['location'] . "</p>";
    echo "<p>Email: " . $row['email'] . "</p>";
    echo "<p>Contact: " . $row['contact'] . "</p>";
    
    // Approval form
    echo "<form action='' method='POST'>";
    echo "<input type='hidden' name='job_id' value='" . $row['id'] . "'>";
    echo "<input type='radio' name='status' value='approved'> Approve";
    echo "<input type='radio' name='status' value='declined'> Decline";
    echo "<input type='submit' name='approve' value='Submit'>";
    echo "</form>";
}

if (isset($_POST['approve'])) {
    $job_id = $_POST['job_id'];
    $status = $_POST['status'];
    
    // Update job status
    $sql = "UPDATE job_process SET status = '$status' WHERE id = '$job_id'";
    mysqli_query($conn, $sql);
    
    if ($status == 'approved') {
        // Fetch job details
        $sql = "SELECT * FROM job_process WHERE id = '$job_id'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        
        // Move approved job to posted jobs table
        $sql = "INSERT INTO posted_jobs (employer_name, job, description, location, email, contact) VALUES ('" . $row['employer_name'] . "', '" . $row['job'] . "', '" . $row['description'] . "', '" . $row['location'] . "', '" . $row['email'] . "', '" . $row['contact'] . "')";
        mysqli_query($conn, $sql);
        
        // Delete from pending table
        $sql = "DELETE FROM job_process WHERE id = '$job_id'";
        mysqli_query($conn, $sql);
        
        echo "Job approved and moved to posted jobs.";
        
        // Send approval email to employer
        $to = $row['email'];
        $subject = "Job Approval";
        $message = "Your job has been approved and is now live on the site.";
        mail($to, $subject, $message);
    } elseif ($status == 'declined') {
        // Delete from pending table
        $sql = "DELETE FROM job_process WHERE id = '$job_id'";
        mysqli_query($conn, $sql);
        
        echo "Job declined and removed.";
        
        // Send decline email to employer
        $sql = "SELECT email FROM job_process WHERE id = '$job_id'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        $to = $row['email'];
        $subject = "Job Decline";
        $message = "Your job has been declined.";
        mail($to, $subject, $message);
    }
    
    // Redirect to admin dashboard
    header("Location: dashboard2.html");
    exit;
}

mysqli_close($conn);
?>