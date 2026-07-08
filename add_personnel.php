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

if (isset($_POST['add'])) {

    $rank_input = $_POST['rank'];
    $name_input = $_POST['name'];
    $midname_input = $_POST['middle_name'];
    $lastname_input = $_POST['lastname'];
    $username_input = $_POST['username'];
    $password_input = $_POST['password'];
    $role_input = $_POST['role'];

    $new_rank = strtoupper(sanitize($rank_input));
    $new_name = ucwords(sanitize($name_input));
    $new_midname = ucwords(sanitize($midname_input));
    $new_lastname = ucwords(sanitize($lastname_input));
    $new_username = sanitize($username_input);
    $hashed_pass = password_hash($password_input, PASSWORD_DEFAULT);
    $new_role = strtolower(sanitize($role_input));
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
    $stmt->execute(['rnk'=>$new_rank, 'nme'=>$new_name, 'mnme'=>$new_midname, 'lnme'=>$new_lastname, 'usrnme'=>$new_username, 'psswrd'=>$hashed_pass, 'rle'=>$new_role]);

    success_flash("<h3>Successfully added to database.</h3>");
    redirect_to("dashboard.php?ID=$id");

    
    if (!empty($errors)) {
            foreach ($errors as $error) {
            echo '<div style="color: red">'.$error.'<br>'.'</div>';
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

    <span>Welcome <?php echo $_SESSION['Role'];?></span>
    <br>
    <br>
    <div class="button-nav">
        <a href="dashboard.php?ID=<?php echo $id;?>" class="btn-style">Dashboard</a>
    </div>
    <div class="button-nav">
        <a href="logout.php" class="btn-style">Logout</a>
    </div>
    <div class="clearboth"></div>

    <h1>Add Personnel</h1>

<?php if (!empty($errors)) { ?>
        <?php foreach ($errors as $error) { ?>
             <?php echo '<div style="color: red">'.$error.'<br>'.'</div>'; ?>
        <?php } ?>
<?php } ?>



<form action="" method="post">

<div style="width: 50%;">
        <div style="width: 30%; float: left;">
            <div class="input-h"><label>Rank</label></div>   
            <div class="input-h"><label>Name</label></div>
            <div class="input-h"><label>Middle Name</label></div>
            <div class="input-h"><label>Lastname</label></div>
            <div class="input-h"><label>Username</label></div>
            <div class="input-h"><label>Password</label></div>
            <div class="input-h"><label>Role</label></div>
        </div>
        <div style="width: 70%; 50px; float: right;">
            <div class="input-h"><input type="text" name="rank" placeholder="e.g JO1, JO2" class="input-md"></div>
            <div class="input-h"><input type="text" name="name" class="input-md"></div>
            <div class="input-h"><input type="text" name="middle_name" class="input-md"></div>
            <div class="input-h"><input type="text" name="lastname" class="input-md"></div>
            <div class="input-h"><input type="text" name="username" class="input-md"></div>
            <div class="input-h"><input type="password" name="password" class="input-md"></div>
            <div class="input-h"><input type="text" name="role" placeholder="e.g user" class="input-md"></div>
            <div class="input-h"><input type="submit" name="add" value="Submit" class="button"></div>
        </div>
        <div class="clearboth"></div>
        
    </div>


</form>


</div>
    
    

    
</body>
</html>