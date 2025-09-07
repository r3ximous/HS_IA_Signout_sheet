<!DOCTYPE html>
<html>

<style>::after, ::before {
    box-sizing: border-box;
    } 
    .container{
        width: 100%;
        height: 100%;
        background-color: #fff;;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .h1{
        text-align: center;
        font-size: 50px;
        font-weight: 700;
        font-family: 'Roboto', sans-serif;
        color: #000000;
    }
    .form{
        width: 40%;
        height: 300px;
        font-family: 'Roboto', sans-serif;
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0 0 10px 0 rgba(0,0,0,0.2);
        padding: 20px;
        display: flex;
        flex-direction: column;
        justify-content: space-around;
        align-items: center;
    }
    .form label{
        align-items: center;
        color: #000;
    }
    .form input{
        width: 100%;
        height: 30px;
        border: 1px solid #ccc;
        border-radius: 5px;
        padding: 0 10px;
    }
    .form input[type="submit"]{
        width: 100%;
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

<head>
<a href = "../Main_Menu.html">
    <button class = "button" type="click">Back</button>
</a>
    <meta charset="utf-8">
    <title>Admin Login</title>
    
</head>

    <body>
    <div class="container">
        <div class="form">
        <h1>Admin Login</h1>
            <form action="Admin_Login.php" method="post">
                <label for="username">Username:</label>
                <input type="text" name="username" id="username" required>
                <br> <br>
                
                <label for="password">Password:</label>
                <input type="password" name="password" id="password" required>
                
                <br><br>

                <input type="submit" value="Submit" name ="Submit" >
            </form>
        </div>
    </div>
    </body>
    
    <?php
    include '../DB.php';

    $query = "SELECT * FROM Admin Accounts";
    $result = mysqli_query($conn, $query);

    $Ause = "root";
    $Apass = "root";

    $admin = array();

    if (mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) {
            $admin[] = array($row["Username"],$row["Password"]);
        }
    }

    if(isset($_POST['Submit'])){
        $username = $_POST['username'];
        $password = $_POST['password'];
        
        if($username == $Ause && $password == $Apass){
            header("Location: Admin_Page.php");
        }
        else{
            echo "<div><center><font color='red'>Incorrect username or password</font></center></div>";
        }
    }

    ?>
</html>
