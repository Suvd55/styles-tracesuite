<?php
$projectId = "meatly777";
$collection = "qr_metadata";
$documentId = "meatly777";
$accessToken = "YOUR_FIREBASE_ACCESS_TOKEN"; // ← энд токеноо оруулна

$metadata = [
    "qr_id" => ["stringValue" => "meatly777"],
    "origin" => ["stringValue" => "Хөх Сүү ХХК"],
    "timestamp" => ["timestampValue" => date("c")],
    "image_url" => ["stringValue" => "https://firebasestorage.googleapis.com/v0/b/meatly777.appspot.com/o/meatly777.png?alt=media"]
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://firestore.googleapis.com/v1/projects/$projectId/databases/(default)/documents/$collection/$documentId");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PATCH");
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $accessToken",
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(["fields" => $metadata]));

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode === 200) {
    echo "✅ Metadata бичигдлээ: $documentId";
} else {
    echo "❌ Metadata алдаа: $httpCode\n$response";
}
?>

