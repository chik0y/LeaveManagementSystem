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
    $errors = [];

    if (empty($user_input)) {
        $errors[] = "Please enter your username.";
    }
    if (empty($password)) {
        $errors[] = "Please enter your password.";
    }
    if (empty($errors)) {
        $username = sanitize($user_input);

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM `tbl_personnel` WHERE username =:user");
        $stmt->execute(['user'=>$username]);
        $user_res = $stmt->fetchColumn();

        if (empty($user_res)) {
            $errors[] = "No user found.";
        }

        if (!empty($user_res)) {

            $stmt = $pdo->prepare("SELECT * FROM `tbl_personnel` WHERE username =:user");
            $stmt->execute(['user'=>$username]);
            $user_res = $stmt->fetch(PDO::FETCH_ASSOC);

            $hashedpass = $user_res['password'];

            if (password_verify($password, $hashedpass)) {
            
            $_SESSION['UserLogin'] = $user_res['username'];
            $_SESSION['Role'] = $user_res['role'];

            header("Location: dashboard.php?ID=".$user_res['id']);

            } else {
                $errors[] = "Incorect username or password.";
            }

        }

    }

}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="wrapper">

<div>
    <div style="text-align: center; margin-top: 5%;">
        <h1>Leave <br>Management <br>System</h1>
    </div>

    

    <div style="text-align: center;  margin-top: 3%;">
        <?php     
        $errors[] = '';
        foreach ($errors as $error) { ?>
            <?php echo '<h3 style="color: red;">'.$error.'</h3><br>';?>
        <?php } ?>

        <form action="" method="post" id="login-form">
        <label>Username</label><br>
        <input type="text" name="username" class="input-field"><br>
        <label>Password</label><br>
        <input type="password" name="password" class="input-field"><br>
        <input type="submit" name="login" class="button" style="margin-top: 10px;">
    </form>

    </div>

    

</div>
    
</div>

    
    
</body>
</html>