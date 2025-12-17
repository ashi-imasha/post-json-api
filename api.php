<?php
// Tell browser we return JSON
header("Content-Type: application/json");
// Read JSON data sent from Postman
$input = file_get_contents('php://input');
$data = json_decode($input, true); // Convert JSON to PHP array
// Simple function to reply
function sendResponse($status, $message, $extra = []) {
$response = [
"status" => $status,
"message" => $message,
"timestamp" => date("Y-m-d H:i:s")
];
// Add any extra data
foreach ($extra as $key => $value) {
$response[$key] = $value;
}
echo json_encode($response, JSON_PRETTY_PRINT);
}
// Check if data was received
if ($data === null) {
// No JSON or invalid
sendResponse("error", "Invalid JSON data received");
} elseif (isset($data['name'])) {
// Got name greet!
$name = $data['name'];
sendResponse("success", "Hello $name! Your data was received!", [
"your_name" => $name,
"greeting" => "Welcome to my API, $name!"
]);
} else {
// No name sent
sendResponse("error", "Please send your name in JSON", [
"example" => ["name" => "Ashini"]
]);
}
?>