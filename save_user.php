<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "skillforge";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$data = json_decode(file_get_contents("php://input"), true);
$fullname = $conn->real_escape_string($data["name"]);
$email = $conn->real_escape_string($data["email"]);

// Optional: Generate dummy username based on email
$username = explode("@", $email)[0] . "_google";
$password = ""; // leave blank for Google users

// Check if user exists
$check = $conn->query("SELECT * FROM users WHERE email = '$email'");
if ($check->num_rows === 0) {
  $sql = "INSERT INTO users (fullname, email, username, password)
          VALUES ('$fullname', '$email', '$username', '$password')";

  if ($conn->query($sql)) {
    echo "Google user saved successfully";
  } else {
    echo "Error: " . $conn->error;
  }
} else {
  echo "User already exists";
}

$conn->close();
?>