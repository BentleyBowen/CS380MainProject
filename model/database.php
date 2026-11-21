<?php
//Get the database for usage
$dsn = 'mysql:host=localhost;dbname=netflixdatabase';
$username = 'root';
$password = '';
try {
    $db = new PDO($dsn, $username, $password);
} catch (Exception $e) {
    alert("Error connecting with database, please reload page");
}



