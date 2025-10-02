{
  "product": "Organic Beef",
  "batch": "2025-09-27-BEEF-001",
  "location": "Khentii",
  "timestamp": "2025-09-27 16:51",
  "qr_code": "qrcodes/qr_abc123.png"
}
<?php
require 'config/db.php';
$records = $collection->find([], ['limit' => 10]);
foreach ($records as $doc) {
    echo "<p>{$doc['product']} — {$doc['location']} — {$doc['timestamp']}</p>";
}
?>
