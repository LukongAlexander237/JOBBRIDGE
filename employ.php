<!DOCTYPE html>
<html>
<head>
    <title>Employer Page</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        body {
          font-family: Arial, sans-serif;
          margin: 0;
          padding-top: 80px; /* space for fixed header */
        }

        /* Header styling */
        #header {
          background: #fff;
          box-shadow: 0 2px 10px rgba(0,0,0,0.1);
          padding: 10px 20px;
        }

        .logo a {
          text-decoration: none;
          font-size: 24px;
          font-weight: bold;
          color: #0d6efd;
        }

        /* Navbar styling */
        #navbar ul {
          list-style: none;
          margin: 0;
          padding: 0;
          display: flex;
        }

        #navbar ul li {
          margin-left: 20px;
        }

        #navbar ul li a {
          text-decoration: none;
          color: #333;
          font-weight: 500;
        }

        #navbar ul li a.active,
        #navbar ul li a:hover {
          color: #0d6efd;
        }

        /* Social media icons */
        .header-social-links a {
          font-size: 18px;
          margin-left: 15px;
          color: #333;
          transition: color 0.3s ease;
        }

        .header-social-links a:hover {
          color: #0d6efd; /* Bootstrap primary color */
        }

        /* Footer styling */
        #footer {
          background: #f8f9fa;
          padding: 20px 0;
          text-align: center;
          margin-top: 40px;
        }

        #footer .copyright {
          color: #666;
          font-size: 14px;
        }

        /* Form styling */
        form {
          max-width: 600px;
          margin: 40px auto;
          padding: 20px;
          border: 1px solid #ddd;
          border-radius: 8px;
          background: #fdfdfd;
        }

        form label {
          font-weight: bold;
        }

        form input[type="text"],
        form input[type="email"] {
          width: 100%;
          padding: 8px;
          margin-top: 5px;
          margin-bottom: 15px;
          border: 1px solid #ccc;
          border-radius: 4px;
        }

        button{
          background: #ca6023ff;
          color: #fff;
          border: none;
          padding: 10px 20px;
          border-radius: 45px;
          cursor: pointer;
          margin-left: 200px;
        }

        button:hover {
          background: #0b5ed7;
        }
    </style>
</head>
<body>

<header id="header" class="fixed-top">
    <div class="container-fluid d-flex justify-content-between align-items-center">

      <h2 class="logo me-auto me-lg-0"><a href="index.html">JS</a></h2>
     
      <nav id="navbar" class="navbar order-last order-lg-0">
       <ul>
          <li><a class="active" href="index.html">Home</a></li>
          <li><a href="about.html">About</a></li>
          <li><a href="services.html">Services</a></li>
          <li><a href="portfolio.html">Portfolio</a></li>
          <li><a href="contact.html">Contact</a></li>
        </ul>
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav>
	  
      <div class="header-social-links">
        <a href="#" class="twitter"><i class="bi bi-twitter"></i></a>
        <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
        <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
        <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
      </div>

    </div>
</header>

    <h1 class="text-center mt-4">Add Jobs</h1>
    <form action="" method="post">
        <label for="employer_name">Employer Name:</label>
        <input type="text" id="employer_name" name="employer_name">

        <label for="job">Job:</label>
        <input type="text" id="job" name="job">

        <label for="description">Description:</label>
        <input type="text" id="description" name="description">

        <label for="location">Location:</label>
        <input type="text" id="location" name="location">

        <label for="email">Email:</label>
        <input type="email" id="email" name="email">

        <label for="contact">Contact:</label>
        <input type="text" id="contact" name="contact">

        <button> SUBMIT</button> 
    </form>

<footer id="footer">
    <div class="container">
      <div class="copyright">
        &copy; Copyright <strong><span>2024</span></strong>. All Rights Reserved
      </div>
    </div>
</footer>

</body>
</html>