<?php
session_start();
include "connect.php";

if(!isset($_SESSION["user_id"])){
  header("Location: signin.html");
  exit();
}

$id = $_SESSION["user_id"];

$stmt = $conn->prepare("
SELECT course_name, progress 
FROM user_courses 
WHERE user_id=?
");

$stmt->bind_param("i",$id);
$stmt->execute();
$result = $stmt->get_result();

$skillsQ = $conn->prepare(
"SELECT lesson_title, completed
 FROM user_lessons
 WHERE user_id=?"
);
$skillsQ->bind_param("i",$id);
$skillsQ->execute();
$skills = $skillsQ->get_result();

?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Skill Forge | Skills</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="skills.css" />
</head>
<body>

<div class="app">

  <!-- Sidebar -->
  <aside class="sidebar">
    <h2 class="brand" onclick="location.href='welcome.html'">
  Skill<span>Forge</span>
</h2>

    <ul>
      <li onclick="location.href='welcome.html'">Dashboard</li>
      <li onclick="location.href='ai-roadmap.html'">AI Roadmap</li>
      <li class="active">Skills</li>
      <li onclick="location.href='courses.php'">Courses</li>
      <li onclick="location.href='profile.php'">Profile</li>
    </ul>
  </aside>

  <!-- Main -->
  <main class="main">

    <!-- Top Bar -->
    <div class="topbar">
      <input type="text" placeholder="Search skills..." />
    </div>

    <!-- Header -->
    <div class="header">
      <h1>My Skills</h1>
    </div>

    <!-- Skill Cards -->
    <section class="cards">

<?php
$skillStmt = $conn->prepare(
  "SELECT * FROM user_skills WHERE user_id=?"
);
$skillStmt->bind_param("i",$id);
$skillStmt->execute();
$skills = $skillStmt->get_result();

if($skills->num_rows == 0){
  echo "<p style='color:#777'>No skills added yet.</p>";
}

while($s = $skills->fetch_assoc()):
?>

<div class="card">
  <div class="icon web">🔥</div>
  <h3><?= $s['skill_name'] ?></h3>
  <p><?= $s['level'] ?></p>

  <div class="progress">
  </div>
</div>

<?php endwhile; ?>

</section>


  </main>
</div>

<script src="skills.js"></script>
<script>
const skills = JSON.parse(localStorage.getItem("userSkills")) || [];
const container = document.getElementById("skillsContainer");

if(skills.length === 0){
  container.innerHTML = `
    <p style="color:#777;">
      No skills generated yet.
      Go to AI Roadmap page first.
    </p>
  `;
} else {

  skills.forEach(skill=>{
    container.innerHTML += `
      <div class="card">
        <div class="icon web">🔥</div>
        <h3>${skill}</h3>
        <p>From AI Roadmap</p>

        <div class="progress">
          <div style="width:5%"></div>
        </div>

        <span class="percent">5%</span>
      </div>
    `;
  });

}
</script>

</body>
</html>
