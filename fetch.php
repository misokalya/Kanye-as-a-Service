<?php

header("Content-Type: application/json");

$apiUrl = "https://api.kanye.rest/";

$response = file_get_contents($apiUrl);

if ($response === FALSE) {
    echo json_encode(["error" => "Failed to fetch API data"]);
    exit;
}

echo $response;
