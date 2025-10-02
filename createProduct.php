<?php
$projectId = "meatly777";
$collection = "products";
$documentId = "001";
$accessToken = "YOUR_FIREBASE_ACCESS_TOKEN";

$payload = [
  "fields" => [
    "qr_id" => ["stringValue" => "meatly777-001"],
    "product_name" => ["stringValue" => "Organic Beef Ribeye"],
    "batch_code" => ["stringValue" => "BATCH-2025-10-02"],
    "origin" => ["stringValue" => "Хөх Сүээ ХХК, Дарь-Эх 2-777"],
    "farm_location" => ["stringValue" => "Баянзүрх дүүрэг, Улаанбаатар"],
    "processing_date" => ["timestampValue" => "2025-10-02T08:00:00Z"],
    "expiry_date" => ["timestampValue" => "2025-11-02T08:00:00Z"],
    "certifications" => ["arrayValue" => ["values" => [
      ["stringValue" => "Organic Certified"],
      ["stringValue" => "Cold Chain Verified"],
      ["stringValue" => "QR Traceable"]
    ]]],
    "image_url" => ["stringValue" => "https://firebasestorage.googleapis.com/v0/b/meatly777.appspot.com/o/products%2F001.png?alt=media"],
    "qr_scan_count" => ["integerValue" => 0],
    "last_scan" => ["timestampValue" => null],
    "interaction_log" => ["mapValue" => ["fields" => [
      "first_scan" => ["timestampValue" => null],
      "last_location" => ["stringValue" => ""],
      "feedback" => ["arrayValue" => ["values" => []]]
    ]]],
    "export_ready" => ["booleanValue" => true]
  ]
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://firestore.googleapis.com/v1/projects/$projectId/databases/(default)/documents/$collection/$documentId");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PATCH");
curl_setopt($ch, CURLOPT_HTTPHEADER, [
  "Authorization: Bearer $accessToken",
  "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode === 200) {
  echo "✅ products/001 metadata амжилттай үүсгэгдлээ";
} else {
  echo "❌ Алдаа: $httpCode\n$response";
}
?>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $productId = $_POST["product_id"];
  $productName = $_POST["product_name"];
  $origin = $_POST["origin"];
  $certifications = explode(",", $_POST["certifications"]);
  $processingDate = $_POST["processing_date"];
  $expiryDate = $_POST["expiry_date"];

  $payload = json_encode([
    "fields" => [
      "product_name" => ["stringValue" => $productName],
      "origin" => ["stringValue" => $origin],
      "certifications" => ["arrayValue" => ["values" => array_map(fn($c) => ["stringValue" => trim($c)], $certifications)]],
      "processing_date" => ["timestampValue" => $processingDate . "T00:00:00Z"],
      "expiry_date" => ["timestampValue" => $expiryDate . "T00:00:00Z"],
      "export_ready" => ["booleanValue" => true]
    ]
  ]);

  $ch = curl_init("https://firestore.googleapis.com/v1/projects/YOUR_PROJECT_ID/databases/(default)/documents/Products/$productId");
  curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PATCH");
  curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
  curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer YOUR_ACCESS_TOKEN"
  ]);
  curl_exec($ch);
  curl_close($ch);

  echo "<p class='success'>Бүтээгдэхүүн амжилттай бүртгэгдлээ: $productId</p>";
}
?>
