<?php

$host = 'localhost';
$username = 'jhbewdmy_awt';
$password = 'jhbewdmy_awt';
$database = 'jhbewdmy_awt';


$conn = new mysqli($host, $username, $password, $database);


// Define base URL
define('BASE_URL', 'https://arawebtechnologies.com/');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>