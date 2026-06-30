<?php
header("Content-Type: application/json");

$input = json_decode(file_get_contents("php://input"), true);

$course = $input["course"];
$knowledge = $input["knowledge"];
$time = $input["time"];
$speed = $input["speed"];

$prompt = "Create a structured learning roadmap.

Course: $course
Level: $knowledge
Daily Time: $time
Learning Speed: $speed

Give weekly plan with bullet points.";

$data = [
  "model" => "llama3",
  "prompt" => $prompt,
  "stream" => false
];

$ch = curl_init("http://localhost:11434/api/generate");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
  "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

$response = curl_exec($ch);
curl_close($ch);

echo $response;
?>
