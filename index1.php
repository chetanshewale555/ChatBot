<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Soil Awareness | Save Our Earth</title>
  <style>
    body {font-family: "Poppins", sans-serif; background:#f4f9f4; margin:0;}
    section {padding:4rem 2rem; text-align:center;}
    .contact {background:#e0f7fa;}
    form {max-width:500px;margin:auto;background:white;padding:2rem;border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,0.1);}
    input,textarea {width:100%;padding:0.8rem;margin-bottom:1rem;border:1px solid #ccc;border-radius:8px;}
    button {background:#00796b;color:white;border:none;padding:0.8rem 1.5rem;border-radius:25px;font-weight:bold;cursor:pointer;}
    button:hover {background:#004d40;}
  </style>
</head>
<body>
  <section class="contact" id="contact">
    <h2>Contact Us</h2>
    <form id="contactForm">
      <input type="text" id="name" placeholder="Your Name" required>
      <input type="email" id="email" placeholder="Your Email" required>
      <textarea id="message" rows="4" placeholder="Your Message..." required></textarea>
      <button type="submit">Send Message</button>
    </form>
  </section>

  <script>
    document.getElementById("contactForm").addEventListener("submit", async (e) => {
      e.preventDefault();
      const name = document.getElementById("name").value.trim();
      const email = document.getElementById("email").value.trim();
      const message = document.getElementById("message").value.trim();

      if (!name || !email || !message) {
        alert("Please fill all fields!");
        return;
      }

      const formData = new FormData();
      formData.append("name", name);
      formData.append("email", email);
      formData.append("message", message);

      const res = await fetch("save_contact.php", {
        method: "POST",
        body: formData
      });

      const text = await res.text();
      alert(text);
      e.target.reset();
    });
  </script>

  <?php
// Database configuration
$servername = "localhost";  // usually "localhost"
$username = "root";         // default in XAMPP/WAMP
$password = "";             // leave blank if using default XAMPP
$dbname = "soil_awareness"; // database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Database connection failed: " . $conn->connect_error);
}

// Get form data
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$message = $_POST['message'] ?? '';

if ($name && $email && $message) {
  $stmt = $conn->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
  $stmt->bind_param("sss", $name, $email, $message);
  if ($stmt->execute()) {
    echo "✅ Thank you, your message has been saved successfully!";
  } else {
    echo "❌ Error saving your message. Please try again.";
  }
  $stmt->close();
} else {
  echo "⚠️ Please fill in all fields.";
}

$conn->close();


CREATE DATABASE IF NOT EXISTS soil_awareness;

USE soil_awareness;

CREATE TABLE IF NOT EXISTS contacts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

?>

</body>
</html>
