<?php
$path = __DIR__ . "/phpqrcode/qrlib.php";

if (!file_exists($path)) {
    echo "❌ Файл олдсонгүй: $path\n";
} else {
    echo "✅ Файл олдлоо: $path\n";
    require_once($path);
}
?>
<?php
function __checkFiles() {
    $required = [
        __DIR__ . "/phpqrcode/qrlib.php",
        __DIR__ . "/qrcodes/meatly777.png",
        __DIR__ . "/upload.php",
        __DIR__ . "/writeQRMeta.php"
    ];

    foreach ($required as $file) {
        if (!file_exists($file)) {
            echo "❌ Олдсонгүй: $file\n";
        } else {
            echo "✅ Олдлоо: $file\n";
        }
    }
}
?>
