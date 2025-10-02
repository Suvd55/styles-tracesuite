<?php
echo "Meatly 777 — QR trace dashboard is running!";
?>
<!DOCTYPE html>
<html lang="mn">
<head>
  <meta charset="UTF-8">
  <title>Meatly 777 — QR Trace Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1>QR гарал үүслийн баталгаажуулалт</h1>
    <input type="text" id="qrInput" placeholder="QR ID оруулна уу (e.g. meatly777-777001)">
    <button onclick="fetchTrace()">Хайх</button>
    <div id="result"></div>
  </div>
  <script src="script.js"></script>
</body>
</html>
