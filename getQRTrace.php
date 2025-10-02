<?php
$qrId = $_GET['id'] ?? null;
if (!$qrId) {
    http_response_code(400);
    echo json_encode(["error" => "QR ID not provided"]);
    exit;
}

$projectId = "meatly777";
$accessToken = "YOUR_FIREBASE_ACCESS_TOKEN"; // ← энд токеноо оруулна

$url = "https://firestore.googleapis.com/v1/projects/$projectId/databases/(default)/documents/qr_metadata/$qrId";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $accessToken"
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

header('Content-Type: application/json');
echo $response;
?>
