<?php
session_start();
include "connect.php";

if(!isset($_SESSION["user_id"])){
  echo "Not logged in";
  exit();
}

$user_id = $_SESSION["user_id"];
$course = $_GET["course"] ?? "";

if($course == ""){
  echo "Course missing";
  exit();
}

/* 1️⃣ Check unfinished lessons */
$check = $conn->prepare(
  "SELECT COUNT(*) AS pending
   FROM user_lessons
   WHERE user_id=? AND course_name=? AND completed=0"
);
$check->bind_param("is",$user_id,$course);
$check->execute();
$res = $check->get_result()->fetch_assoc();

if($res["pending"] > 0){
  echo "Complete all lessons first!";
  exit();
}

/* 2️⃣ Mark course completed */
$stmt = $conn->prepare(
  "UPDATE user_courses 
   SET status='completed'
   WHERE user_id=? AND course_name=?"
);
$stmt->bind_param("is",$user_id,$course);
$stmt->execute();

/* 3️⃣ Insert into skills table */
$stmt2 = $conn->prepare(
  "INSERT INTO user_skills(user_id,skill_name,level)
   VALUES(?,?,?)"
);
$level = "Beginner";
$stmt2->bind_param("iss",$user_id,$course,$level);
$stmt2->execute();

echo "Course completed & added to skills!";
