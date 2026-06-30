<?php
include "ai_roadmaps.php";

$skill = $_POST['skill'];

if (!isset($roadmaps[$skill])) {
  die("Skill not supported");
}

$data = $roadmaps[$skill];
<h2>AI Learning Roadmap</h2>

<h3>Step-by-Step Plan</h3>
<ol>
<?php foreach ($data['steps'] as $step): ?>
  <li><?php echo $step; ?></li>
<?php endforeach; ?>
</ol>

<h3>Recommended Resources</h3>
<ul>
<?php foreach ($data['resources'] as $res): ?>
  <li><?php echo $res; ?></li>
<?php endforeach; ?>
</ul>
