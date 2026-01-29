<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #f4f7fc;
    }
    
    .container {
      max-width: 1200px;
      margin: 0 auto; /* Center horizontally */
      text-align: center; /* Align content inside the container to the center */
    }
    
    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px;
    }
    
    .contact-section {
      display: flex;
      justify-content: center; /* Center the section */
      align-items: center;
      padding: 40px;
    }
    
    h1 {
      color: #ff6b6b; /* Match orange title color */
      text-align: center;
    }
    
    .contact-form {
      max-width: 400px;
    }
    
    .contact-form input,
    .contact-form textarea {
      width: calc(100% - 20px);
      margin-bottom: 15px;
      padding: 10px;
      border-radius: 5px;
    }
    
    .contact-form button {
      background-color: #4da8da; /* Match button color */
      color: white;
      border: none;
      padding: 10px;
      cursor: pointer;
    }
    
    .contact-form button:hover {
      background-color: #4095c6; /* Slightly darker hover effect */
    }
  </style>
</head>
<body>
  <div class="container">
    <header>
      <div class="menu"></div>
    </header>
    <h1>CONTACT US</h1>
    <main class="contact-section">
      <form class="contact-form" onsubmit="redirectToWhatsApp(event)">
        <input type="text" id="name" placeholder="Your Name" required>
        <input type="number" id="user-whatsapp" placeholder="Your WhatsApp Number" required>
        <textarea id="message" placeholder="Your Message" rows="4" required></textarea>
        <button type="submit">Send</button>
      </form>
    </main>
  </div>

  <script>
    function redirectToWhatsApp(event) {
      event.preventDefault(); // Prevent the form from submitting normally

      const adminWhatsApp = "+237671924390"; // Admin's WhatsApp number
      const userName = encodeURIComponent(document.getElementById("name").value);
      const userWhatsApp = encodeURIComponent(document.getElementById("user-whatsapp").value);
      const userMessage = encodeURIComponent(document.getElementById("message").value);

      // Construct the WhatsApp URL
      const whatsappURL = `https://wa.me/${adminWhatsApp}?text=Hello,%20I'm%20${userName},%20my%20WhatsApp%20number%20is%20${userWhatsApp}.%20Here%20is%20my%20message:%20${userMessage}`;

      // Redirect to WhatsApp
      window.open(whatsappURL, "_blank");
    }
  </script>
</body>
</html>
