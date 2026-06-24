<?php

include_once("connection/connection.php");
include("helpers/helpers.php");
session_start();
// session();

if (!empty($_SESSION['UserLogin'])) {
    unset($_SESSION['UserLogin']);
    unset($_SESSION['Role']);
    redirect_to("index.php");
}

$pdo = connection();

if (isset($_POST['login'])) {

    $user_input = $_POST['username'];
    $password = $_POST['password'];

    if (!empty($user_input)) {
        $username = sanitize($user_input);
        
        if (!empty($password)) {
           
            $stmt = $pdo->prepare("SELECT * FROM `tbl_personnel` WHERE username =:user");
            $stmt->execute(['user'=>$username]);
            $user_res = $stmt->fetch(PDO::FETCH_ASSOC);

        
            if ($username == $user_res['username'] && $password == $user_res['password']) {
                
                $_SESSION['UserLogin'] = $user_res['username'];
                $_SESSION['Role'] = $user_res['role'];

                header("Location: dashboard.php?ID=".$user_res['id']);

            } else {
                echo "Incorect username or password.";
            }

        } else {
            echo "Please enter your password.";
        }
    } else {
        echo "Please enter your username.";
    }

}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Management System</title>
</head>
<body>
    <h1>Login</h1>

    <form action="" method="post">
        <label>Username</label><br>
        <input type="text" name="username"><br>
        <label>Password</label><br>
        <input type="password" name="password"><br>
        <input type="submit" name="login">
    </form>
    
</body>
</html>