<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Finder Dashboard</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net" rel="stylesheet">
    <!-- Google Fonts link for 'Poppins' -->
    <link href="https://fonts.googleapis.com" rel="stylesheet">

    <!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<!-- Your Custom CSS -->
<link href="styles.css" rel="stylesheet">
    
    <style>{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-color: #ff3366; 
            --text-color: #333;
            --background-color: #f7f9fc;
            --light-bg: #fff;
            --shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--background-color);
            color: var(--text-color);
        }

        a { text-decoration: none; color: inherit; }
        ul { list-style: none; }

        /* Header Styling */
        .site-header {
            background-color: var(--light-bg);
            box-shadow: var(--shadow);
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .header-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }

        .logo strong {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary-color);
        }

        .logo span {
            display: block;
            font-size: 11px;
            color: #999;
            line-height: 1;
        }

        .navbar ul { display: flex; margin-bottom: 0; }

        .navbar li a {
            padding: 10px 15px;
            font-weight: 600;
            color: #555;
            transition: color 0.3s;
        }

        .navbar li a:hover, .navbar li a.active { color: var(--primary-color); }

        .btn {
            padding: 10px 20px;
            border-radius: 5px;
            font-weight: 600;
            display: inline-block;
        }

        .btn-register { background-color: blue; color: white; border: 1px solid black; margin-right: 10px; }
        .btn-login { background-color: blue;  border: 1px solid black; color:white; }

        .btn-registe-hover{
            color: red;
        }

        /* Hero Section Styling */
        .hero-section { padding: 80px 0; }

        .hero-container {
            max-width: 1200px;
            height: 390px;
            background-color: #ce3a3aff;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
        }

        .hero-content { flex: 1; max-width: 50%; }

        .hero-content h1 {
            font-size: 42px;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 30px;
        }

        .search-form {
            display: flex;
            background-color: white;
            border-radius: 8px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .search-form input, .search-form select {
            padding: 15px;
            border: none;
            outline: none;
            font-size: 16px;
        }

        .search-form input { flex: 2; border-right: 1px solid #eee; }
        .location-select { flex: 1; display: flex; border-right: 1px solid #eee; }
        .location-select select { width: 100%; cursor: pointer; }

        .btn-find-job {
            padding: 0 30px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            font-weight: 600;
        }

        .hero-image-placeholder {
            flex: 1;
            background: url('jobs.png') no-repeat center right; 
            background-size: contain;
            height: 400px; 
        }


        /* Center the section content */
section {
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 20px 0;
}

/* Style the social media links */
section a {
  font-size: 16px;
  display: inline-flex;
  align-items: center;
  gap: 5px; /* space between icon and text */
  transition: color 0.3s ease;
}

/* Hover effect */
section a:hover {
  color: #0d6efd; /* Bootstrap primary color */
  text-decoration: none;
}

/* Icon size */
section i {
  font-size: 20px;
}

.solink{
    background-color: #dcdee0ff;
    border: 1/2px solid black;
    height: 120px;
    width: auto;
    
}

        /* Footer */
        .site-footer {
            background-color: #fff;
            padding: 30px 0;
            border-top: 1px solid #eee;
            margin-top: 50px;
        }

        /* Mobile Responsiveness */
        @media (max-width: 768px) {
            .header-container, .hero-container { flex-direction: column; text-align: center; }
            .navbar ul { margin: 15px 0; flex-direction: column; }
            .hero-content { max-width: 100%; }
            .search-form { flex-direction: column; }
            .search-form input, .location-select, .btn-find-job {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid #eee;
                padding: 15px;
            }
            .hero-image-placeholder { display: none; }
        }
    </style>
</head>
<body>

    <!-- Header Section -->
    <header class="site-header">
        <div class="header-container">
            <div class="logo">
                <strong>JOBBRIDGE</strong>
                <span>We have exciting Job Opportunities for you</span>
            </div>
            <nav class="navbar">
                <ul>
                    <li><a href="dashboard.php" class="active">Home</a></li>
                    <li><a href="posted_jobs.php">Find Jobs</a></li>
                    <li><a href="about.html">About</a></li>
                    <li><a href="cont.php">Contact</a></li>
                </ul>
            </nav>
            <div class="auth-buttons">
                <a href="signup.php" class="btn btn-register">Register</a>
                <a href="login.php" class="btn btn-login">Login</a>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <main class="hero-section">
        <div class="hero-container">
            <div class="hero-content">
                <h1>Tired of being unemployed? Start your new career today.</h1>
                
                <form action="" method="GET" class="search-form">
                    <input type="text" name="search" placeholder="Job Title or keyword">
                    <div class="location-select">
                        <select name="location">
                            <option value="">Location</option>
                            <option value="DLA">Douala</option>
                            <option value="YDE">Yaoundé</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-find-job">Find Job</button>
                </form>
            </div>
            <div class="hero-image-placeholder"></div>
        </div>
    </main>

    <section class="solink">

       <!-- Social Media Links -->
          <div class="col-md-6 text-center text-md-start">
            <p class="text-muted mb-0">Follow us:</p>
            <a href="https://www.facebook.com/badoh.alexzy" class="me-3 text-dark text-decoration-none"><i class="bi bi-facebook"></i> Facebook</a>
            <a href="https://x.com/BAlexzy?t=9F3AgZuX1r0aBqEyZ9kZ2g&s=09" class="me-3 text-dark text-decoration-none"><i class="bi bi-twitter"></i> Twitter</a>
            <a href="https://www.instagram.com/badoh_alexzy_237?igsh=MTNoOWNmNzVpY2wwcg==" class="me-3 text-dark text-decoration-none"><i class="bi bi-instagram"></i> Instagram</a>
            <a href="https://linkedin.com" class="me-3 text-dark text-decoration-none"><i class="bi bi-linkedin"></i> LinkedIn</a>
            <a href="https://youtube.com/@badohalexzy9513?si=hOAt-Xuj3rFM2f29" class="me-3 text-dark text-decoration-none"><i class="bi bi-youtube"></i> YouTube</a>
            <a href="https://github.com/your-profile" class="text-dark text-decoration-none"><i class="bi bi-github"></i> GitHub</a>
          </div>

    </section>

    <!-- Footer Section -->
    <footer class="site-footer">
        <div class="container text-center">
            <p class="text-muted mb-0" text-align="center">&copy; 2026 JobBridge. All Rights Reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap JavaScript Bundle -->
    <script src="https://cdn.jsdelivr.net"></script>
</body>
</html>
