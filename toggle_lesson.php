<?php
session_start();
include "connect.php";

$id = intval($_GET["id"]);

$stmt = $conn->prepare(
  "UPDATE user_lessons
   SET completed = IF(completed=1,0,1)
   WHERE id=?"
);

$stmt->bind_param("i",$id);
$stmt->execute();

header("Location: ".$_SERVER["HTTP_REFERER"]);
exit();
