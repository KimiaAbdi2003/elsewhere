<?php
session_start();

// Only logged-in users can save trips
if (!isset($_SESSION["user_id"])) {
    http_response_code(401);
    echo json_encode(["success" => false, "message" => "Please log in first."]);
    exit;
}

// Tell the browser that we will send JSON data
header("Content-Type: application/json");


// Get the trip details sent by the website
$tripName = trim($_POST["trip_name"] ?? "");
$destination = trim($_POST["destination"] ?? "");
$startDate = trim($_POST["start_date"] ?? "");

// Check that all fields have been filled in
if ($tripName === "" || $destination === "" || $startDate === "") {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Please fill in all fields."
    ]);
    exit;
}

// Check that the date is valid
$date = DateTime::createFromFormat("Y-m-d", $startDate);

if (!$date || $date->format("Y-m-d") !== $startDate) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Please enter a valid date."
    ]);
    exit;
}


// Find the trips.json file outside the public project folder
$filePath = dirname(__DIR__) . "/elsewhere-data/trips.json";

// Read the existing trips
$trips = [];

if (file_exists($filePath)) {
    $savedData = file_get_contents($filePath);
    $trips = json_decode($savedData, true);

    if (!is_array($trips)) {
        $trips = [];
    }
}

// Create the new trip
$newTrip = [
    "id" => uniqid(),
    "user_id" => $_SESSION["user_id"],
    "trip_name" => $tripName,
    "destination" => $destination,
    "start_date" => $startDate
];

// Add the new trip to the list
$trips[] = $newTrip;

// Save all trips back into the JSON file
$result = file_put_contents(
    $filePath,
    json_encode($trips, JSON_PRETTY_PRINT),
    LOCK_EX
);

// Tell the website whether saving worked
if ($result === false) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Could not save your trip."
    ]);
    exit;
}

echo json_encode([
    "success" => true,
    "message" => "Your trip was saved successfully!",
    "trip" => $newTrip
]);
