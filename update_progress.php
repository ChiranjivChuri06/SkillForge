<?php
include "connect.php";

$id = $_GET["id"];

$conn->query("
UPDATE user_courses
SET progress = LEAST(progress+10,100),
status = IF(progress+10>=100,'Completed','active')
WHERE id=$id
");
