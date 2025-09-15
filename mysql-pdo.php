<?php

$host='localhost';
$username='root';
$password=null;

try{
    $conn = new PDO("mysql:host=$host; dbname=website", $username, $password);
    $conn-> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connected successfully";
} catch(PDOException $e){
    echo "Connection failed: " . $e->getMessage();
}

echo "<br>";
$result = $conn->query("show tables");
while($row = $result->fetch(PDO::FETCH_NUM)){
    echo "<pre>";
    print_r($row);
    echo "</pre>";
}
?>