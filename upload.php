/Applications/XAMPP/xamppfiles/htdocs/traceSuite/upload.php

<?php
$allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
if (in_array($_FILES["file"]["type"], $allowed_types)) {
    $filename = uniqid() . "_" . basename($_FILES["file"]["name"]);
    $upload_dir = "uploads/";
    $file = $upload_dir . $filename;
    move_uploaded_file($_FILES["file"]["tmp_name"], $file);
    echo "<h2>✅ Image Uploaded</h2>";
    echo "<img src='$file' width='200'>";
} else {
    echo "❌ Invalid file type.";
}
?>

<?php
// QR кодын файл
$filePath = __DIR__ . "/qrcodes/meatly777.png";
$fileName = "meatly777.png";

// Firebase Storage upload endpoint
$firebaseUrl = "https://firebasestorage.googleapis.com/v0/b/meatly777.appspot.com/o?name=$fileName";

// Access token (Service Account эсвэл Firebase Auth-аар авсан)
$accessToken = "YOUR_FIREBASE_ACCESS_TOKEN";

// Файл унших
$fileData = file_get_contents($filePath);

// cURL ашиглан upload хийх
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $firebaseUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $accessToken",
    "Content-Type: image/png"
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, $fileData);

// Хариу авах
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// Үр дүн
if ($httpCode === 200) {
    echo "✅ Firebase upload амжилттай: $fileName";
} else {
    echo "❌ Upload амжилтгүй: $httpCode\n$response";
}
?>
<?php
$filePath = __DIR__ . "/qrcodes/meatly777.png";
$fileName = "meatly777.png";
$firebaseUrl = "https://firebasestorage.googleapis.com/v0/b/meatly777.appspot.com/o?name=$fileName";
$accessToken = "YOUR_FIREBASE_ACCESS_TOKEN"; // ← энд токеноо оруулна

$fileData = file_get_contents($filePath);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $firebaseUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $accessToken",
    "Content-Type: image/png"
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, $fileData);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode === 200) {
    echo "✅ Firebase upload амжилттай: $fileName";
} else {
    echo "❌ Upload алдаа: $httpCode\n$response";
}
?>
