<?php
    $hostname="localhost:3307";
    $username="root";
    $password="";
    $database="crud";

    $conn=mysqli_connect($hostname,$username,$password,$database);
    if(!$conn){
        die ("something went wrong");
    }

    
?>