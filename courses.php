<?php
session_start();
include "connect.php";

if(!isset($_SESSION["user_id"])){
  header("Location: signin.html");
  exit();
}

$user_id = $_SESSION["user_id"];

// ONE clean query
$stmt = $conn->prepare("SELECT * FROM user_courses WHERE user_id=?");
$stmt->bind_param("i",$user_id);
$stmt->execute();
$result = $stmt->get_result();
$totalCourses = $result->num_rows;
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Skill Forge | Courses</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="courses.css" />
</head>
<body>

<div class="app">

  <!-- Sidebar -->
  <aside class="sidebar">
    <h2 class="brand">Skill<span>Forge</span></h2>
    <ul>
      <li onclick="location.href='welcome.html'">Dashboard</li>
      <li onclick="location.href='ai-roadmap.html'">AI Roadmap</li>
      <li onclick="location.href='skills.php'">Skills</li>
      <li class="active">Courses</li>
      <li onclick="location.href='profile.php'">Profile</li>
    </ul>
  </aside>

  <!-- Main -->
  <main class="main">

    <!-- Topbar -->
    <div class="topbar">
      <input type="text" placeholder="Search courses..." />
    </div>

    <!-- Header -->
    <div class="header">
      <h1>Courses</h1>
      <p>Total Courses: <?= $totalCourses ?></p>

    </div>

    <!-- Courses Grid -->
    <section class="grid">

<?php while($c=$result->fetch_assoc()): ?>
<div class="course">

<h3><?= $c['course_name'] ?></h3>
<small><?= $c['status'] ?></small>

<div class="course-actions">

  <a href="course_view.php?course=<?= urlencode($c['course_name']) ?>">
    Open Course
  </a>

  <button onclick="removeCourse(<?= $c['id'] ?>)">
    Remove
  </button>

</div>

</div>

<?php endwhile; ?>


</section>

<script src="courses.js"></script>
</body>
<script>
function updateProgress(id){
  fetch("update_progress.php?id="+id)
  .then(res=>res.text())
  .then(()=>location.reload());
}
</script>
<script>
function removeCourse(id){

  if(!confirm("Remove this course?")){
    return;
  }

  fetch("remove_course.php?id="+id)
  .then(res => res.text())
  .then(msg => {
    alert(msg);
    location.reload();
  });

}
</script>


</html>
