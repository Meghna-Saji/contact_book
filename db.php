<?php
$host = '127.0.0.1';
$user = 'root';            // your MySQL username
$pass = '123456';   // the same password you use in MySQL Command Line Client
$dbname = 'contact_book';
$port = 3306;              // MySQL default port

$conn = new mysqli($host, $user, $pass, $dbname, $port);

if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

echo "✅ Connected successfully to MySQL!";
?>
