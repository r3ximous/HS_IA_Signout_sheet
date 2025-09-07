<?php 
    $host = "localhost";
    $username = "root";
    $password = "root";
    $dbname = "Teacher_Sign-Out_Sheet";

    $conn = mysqli_connect($host, $username, $password, $dbname);

    if(!$conn) {
        die("connection failed");

    }
?>