<?php

$servername = "localhost";
$dbUser = "hyatt_admin_db";
$dbPass = "yh%}7tj?5V&_";
$dbname = "Hyatt_event";


try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $dbUser, $dbPass);
    // set the PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->exec('SET NAMES utf8');
    // echo "Connected successfully"; 
    }
catch(PDOException $e)
    {
    echo "Database Connection failed: " . $e->getMessage();
    }


?>