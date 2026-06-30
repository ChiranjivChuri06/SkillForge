<?php
session_start();
include "connect.php";

if(!isset($_SESSION["user_id"])){
  echo "Not logged in";
  exit();
}

$user_id = $_SESSION["user_id"];
$id = intval($_GET["id"]);

$stmt = $conn->prepare(
  "DELETE FROM user_courses WHERE id=? AND user_id=?"
);
$stmt->bind_param("ii",$id,$user_id);

if($stmt->execute()){
  echo "Course removed";
}else{
  echo "Failed to remove";
}
