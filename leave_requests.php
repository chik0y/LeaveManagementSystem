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

echo "Welcome ".$_SESSION['Role'];


$stmt = $pdo->prepare("SELECT   tbl_personnel.name,
                                tbl_personnel.lastname, 
                                tbl_personnel.rank, 
                                tbl_leave_applications.date, 
                                tbl_leave_applications.days_number, 
                                tbl_leave_applications.leave_type, 
                                tbl_leave_applications.inclusive_days, 
                                tbl_leave_applications.so_numbers 
                        FROM tbl_leave_applications 
                        INNER JOIN tbl_personnel ON tbl_leave_applications.user_id = tbl_personnel.id 
                        WHERE tbl_personnel.id =:aydi ORDER BY tbl_leave_applications.id DESC");

$stmt->execute(['aydi'=>$id]);
$res = $stmt->fetchAll(PDO::FETCH_ASSOC);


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
    <a href="logout.php">Logout</a> <br>
    <a href="dashboard.php?ID=<?php echo $id;?>">Dahboard</a>
    
    <h1>Leave History Applications</h1>

    <table>
        <tr>
            <th>Date Filed</th>
            <th>Name</th>
            <th>No. of days</th>
            <th>Type of Leave</th>
            <th>Inclusive Days</th>
            <th>SO Numbers</th>
        </tr>
            <?php foreach ($res as $r) {?>
            <?php $date =$r['date'];

                $date_obj = new DateTime($date);
                $new_date = $date_obj->format("F j, Y");

            ?>
            <tr>
                <td><?php echo $new_date;?></td>
                <td><?php echo $r['rank']. " " .$r['name']. " " .$r['lastname'];?></td>
                <td><?php echo $r['days_number'];?></td>
                <td><?php echo $r['leave_type'];?></td>
                <td><?php echo $r['inclusive_days'];?></td>
                <td><?php echo $r['so_numbers'];?></td>
            </tr>
            <?php }?>
        
    </table>

    
</body>
</html>