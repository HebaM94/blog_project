<?php

$servername = "localhost";
$username = "root";
$password = "root";
$dbname = "blog";

try {
  $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
  // set the PDO error mode to exception
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);  // if anything goes wrong with the database, throw an error so I can see it.
  // setAttribute( GO INSDE CLASS AND LOOK FOR SETTING NAME , GO INSIDE CLASS AND DEFINE SETTING VALUE )
} catch(PDOException $e) {
  echo "Connection failed: " . $e->getMessage();
}

