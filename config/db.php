/Applications/XAMPP/xamppfiles/htdocs/traceSuite/config/db.php

$client = new MongoDB\Client("mongodb://mongo:27017");
$collection = $client->traceSuite->products;
