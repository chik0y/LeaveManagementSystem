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



if (isset($_POST['submit_leave'])) {

    $date = $_POST['date'] ?? NULL;
    $personnel_id = $_POST['sel_personnel'] ?? NULL;
    $days = $_POST['days'] ?? NULL;
    $leave = $_POST['leave_type'] ?? NULL;  
    $inclusivedays = $_POST['inclusivedays'] ?? NULL;
    $so_number = $_POST['specialorder'] ?? NULL;

    $new_leave = sanitize($leave);
    $new_inclusivedays = sanitize($inclusivedays);
    $new_so_number = sanitize($so_number);

    $errors = [];
    if (empty($date)) {
        $errors[] = "Please select date.".'<br>';
    }
    if (empty($personnel_id)) {
        $errors[] = "Please select personnel.".'<br>';
    }
    if (empty($days)) {
        $errors[] = "Please enter number of days".'<br>';
    }
    if (empty($leave)) {
        $errors[] = "Please select Leave Type".'<br>';
    }
    if (empty($inclusivedays)) {
        $errors[] = "Please select inclusive dates.".'<br>';
    }
    if (empty($so_number)) {
        $errors[] = "Please enter SO Numbers.".'<br>';
    }

    foreach ($errors as $error) {
        echo '<div style="color: red;">'.$error.'</div>';
    }

    if (empty($errors)) {
        
        $stmt = $pdo->prepare("SELECT * FROM tbl_leave_applications WHERE user_id = :u_id AND leave_type =:l_type");
        $stmt->execute(['u_id'=>$personnel_id, 'l_type'=>$new_leave]);
        $res = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
        $total_sum = 0;

        foreach ($res as $r) {
            $int = $r['days_number'];
            $int = (int)$int;
            $total_sum = $total_sum + $int;
            }

            $new_total_sum = $total_sum + $days;

        $sl = "Sick Leave";
        $wl = "Wellness Leave";
        $fl = "Forced Leave";
        $spl = "Special Privilege Leave";

        if ((($new_leave == $sl) && $new_total_sum > 5) || (($new_leave == $wl) && $new_total_sum > 5) || (($new_leave == $fl) && $new_total_sum > 5)) {
            echo '<div style="color: red;">'."Please check your available number of leave.".'</div>';
        } 
        elseif (($new_leave == $spl) && $new_total_sum > 3) {
            echo '<div style="color: red;">'."Please check your available number of leave.".'</div>';
        }
        else {
            $stmt = $pdo->prepare("INSERT INTO `tbl_leave_applications`(`user_id`, `date`, `days_number`, `leave_type`, `inclusive_days`, `so_numbers`) 
                        VALUES (:usrid, :dte, :dys, :lv, :incdys, :sonum)");
                        $stmt->execute(['usrid'=>$personnel_id, 'dte'=>$date, 'dys'=>$days, 'lv'=>$new_leave, 'incdys'=>$new_inclusivedays, 'sonum'=>$new_so_number]);                                   
                    
                        success_flash("Successfully added to database.");
                        redirect_to("dashboard.php?ID=$id");
        }

    }

}

    $stmt = $pdo->prepare("SELECT * FROM `tbl_personnel`");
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
    <br>
    <a href="dashboard.php?ID=<?php echo $id;?>">Dahboard</a>
    <a href="logout.php">Logout</a>
    <h1>Leave Application</h1>

<form action="" method="post">
    <label>Date</label>
    <input type="date" name="date"><br>
    <label>Select Personnel</label>
    <select name="sel_personnel">
            <option selected disabled hidden>Select</option>
        <?php foreach ($users_res as $user) { ?>
            <option value="<?php echo $user['id']; ?>"><?php echo $user['rank']. " ". $user['name']. " ". $user['lastname']?></option>
        <?php } ?>
    </select><br>
    <label>No. of Days</label>
    <input type="text" name="days" placeholder="Number only"><br>
    <label>Type of Leave</label>
    <select name="leave_type">
        <option selected disabled hidden>Select</option>
        <option value="Sick Leave">Sick Leave</option>
        <option value="Forced Leave">Forced Leave</option>
        <option value="Wellness Leave">Wellness Leave</option>
        <option value="Special Privilege Leave">Special Privilege Leave</option>
    </select><br>
    <label>Inclusive Days</label>
    <input type="text" name="inclusivedays"><br>
    <label>SO Numbers</label>
    <input type="text" name="specialorder"><br>
    <input type="submit" name="submit_leave">
</form>

    
</body>
</html>