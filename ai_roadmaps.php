<?php
header("Content-Type: application/json");

$apiKey = "PASTE_YOUR_OPENAI_API_KEY_HERE";

$input = file_get_contents("php://input");
$data = json_decode($input,true);

$course = $data["course"];
$knowledge = $data["knowledge"];
$time = $data["time"];
$speed = $data["speed"];

$prompt = "
You are an expert tutor.

Create a personalized learning roadmap.

Course: $course
Current knowledge: $knowledge
Daily time available: $time minutes
Learning speed: $speed

Return:
Week-wise roadmap
Each week:
- Topics
- Difficulty (Beginner/Medium/Hard)
- YouTube search keywords
- Free documentation resources
";

$payload = [
  "model" => "gpt-4.1-mini",
  "messages" => [
    ["role"=>"user","content"=>$prompt]
  ]
];

$ch = curl_init("https://api.openai.com/v1/chat/completions");

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);

curl_setopt($ch, CURLOPT_HTTPHEADER, [
  "Content-Type: application/json",
  "Authorization: Bearer $apiKey"
]);

curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

$response = curl_exec($ch);
curl_close($ch);

echo $response;
