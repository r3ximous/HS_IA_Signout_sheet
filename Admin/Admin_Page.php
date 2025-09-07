<!DOCTYPE html>

<html>
    <link rel="stylesheet" href="Admin_Page.css">
<?php
    include('../DB.php');
?>

<a href = "Admin_Login.php">
        <button class = "button" type="click">Log Out</button>
</a>

<center>

<head>
    <meta charset="utf-8">
    <title>Admin Page</title>
    <h1>Admin Approval page</h1>
</head>


<?php
    #form a table from the Sql database
    $query = "SELECT * FROM TeacherEntries";
    $result = mysqli_query($conn, $query);

     #form an array from the Sql database
     $teachers = array();
     if (mysqli_num_rows($result) > 0) {
         while($row = mysqli_fetch_assoc($result)) {
             $teachers[] = array($row["Tname"],ucfirst($row["reason"]),$row["time_in"],$row["time_out"],$row["phone"]);
         }
     } else {
         echo "0 results";
     }

    #displays the amount of teachers in the array
?>
    <div>
        <h2>Number of teachers waiting: <?php echo count($teachers); ?></h2>
    </div>
    </center>
    
<?php
    #prints the array as a list of just the name of teachers
    echo "<table border='1'>";
    echo "<tr>";
    echo "<th>Teacher</th>";
    echo "</tr>";

    for ($i = 0; $i < count($teachers); $i++) {
        echo "<tr>";
        echo "<td>" . $teachers[$i][0] . "</td>";
        echo "<td>" . "<form action='Admin_Page.php' method='post'>
            <input type='hidden' name='teacher_name' value='" . $teachers[$i][0] . "'>
            <input type='submit' name='select' value='Select'>
            </form>" . "</td>";

    }
    echo "</table>";


    #if the approve button is pressed it prints the selected teacher's information in array
    if(isset($_POST['select'])){
        $name = $_POST['teacher_name'];
        for ($i = 0; $i < count($teachers); $i++) {
            if($teachers[$i][0] == $name){
                echo "<br>";
                echo "<table border='1'>";
                echo "<tr>";
                echo "<th>Teacher Name</th>";
                echo "<th>Reason</th>";
                echo "<th>Time In</th>";
                echo "<th>Time Out</th>";
                echo "<th>Phone</th>";
                echo "</tr>";
                echo "<tr>";
                for ($j = 0; $j < count($teachers[$i]); $j++) {
                    echo "<td>" . $teachers[$i][$j] . "</td>";
                }
                echo "<td>" . "<form action='Admin_Page.php' method='post'>
            <input type='hidden' name='teacher_name' value='" . $teachers[$i][0] . "'>
            <input type='submit' name='approve' value='Approve'>
            </form>" . "</td>";
            echo "<td>" . "<form action='Admin_Page.php' method='post'>
            <input type='hidden' name='teacher_name' value='" . $teachers[$i][0] . "'>
            <input type='submit' name='reject' value='Reject'>
            </form>" . "</td>";
                echo "</tr>";
                echo "</table>";
            }
        }
        
    }

    if(isset($_POST['approve'])){
        $name = $_POST['teacher_name'];
        $query = "DELETE FROM TeacherEntries WHERE Tname = '$name'";
        $result = mysqli_query($conn, $query);
        header("Refresh:0");
    }
?>


</html>