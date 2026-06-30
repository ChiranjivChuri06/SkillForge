<?php
session_start();
include "connect.php";

if(!isset($_SESSION["user_id"])){
  header("Location: signin.html");
  exit();
}

$id = $_SESSION["user_id"];

$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$coursesQuery = $conn->prepare(
  "SELECT * FROM user_courses WHERE user_id=?"
);
$coursesQuery->bind_param("i",$id);
$coursesQuery->execute();
$coursesResult = $coursesQuery->get_result();

$statsQ = $conn->prepare("
SELECT 
COUNT(*) as total,
SUM(status='Completed') as completed
FROM user_courses WHERE user_id=?
");
$statsQ->bind_param("i",$id);
$statsQ->execute();
$stats = $statsQ->get_result()->fetch_assoc();

$completion = ($stats['total']>0)
? round(($stats['completed']/$stats['total'])*100)
: 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Skill Forge | Profile</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="profile.css" />
  <link rel="stylesheet" 
href="https://unpkg.com/cropperjs@1.6.1/dist/cropper.min.css"/>

<script src="https://unpkg.com/cropperjs@1.6.1/dist/cropper.min.js"></script>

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
      <li onclick="location.href='courses.php'">Courses</li>
      <li class="active">Profile</li>
    </ul>
  </aside>

  <!-- Main -->
  <main class="main">

    <a href="#" class="top-logout-btn" onclick="confirmLogout()">Logout</a>
<h1 class="page-title">Profile</h1>


    <!-- Profile Card -->
    <section class="profile-card">
      <?php
$pic = $user['profile_pic'] ? $user['profile_pic'] : "default.png";
?>

<img src="uploads/<?php echo $pic; ?>" alt="User" />

      <div class="info">
        <h2><?php echo $user["full_name"]; ?></h2>
<p>@<?php echo $user["username"]; ?></p>
<p>Email: <strong><?php echo $user["email"]; ?></strong></p>

      </div>
      <form action="update_profile.php" method="POST" enctype="multipart/form-data" class="edit-form">

  <input type="text" name="full_name"
    value="<?php echo $user['full_name']; ?>" required>

    <input type="text" name="username"
  value="<?php echo $user['username']; ?>" placeholder="Username"
  required>

  <input type="file" id="imageInput" accept="image/*">
<input type="hidden" name="cropped_image" id="croppedImage">


  <button type="submit">Save Profile</button>

</form>
<div id="cropModal" class="crop-modal">
  <div class="crop-box">
    <img id="cropImage">
    <button type="button" id="cropBtn">Crop & Save</button>
  </div>
</div>


    </section>

    <!-- Grid -->
    <div class="grid">

      <!-- Courses -->
      <section class="courses">
<h3>My Courses</h3>

<?php if($coursesResult->num_rows == 0): ?>
<p style="color:#777;">No courses yet</p>
<?php endif; ?>

<?php while($c = $coursesResult->fetch_assoc()): ?>
<div class="course <?= $c['status']=="Completed" ? "completed" : "active" ?>">
  <h4><?= $c['course_name']; ?></h4>
  <span><?= $c['status']; ?></span>
</div>
<?php endwhile; ?>

</section>

      <!-- Stats -->
      <section class="stats">
<h3>Learning Stats</h3>

<div class="stat">
<p>📚 Total Courses</p>
<h2><?= $stats['total']; ?></h2>
</div>

<div class="stat">
<p>✅ Completed</p>
<h2><?= $stats['completed']; ?></h2>
</div>

<div class="stat">
<p>🔥 Completion</p>
<h2><?= $completion; ?>%</h2>
</div>

</section>

    </div>

  </main>
</div>

<script src="profile.js"></script>
<script>
let cropper;
const input = document.getElementById("imageInput");
const modal = document.getElementById("cropModal");
const image = document.getElementById("cropImage");
const cropBtn = document.getElementById("cropBtn");
const hiddenInput = document.getElementById("croppedImage");

input.addEventListener("change", (e)=>{
  const file = e.target.files[0];
  if(!file) return;

  const reader = new FileReader();
  reader.onload = ()=>{
    image.src = reader.result;
    modal.style.display = "flex";

    if(cropper){
  cropper.destroy();
}

cropper = new Cropper(image,{
  aspectRatio:1,
  viewMode:2,
  dragMode:"move",
  autoCropArea:1,
  background:false
});
  };
  reader.readAsDataURL(file);
});

cropBtn.onclick = ()=>{
  const canvas = cropper.getCroppedCanvas({
    width:300,
    height:300
  });

  hiddenInput.value = canvas.toDataURL("image/png");
  modal.style.display="none";
};
</script>
<script>
function confirmLogout(){
  if(confirm("Are you sure you want to logout?")){
    window.location.href="logout.php";
  }
}
</script>

</body>
</html>
