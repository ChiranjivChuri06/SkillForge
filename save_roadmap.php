<?php
session_start();
include "connect.php";

if(!isset($_SESSION["user_id"])){
  echo "Not logged in";
  exit();
}

$user_id = $_SESSION["user_id"];

$roadmap = json_decode(file_get_contents("php://input"), true);

if(!$roadmap){
  echo "Invalid roadmap";
  exit();
}

$course = $roadmap["course"];

/* 1️⃣ Insert course */

$stmt = $conn->prepare(
  "INSERT INTO user_courses (user_id, course_name, status)
   VALUES (?, ?, 'active')"
);
$stmt->bind_param("is", $user_id, $course);
$stmt->execute();

/* 2️⃣ Insert lessons */

foreach($roadmap["weeks"] as $week){

  foreach($week["lessons"] as $lesson){

    $title = $lesson["title"];
    $youtube = $lesson["youtube"];
    $practice = $lesson["practice"];

    $stmt2 = $conn->prepare(
      "INSERT INTO user_lessons
      (user_id, course_name, lesson_title, youtube_link, practice_link, completed)
      VALUES (?,?,?,?,?,0)"
    );

    $stmt2->bind_param(
      "issss",
      $user_id,
      $course,
      $title,
      $youtube,
      $practice
    );

    $stmt2->execute();
  }
}

echo "saved";
