<?php
session_start();
include "connect.php";

if(!isset($_SESSION["user_id"])){
  echo json_encode(["error"=>"not_logged_in"]);
  exit();
}

$user_id = $_SESSION["user_id"];

/*
Later you can calculate these from database tables.
For now we return sample values.
*/

$response = [
  "timeSpent" => 48,
  "timeLeft" => 22,
  "completion" => 68
];

echo json_encode($response);
