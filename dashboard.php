<?php
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: signin.html");
  exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Dashboard</title>
</head>
<body>
  <h2>Welcome, <?php echo $_SESSION['fullname']; ?>!</h2>
  <a href="logout.php">Logout</a>
  
  <form action="ai_engine.php" method="post">
  <select name="skill" required>
    <option value="">Select a Skill</option>
    <option value="web_development">Web Development</option>
    <option value="python">Python</option>
  </select>

  <button type="submit">Generate AI Roadmap</button>
</form>

</body>
</html>