<?php
$host = "localhost";
$dbname = "testdb";
$username = "root";
$password = "root";
$port = "3306";

try{
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;port=$port",$username,$password);
    echo "Database is connected.";
} catch(PDOException $e){
    dir("Database Error: ".$e->getMessage());
}
?>