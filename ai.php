<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");

$input = json_decode(file_get_contents("php://input"), true);

$course = $input["course"] ?? "Web Development";
$knowledge = $input["knowledge"] ?? "beginner";
$time = $input["time"] ?? "60";
$speed = $input["speed"] ?? "medium";

$prompt = "
Return ONLY valid JSON.
Do not explain.
Do not add text.
Do not use markdown.
Do not use backticks.

Create a learning roadmap for:
Course: $course
Level: $knowledge
Daily Time: $time minutes
Speed: $speed

Return format:

{
  \"course\": \"$course\",
  \"weeks\": [
    {
      \"title\": \"Week 1\",
      \"lessons\": [
        {
          \"title\": \"Lesson title\",
          \"youtube\": \"https://youtube.com\",
          \"practice\": \"https://practice.com\"
        }
      ]
    }
  ]
}
";

$data = [
  "model" => "llama3",
  "prompt" => $prompt,
  "stream" => false
];

$ch = curl_init("http://localhost:11434/api/generate");

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

$response = curl_exec($ch);

if(curl_errno($ch)){
  echo json_encode(["response"=>null]);
  exit;
}

curl_close($ch);

$result = json_decode($response, true);

echo json_encode([
  "response" => $result["response"]
]);
