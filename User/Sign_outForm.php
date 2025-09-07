<!DOCTYPE html>

<style>
    body{
        background-color: olivedrab;
        font-family: sans-serif
    }
    .h1{
        text-align: center;
        font-family: sans-serif;
        font-size: 50px;
        color: #000000;
    }
    .h2{
        text-align: center;
        font-family: sans-serif;
        font-size: 30px;
        color: #000000;
    }
    .form{
        width:400px;
        height: 100%;
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0 0 10px 0 rgba(0,0,0,0.2);
        padding: 20px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        background-color: darkolivegreen;
    }
    .form input{
        width: 150px;
        height: 20px;
        border: 1px solid #ccc;
        border-radius: 5px;
        padding: 0 10px;
        background-color: olivedrab;
        align-items: center;
    }
    .form input[type="time"]{
        display: inline-block;
        width: 15%;
    }
    .form input[type="submit"]{
        width: 100px;
        height: 40px;
        background-color: #000;
        color: #fff;
        border: 1px solid #000;
        border-radius: 5px;
        cursor: pointer;
    }
    .form input[type="submit"]:hover{
        background-color: #fff;
        color: #000;
        border: 1px solid #000;
    }

</style>

<html>
<head>

    <a href = "../Main_Menu.html">
        <button class = "button" type="click">Back</button>
    </a>

    <meta charset="utf-8">
    <title>Teacher Sign-Out form</title>
    <link rel="stylesheet" href="Sign_out.css">
</head>
<body>
    
    <?php include 'Dubai_Time.php'; ?>
    
    <center>       

    <h1>Teacher Sign-Out Form</h1>

    <h2>Make sure you fill out all the details </h2>
    <br>
    
    <div class="form"><form action="Sign_outForm.php" method="post">
                    
            <label for="fname">First Name:</label>
            <input type="text" name="fname" id="fname" required>
            <br><br>
            <label for="lname">Last Name:</label>
            <input type="text" name="lname" id="lname" required>
            <br><br>

            <label for="reason">Reason:</label>
            <select name="reason" id="reason" required>
                <option value="End Shift">End Shift</option>
                <option value="Personal Emergency">Personal Emergency</option>
                <option value="Personal Excuse">Personal Excuse</option>
                <option value="Sick Leave">Sick Leave</option>
                <option value="School Trip">School Trip</option>
                <option value="Other">Other</option> 
            </select>
            <br><br>
  
            <label for="time">Time In:</label>
            <input type="time" name="time_in" id="time_in" required>
            <label for="time">Time Out:</label>
            <input type = "time" name = "time_out" id = "time_out" 
            value = "<?= date ("h:i", $date->format('U')); ?>" required>
            <br><br> 

            <label for="phone">Phone:</label>
            <input type="tel" name="phone" id="phone" maxlength=10  required>
            <br><br>

            <input type="submit" value="Submit" name ="Submit" >
        </form>
    </div>
</body>
</html>

<?php
    include('../DB.php');

    if(isset($_POST['Submit'])){
        
        $name = $_POST['fname'] . " " . $_POST['lname'];
        $reason = $_POST['reason'];
        $time_in = $_POST['time_in'].":00";
        $time_out = $_POST['time_out'].":00";
        $phone = $_POST['phone'];
    
        if($time_out < $time_in || $time_out == $time_in){
            echo "Adjust time-out (don't forget to check time before submission ". mysqli_error($conn);
        }else{
            $query = "INSERT INTO TeacherEntries (Tname, reason, time_in, time_out, phone)  VALUES ('$name', '$reason', '$time_in', '$time_out', '$phone')";

            if(mysqli_query($conn, $query)){
                header("Location: WaitingPage.php");
            }
            else{
                echo "Error: ". mysqli_error($conn);
            }
        }
    }
    
    # Close connection
    mysqli_close($conn);

?>
