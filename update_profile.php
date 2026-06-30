<?php
session_start();
include "connect.php";

if(!isset($_SESSION["user_id"])){
  header("Location: signin.html");
  exit();
}

$id = $_SESSION["user_id"];
$full_name = $_POST["full_name"];
$username = $_POST["username"];
$imageData = $_POST["cropped_image"] ?? "";

/* ---------- IMAGE SAVE ---------- */
if($imageData != ""){
  $imageData = str_replace("data:image/png;base64,", "", $imageData);
  $imageData = base64_decode($imageData);

  $fileName = "user_" . time() . ".png";
  file_put_contents("uploads/".$fileName, $imageData);

  $stmt = $conn->prepare(
    "UPDATE users 
     SET full_name=?, username=?, profile_pic=? 
     WHERE id=?"
  );
  $stmt->bind_param("sssi",$full_name,$username,$fileName,$id);
}
else{

  $stmt = $conn->prepare(
    "UPDATE users 
     SET full_name=?, username=? 
     WHERE id=?"
  );
  $stmt->bind_param("ssi",$full_name,$username,$id);
}

$stmt->execute();

header("Location: profile.php");
exit();
?>
