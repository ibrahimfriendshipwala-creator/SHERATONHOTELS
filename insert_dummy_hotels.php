<?php
require 'database.php';

$hotels = [
  ['Sunset Inn', 'Karachi', 8200],
  ['Grand Vista', 'Lahore', 12000],
  ['Skyline Suites', 'Islamabad', 10000]
];

foreach ($hotels as $hotel) {
  $stmt = $pdo->prepare("INSERT INTO hotels (name, location, price) VALUES (?, ?, ?)");
  $stmt->execute([$hotel[0], $hotel[1], $hotel[2]]);
}

echo "Dummy hotels inserted.";
?>
