<?php
// === Database Connection ===
$servername = "localhost"; 
$username = "root"; // Default XAMPP username
$password = ""; // Leave blank for XAMPP
$dbname = "portfolio_db"; // Your database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// === Handle Form Data ===
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $conn->real_escape_string($_POST['name']);
  $email = $conn->real_escape_string($_POST['email']);
  $message = $conn->real_escape_string($_POST['message']);

  $sql = "INSERT INTO contact_messages (name, email, message)
          VALUES ('$name', '$email', '$message')";

  if ($conn->query($sql) === TRUE) {
    echo "<script>alert('✅ Message sent successfully!'); window.history.back();</script>";
  } else {
    echo "<script>alert('❌ Error sending message: " . $conn->error . "'); window.history.back();</script>";
  }

  $conn->close();
}
?>
