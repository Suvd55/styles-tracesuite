<?php
require_once('phpqrcode/qrlib.php');

$qrText = "https://meatly.mn/trace?id=meatly777";
$qrPath = "qrcodes/meatly777.png";

QRcode::png($qrText, $qrPath, QR_ECLEVEL_H, 6);
echo "✅ QR код үүсгэгдлээ: $qrPath";
?>

require_once('phpqrcode/qrlib.php');

require_once(__DIR__ . '/phpqrcode/qrlib.php');

<?php
require_once(__DIR__ . '/phpqrcode/qrlib.php');

$qrText = "https://meatly.mn/trace?id=meatly777";
$qrPath = __DIR__ . "/qrcodes/meatly777.png";

QRcode::png($qrText, $qrPath, QR_ECLEVEL_H, 6);
echo "✅ QR код үүсгэгдлээ: $qrPath";
?>
require_once(__DIR__ . '/phpqrcode/qrlib.php');
QRcode::png("https://meatly.mn/trace?id=meatly777", __DIR__ . "/qrcodes/meatly777.png");

<?php
require_once(__DIR__ . '/phpqrcode/qrlib.php');

// QR кодын текст
$qrText = "https://meatly.mn/trace?id=meatly777";

// Зургийн хадгалах зам
$qrPath = __DIR__ . "/qrcodes/meatly777.png";

// QR үүсгэх
QRcode::png($qrText, $qrPath, QR_ECLEVEL_H, 6);

// Амжилттай бол мессеж
echo "✅ QR код үүсгэгдлээ: $qrPath";
?>
require_once(__DIR__ . '/phpqrcode/qrlib.php');
QRcode::png("https://meatly.mn/trace?id=meatly777", __DIR__ . "/qrcodes/meatly777.png");

require_once(__DIR__ . '/phpqrcode/qrlib.php');

<?php
$path = __DIR__ . "/phpqrcode/qrlib.php";

if (!file_exists($path)) {
    echo "❌ Файл олдсонгүй: $path\n";
} else {
    echo "✅ Файл олдлоо: $path\n";
    require_once($path);
}
?>





