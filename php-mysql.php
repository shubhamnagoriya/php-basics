<?php

$host="localhost";
$username="root";
$password=null;
$database="website";

$conn= new mysqli($host, $username, $password, $database);
if($conn->connect_error){
    die("Connection failed: ".$conn->connect_error);
} else {
    echo "Connected successfully";
}

echo "<br>";
$userdata=$conn->query("show tables")->fetch_all();
echo "<pre>";
print_r($userdata);
echo "</pre>";

?>