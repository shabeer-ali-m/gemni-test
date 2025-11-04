<?php

require 'vendor/autoload.php';

// --- Configuration ---
$apiKey = 'AIzaSyAoRxkgaK-ay72mvnahx7qxlRRZ5TbCAgA';

use GeminiAPI\Client;
use GeminiAPI\Enums\MimeType;
use GeminiAPI\Resources\ModelName;
use GeminiAPI\Resources\Parts\ImagePart;
use GeminiAPI\Resources\Parts\TextPart;

$client = new Client($apiKey);
$response = $client->generativeModel('gemini-2.5-flash-lite')->generateContent(
    new TextPart('From the image please get Patient name,age,medications return as json'),
    new ImagePart(
        MimeType::IMAGE_JPEG,
        base64_encode(file_get_contents('img.jpeg')),
    ),
);

print $response->text();