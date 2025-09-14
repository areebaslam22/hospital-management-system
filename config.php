<?php

$servername = "localhost";
$username = "root"; 
$password = "";      
$database = "hospital";  


$conn = new mysqli($servername, $username, $password, $database);

if ($conn) {
   
   echo "i am connected";
}
else {

    echo "not connected";
}
?>