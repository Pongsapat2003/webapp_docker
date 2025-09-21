<?php
$host = "db";
$user = "user";
$pass = "userpass";
$dbname = "tickets";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Seed data
$sql = file_get_contents(__DIR__ . "/seed.sql");
$conn->multi_query($sql);
while($conn->next_result()) {}
?>
