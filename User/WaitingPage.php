<!DOCTYPE html>
<html>
<head>
    <title>Sign Out</title>
    <center>
    <h1>Thank you for submitting the signout form </h1>
    <h2>Please wait until your Sign out is confirmed via sms</h2>
    </center>
    <link rel="stylesheet" href="Sign_outForm.css">
</head>
<?php
    include('../DB.php');
    include('Dubai_Time.php');

   
    $query = "SELECT * FROM TeacherEntries";
    $result = mysqli_query($conn, $query);
 
    $teachers = array();
     if (mysqli_num_rows($result) > 0) {
         while($row = mysqli_fetch_assoc($result)) {
             $teachers[] = array($row["Tname"],ucfirst($row["reason"]),$row["time_in"],$row["time_out"],$row["phone"]);
         }
     } 


    
?>