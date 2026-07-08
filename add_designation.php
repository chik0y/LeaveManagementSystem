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


if (isset($_POST['add_desig'])) {

    $personnel_id = $_POST['sel_personnel'];
    $desig_input = $_POST['designation'];

    $designation = ucwords($desig_input);
        
    $stmt = $pdo->prepare("UPDATE `tbl_personnel` SET `designation`=:desig WHERE id =:aydi");
    $stmt->execute(['desig'=>$designation, 'aydi'=>$personnel_id]);

    success_flash("<h3>Designation added successfully.</h3>");
    redirect_to("dashboard.php?ID=$id");

    

}

    $stmt = $pdo->prepare("SELECT * FROM `tbl_personnel` WHERE designation IS NULL OR designation = ''");
    $stmt->execute();
    $users_res = $stmt->fetchAll(PDO::FETCH_ASSOC);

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

    <h1>Add Personnel Designation</h1>

<form action="" method="post">

<?php
    $errors[] = '';
   foreach ($errors as $error) {
        echo '<div style="color: red;">'.$error.'</div>';
    }

?>

    <div style="width: 50%;">
        <div style="width: 30%; float: left;">  
            <div class="input-h"><label>Select Personnel</label></div>
            <div class="input-h"><label>Designation</label></div>

        </div>
        <div style="width: 70%; 50px; float: right;">
            <div class="input-h">
                <select name="sel_personnel"  class="input-md">
                        <option selected disabled hidden>Select</option>
                    <?php foreach ($users_res as $user) { ?>
                        <option value="<?php echo $user['id']; ?>"><?php echo $user['rank']. " ". $user['lastname']. " ". $user['name']?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="input-h"><input type="text" name="designation" class="input-md"></div>
            <div class="input-h"><input type="submit" name="add_desig" class="button"></div>
        </div>
        <div class="clearboth"></div>
        
    </div>

</form>

</div>



    
</body>
</html>