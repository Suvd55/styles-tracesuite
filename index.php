/Applications/XAMPP/xamppfiles/htdocs/traceSuite/index.php
require 'phpqrcode/qrlib.php';
$qr_text = "Organic Beef\nKhentii\n-18°C";
$qr_filename = "qrcodes/" . uniqid() . ".png";
QRcode::png($qr_text, $qr_filename);

<?php
echo "<h1>Traceability Dashboard</h1>";
?>

<?php
require 'phpqrcode/qrlib.php';
require 'config/db.php';

// 📦 Бүтээгдэхүүний мэдээлэл
$product = "Organic Beef";
$origin = "Khentii, Mongolia";
$cold_chain = "Transported at -18°C";
$batch = "2025-09-27-BEEF-001";

// 🧬 JSON embed хийх
$qr_data = json_encode([
    "product" => $product,
    "origin" => $origin,
    "cold_chain" => $cold_chain,
    "batch" => $batch,
    "verified_by" => "Meatly 777"
]);

// 📁 QR кодын файл нэр
$qr_filename = "qrcodes/" . uniqid("qr_") . ".png";

// 🧠 QR код үүсгэх
QRcode::png($qr_data, $qr_filename);

// 🗃 MongoDB-д хадгалах
$collection->insertOne([
    "product" => $product,
    "origin" => $origin,
    "cold_chain" => $cold_chain,
    "batch" => $batch,
    "qr_code" => $qr_filename,
    "qr_data" => json_decode($qr_data, true),
    "timestamp" => date("Y-m-d H:i:s")
]);

// 🎨 Layout preview
echo "<!DOCTYPE html><html><head><title>Traceability Dashboard</title>
<link rel='stylesheet' href='assets/style.css'></head><body>";

echo "<h1>📦 Product Traceability</h1>";
echo "<table>
<tr><th>Product</th><th>Origin</th><th>Cold Chain</th><th>Batch</th><th>QR Code</th></tr>
<tr>
<td>$product</td>
<td>$origin</td>
<td>$cold_chain</td>
<td>$batch</td>
<td><img src='$qr_filename' width='120'></td>
</tr>
</table>";

echo "<h2>📄 Embedded JSON</h2>";
echo "<pre>" . htmlspecialchars($qr_data) . "</pre>";

echo "</body></html>";
?>

<link rel="stylesheet" href="assets/style.css">

<h2>📷 Upload Product Image</h2>
<form action="upload.php" method="post" enctype="multipart/form-data">
    <input type="file" name="file" required>
    <input type="submit" value="Upload">
</form>

<h2>🧾 MongoDB Record</h2>
<pre>
<?php
$latest = $collection->findOne([], ['sort' => ['timestamp' => -1]]);
echo json_encode($latest, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>
</pre>

require 'vendor/autoload.php'; // Firebase JWT library

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

$payload = [
    "product" => $product,
    "batch" => $batch,
    "location" => $location,
    "timestamp" => $timestamp,
    "verified_by" => "Meatly 777"
];

$secret_key = "meatly_secret_777";
$jwt = JWT::encode($payload, $secret_key, 'HS256');

// QR кодын текст нь JWT token болно
$qr_filename = "qrcodes/" . uniqid("qr_") . ".png";
QRcode::png($jwt, $qr_filename);

$lang = $_GET['lang'] ?? 'mn';

$labels = [
    'mn' => ['Product' => 'Бүтээгдэхүүн', 'Batch' => 'Цуврал', 'Location' => 'Байршил', 'Timestamp' => 'Цаг'],
    'en' => ['Product' => 'Product', 'Batch' => 'Batch', 'Location' => 'Location', 'Timestamp' => 'Timestamp']
];

$L = $labels[$lang];

<tr>
  <th><?= $L['Product'] ?></th>
  <th><?= $L['Batch'] ?></th>
  <th><?= $L['Location'] ?></th>
  <th><?= $L['Timestamp'] ?></th>
</tr>
include "qrphpcode/qrlib.php";
QRcode::png("Meatly 777", "qrcodes/test.png");

require_once(__DIR__ . "/checkQR.php");
__checkFiles();


