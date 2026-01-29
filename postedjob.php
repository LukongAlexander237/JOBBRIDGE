<?php
$conn = mysqli_connect("localhost", "root", "", "job_portal");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT * FROM job_process";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Board | CareerPortal</title>
    <style>
        :root {
            --primary: #2563eb;
            --bg: #f1f5f9;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --white: #ffffff;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: var(--bg);
            color: var(--text-main);
            margin: 0;
            padding: 40px 20px;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
        }

        .job-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 24px;
        }

        .job-card {
            background: var(--white);
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s, box-shadow 0.2s;
            border: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
        }

        .job-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .job-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary);
            margin: 0 0 8px 0;
        }

        .employer-name {
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .location-tag {
            display: inline-block;
            background: #dbeafe;
            color: #1e40af;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            margin-bottom: 15px;
        }

        .description {
            font-size: 0.95rem;
            color: var(--text-muted);
            line-height: 1.5;
            margin-bottom: 20px;
            flex-grow: 1;
        }

        .contact-info {
            border-top: 1px solid #f1f5f9;
            padding-top: 15px;
            font-size: 0.85rem;
        }

        .contact-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }

        .btn-apply {
            display: block;
            text-align: center;
            background: var(--primary);
            color: white;
            text-decoration: none;
            padding: 10px;
            border-radius: 6px;
            margin-top: 15px;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>Available Opportunities</h1>
        <p>Find your next career move for 2026</p>
    </div>

    <div class="job-grid">
        <?php 
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) { 
        ?>
            <div class="job-card">
                <div class="location-tag">📍 <?php echo htmlspecialchars($row['location']); ?></div>
                <h2 class="job-title"><?php echo htmlspecialchars($row['job']); ?></h2>
                <div class="employer-name">🏢 <?php echo htmlspecialchars($row['employer_name']); ?></div>
                
                <p class="description">
                    <?php 
                        // Limit description length for the grid
                        $desc = htmlspecialchars($row['description']);
                        echo (strlen($desc) > 120) ? substr($desc, 0, 117) . '...' : $desc; 
                    ?>
                </p>

                <div class="contact-info">
                    <div class="contact-item">
                        <span>✉️ Email:</span>
                        <strong><?php echo htmlspecialchars($row['email']); ?></strong>
                    </div>
                    <div class="contact-item">
                        <span>📞 Phone:</span>
                        <strong><?php echo htmlspecialchars($row['contact']); ?></strong>
                    </div>
                </div>

                <a href="mailto:<?php echo $row['email']; ?>" class="btn-apply">Apply Now</a>
            </div>
        <?php 
            }
        } else {
            echo "<p>No jobs found at the moment.</p>";
        }
        ?>
    </div>
</div>

</body>
</html>

<?php mysqli_close($conn); ?>
