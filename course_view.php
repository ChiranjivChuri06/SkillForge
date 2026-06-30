<?php
session_start();
include "connect.php";

$course = $_GET["course"];
$id = $_SESSION["user_id"];

$lessons = $conn->query("
SELECT * FROM user_lessons
WHERE user_id=$id AND course_name='$course'
");
?>
<link rel="stylesheet" href="course_view.css">
<div class="course-page">

<div class="top-home">
        <a href="courses.php" class="home-btn">Back to Courses</a>
    </div>

<h1 class="course-title"><?= $course ?></h1>


<?php while($l=$lessons->fetch_assoc()): ?>
    <?php if(trim($l['lesson_title']) == "") continue; ?>

<div class="lesson-card">

  <div class="lesson-title">
    <?= $l['lesson_title'] ?>
  </div>

  <div class="lesson-actions">
    

    <?php if($l['completed']==0): ?>
<a class="done-btn" href="toggle_lesson.php?id=<?= $l['id'] ?>">Mark Done</a>
<?php else: ?>
<a class="undo-btn" href="toggle_lesson.php?id=<?= $l['id'] ?>">Unmark</a>
<?php endif; ?>


  </div>

</div>
<?php endwhile; ?>

<div class="complete-course-wrap">
  <button class="complete-course-btn"
    onclick="completeCourse('<?= $course ?>')">
    Mark Course as Completed
  </button>
</div>


<script>
function completeCourse(course){

  if(!confirm("Mark this course as completed?")){
    return;
  }

  fetch("complete_course.php?course="+encodeURIComponent(course))
  .then(res=>res.text())
  .then(msg=>{
    alert(msg);

    // ✅ Redirect ONLY if successfully added
    if(msg.includes("added to skills")){
      window.location.href = "skills.php";
    }
  });

}

</script>
</div>
