<?php
session_start();   
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registar</title>
</head>
    <?php 
        if(isset($_POST["submit"])) {
        $_SESSION['fullname'] = $_POST['fullname'];
        $_SESSION['age'] = $_POST['age'];  
        $_SESSION['sex'] = $_POST['sex'];
        $_SESSION['citizenship'] = $_POST['citizenship'];
        $_SESSION['GradeLevel'] = $_POST['GradeLevel'];
        $_SESSION['email'] = $_POST['email'];
        $_SESSION['password'] = $_POST['password'];
        }
    ?>

<body>

    <center>



    <h1>REGISTER</h1>
    <br>
    <form method="post">
        <input type="text" name="fullname" placeholder="Enter your Full Name:">
        <input type="number" name="age" placeholder="Enter your Age:">

        <br>
        <br>

        <input type="radio" name="sex" value="male" id="Male"><label for="Male">male</label>
        <input type="radio" name="sex" value="female" id="Female"><label for="Female">female</label>

        
        <select name="citizenship">
            <option value="">Citizenship</option>          
            <option value="Filipino">Filipino</option>
            <option value="American">American</option>
            <option value="British">British</option>
            <option value="Indian">Indian</option>
            <option value="Chinese">Chinese</option>
            <option value="Japanese">Japanese</option>
            <option value="Turkish">Turkish</option>
            <option value="Canadian">Canadian</option>
            <option value="African">African</option>
        </select>

        <select name="GradeLevel">
            <option value="Eleven">Grade 11</option>
            <option value="Twelve">Grade 12</option>
            <option value="College">College</option>
        </select>   

        <br>
        <br>
        
        <input type="email" name="email" placeholder="Enter your Email:">
        <input type="password" name="password" placeholder="Enter your Password:" maxlength="50">

        <br>
        <br>
        
        <input type="submit" name="submit">
        </form>


        <hr>
        
        <?php
         if(isset($_POST["login-submit"])) {
            $login_email = $_POST['login-email'];
            $login_password = $_POST['login-password'];

            $stored_email = $_SESSION['email'];
            $stored_password = $_SESSION['password'];

            if($login_email === $stored_email && $login_password === $stored_password) {
            $remarks = "Login Successful!";
            
             } else {
                $remarks = "Login Failed!";
             }
         }
        
        ?>
cx 
        <h1>Login</h1>
        <br>
        <form method="post" action          >
            <input type="email" name="login-email" placeholder="Enter your Email:">
            <input type="password" name="login-password" placeholder="Enter your Password:">
            <input type="submit" name="login-submit" >



        </form>
        <br>
        <br>

        <h2>
            <?php 
            if(isset($remarks)) {
                echo $remarks;
            }
            ?>
        </h2>

        </center>


</body>
</html>