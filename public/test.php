<?php
try {
    $pdo = new PDO("mysql:host=localhost;port=3306;dbname=internet_cable_provider", "root", "");
    echo "Connected!";
} catch (Exception $e) {
    echo $e->getMessage();
}