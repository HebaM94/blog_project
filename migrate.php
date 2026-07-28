<?php
$servername = "localhost";
$username = "root";
$password = "root";

try {
  $conn = new PDO("mysql:host=$servername", $username, $password);
  $conn -> setAttribute(PDO:: ATTR_ERRMODE, PDO :: ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection Faild: " . $e->getMessage();
}

try {
    $sql = "CREATE DATABASE IF NOT EXISTS blog";
    $conn->exec($sql);
    $conn->exec("USE blog");
    echo "Database created and sel                                       ected successfully";  
} catch (PDOException $e) {
    echo "Error creating database: " . $e->getMessage();
}

try {
    $sql1 = "CREATE TABLE IF NOT EXISTS users (
        id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(255) NOT NULL,
        password VARCHAR(255) NOT NULL
    )";
    $sql2 = "CREATE TABLE IF NOT EXISTS tasks (
        id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        user_id INT(11) UNSIGNED NOT NULL,
        task VARCHAR(255) NOT NULL,
        status ENUM('pending', 'completed') DEFAULT 'pending',
        FOREIGN KEY (user_id) REFERENCES users(id)
    )";
    $conn->exec($sql1);
    $conn->exec($sql2);
    echo "Tables created successfully";
} catch (PDOException $e) {
    echo "Error creating tables: " . $e->getMessage();
}
