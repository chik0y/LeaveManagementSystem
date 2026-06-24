<?php


include_once("connection/connection.php");
include("helpers/helpers.php");
session_start();

if (empty($_SESSION['UserLogin'])) {
    redirect_to("index.php");
}

$pdo = connection();

$_SESSION['UserLogin'];

$id = $_GET['ID'];

echo "Welcome ".$_SESSION['Role']."<br>";

if (isset($_POST['add'])) {

    $rank_input = $_POST['rank'];
    $name_input = $_POST['name'];
    $midname_input = $_POST['middle_name'];
    $lastname_input = $_POST['lastname'];
    $username_input = $_POST['username'];
    $password_input = $_POST['password'];
    $role_input = $_POST['role'];

    $new_rank = sanitize($rank_input);
    $new_name = sanitize($name_input);
    $new_midname = sanitize($midname_input);
    $new_lastname = sanitize($lastname_input);
    $new_username = sanitize($username_input);
    $new_role = sanitize($role_input);
    $errors = [];

    if (empty($new_rank)) {
        $errors[] = "Please enter your Rank.";
    }
    if (empty($new_name)) {
        $errors[] = "Please enter your Name.";
    }
    if (empty($new_midname)) {
        $errors[] = "Please enter your Middlename.";
    }
    if (empty($new_lastname)) {
        $errors[] = "Please enter your Lastname.";
    }
    if (empty($new_username)) {
        $errors[] = "Please enter your Username.";
    }
    if (strlen($new_username) < 6 ) {
        $errors[] = "Username must be 6 characters.";
    }
    if (empty($password_input)) {
        $errors[] = "Please enter your Password.";
    }
    if (empty($new_role)) {
        $errors[] = "Please enter your Role.";
    }

    

    $stmt = $pdo->prepare("INSERT INTO `tbl_personnel`(`rank`, `name`, `midname`, `lastname`, `username`, `password`, `role`) 
    VALUES (:rnk , :nme, :mnme, :lnme, :usrnme, :psswrd, :rle)");
    $stmt->execute(['rnk'=>$new_rank, 'nme'=>$new_name, 'mnme'=>$new_midname, 'lnme'=>$new_lastname, 'usrnme'=>$new_username, 'psswrd'=>$password_input, 'rle'=>$new_role]);

    success_flash("Added to database.");
    redirect_to("dashboard.php?ID=$id");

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
    <br>
    <a href="dashboard.php?ID=<?php echo $id;?>">Dahboard</a>
    <a href="logout.php">Logout</a>
    <h1>Add Personnel</h1>

    <?php 
    
    if (!empty($errors)) {
            foreach ($errors as $error) {
            echo '<div style="color: red">'.$error.'<br>'.'</div>';
        }
    } 

    ?>

<form action="" method="post">
    <label>Rank</label>
    <input type="text" name="rank">e.g. JO1, JO2<br>
    <label>Name</label>
    <input type="text" name="name"><br>
    <label>Middle Name</label>
    <input type="text" name="middle_name"><br>
    <label>Lastname</label>
    <input type="text" name="lastname"><br>
    <label>Username</label>
    <input type="text" name="username"><br>
    <label>Password</label>
    <input type="password" name="password"><br>
    <label>Role</label>
    <input type="text" name="role">e.g. user, admin<br>
    <input type="submit" name="add" value="Add Personnel">
</form>

    
</body>
</html>