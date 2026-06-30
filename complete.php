<?php
include "connect.php";
$id=$_GET["id"];
$conn->query("UPDATE user_lessons SET completed=1 WHERE id=$id");
header("Location: ".$_SERVER["HTTP_REFERER"]);
