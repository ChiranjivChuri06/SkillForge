<?php
session_start();
include "connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];
    $password = $_POST["password"];

    $stmt = $conn->prepare(
        "SELECT id, username, full_name, email, password_hash 
         FROM users WHERE username=?"
    );

    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user["password_hash"])) {

        // ✅ SAVE SESSION
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];
        $_SESSION["fullname"] = $user["full_name"];
        $_SESSION["email"] = $user["email"];

        header("Location: welcome.html");
        exit();

    } else {
        header("Location: signin.html?error=1");
        exit();
    }
}
?>
