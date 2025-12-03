<?php

$host      = "localhost";
$user      = "root";
$password  = "";
$database  = "authentication";
$tableName = "users";

// Create connection
$conn = new mysqli($host, $user, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// create database if not exist
$createDatabaseSQL = "CREATE DATABASE IF NOT EXISTS `$database`";
if ($conn->query($createDatabaseSQL) !== TRUE) {
    echo "Error creating database: " . $conn->error;
} else {
    $conn->close(); // Close the connection after creating the database
    $conn = new mysqli($host, $user, $password, $database); // Reopen the connection with the database
}

// Define the CREATE TABLE SQL
$createTableSQL = "CREATE TABLE IF NOT EXISTS `$tableName` (
            `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            `first_name` VARCHAR(50) NOT NULL,
            `last_name` VARCHAR(50) NOT NULL,
            `email` VARCHAR(100) NOT NULL UNIQUE,
            `password` VARCHAR(255) NOT NULL,
            `role` VARCHAR(50) NOT NULL DEFAULT 'user',
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";

// Execute the creation query
if ($conn->query($createTableSQL) !== TRUE) {
    echo "Error creating table: " . $conn->error;
}
