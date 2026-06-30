<?php
include 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = $_POST['fullname'];
    $email    = $_POST['email'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // 1️⃣ Check if username already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    if (!$stmt) {
        die("Prepare failed (SELECT): " . $conn->error);
    }

    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "❌ Username already exists.";
        exit;
    }

    // 2️⃣ Insert new user
    $stmt = $conn->prepare(
        "INSERT INTO users (full_name, email, username, password_hash)
         VALUES (?, ?, ?, ?)"
    );

    if (!$stmt) {
        die("Prepare failed (INSERT): " . $conn->error);
    }

    $stmt->bind_param("ssss", $fullname, $email, $username, $password);

    if ($stmt->execute()) {
        // ✅ Redirect after successful registration
        header("Location: welcome.html");
        exit;
    } else {
        echo "❌ Error: " . $stmt->error;
    }
}
?>
