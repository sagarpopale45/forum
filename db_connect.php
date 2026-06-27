<?php

 $servername = "localhost";
 $username = "root";
 $password = "";
 $database = "weDiscuss";
 

 $conn = mysqli_connect($servername, $username, $password, $database);

if(!$conn){
    die ("Connection Failed to Connect Databse Due to".mysqli_connect_error());
}

?>