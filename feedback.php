<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET');
header('Access-Control-Allow-Headers: Content-Type');

$feedbackFile = 'feedback.json';

if (!file_exists($feedbackFile)) {
    file_put_contents($feedbackFile, json_encode([]));
}

$feedbackList = json_decode(file_get_contents($feedbackFile), true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $newFeedback = [
        'id' => time(),
        'title' => $input['title'] ?? '',
        'message' => $input['message'] ?? '',
        'timestamp' => $input['timestamp'] ?? ''
    ];
    $feedbackList[] = $newFeedback;
    file_put_contents($feedbackFile, json_encode($feedbackList));
    echo json_encode($newFeedback);
    exit;
}

echo json_encode($feedbackList);
