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


$currentpage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($currentpage < 1) $currentpage = 1;

$limit = 5;

$offset = ($currentpage - 1) * $limit;

$total_stmt = $pdo->prepare("SELECT COUNT(*)
                         FROM tbl_leave_applications 
                        INNER JOIN tbl_personnel ON tbl_leave_applications.user_id = tbl_personnel.id 
                         WHERE tbl_personnel.id =:aydi ORDER BY tbl_leave_applications.id DESC");
$total_stmt->execute(['aydi'=>$id]);
$total_res = $total_stmt->fetchColumn();

$total_pages = ceil($total_res / $limit);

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
                        WHERE tbl_personnel.id =:aydi ORDER BY tbl_leave_applications.id DESC
                        LIMIT :limit OFFSET :offset");

$stmt->bindValue('limit', $limit, PDO::PARAM_INT);
$stmt->bindValue('offset', $offset, PDO::PARAM_INT);
$stmt->bindValue('aydi', $id, PDO::PARAM_INT);
$stmt->execute();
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

<div class="wrapper">

<span>Welcome <?php echo $_SESSION['Role'];?></span>

    <br>
    
    <?php display_flash(); ?>

    <br>
    <div class="button-nav">
        <a href="dashboard.php?ID=<?php echo $id;?>"class="btn-style">Dashboard</a>
    </div>
   
    <div class="button-nav">
        <a href="logout.php" class="btn-style">Logout</a> 
    </div>
    <div class="clearboth"></div>

    
    <h1>Leave History Applications</h1>

    <div class="table-bar">
        <table class="dash-table">
        <tr>
            <th style="width: 10%; padding: 5px 0px;">Date Filed</th>
                <th style="width: 10%;">Name</th>
                <th style="width: 5%;">No. of days</th>
                <th style="width: 10%;">Type of Leave</th>
                <th style="width: 10%;">Inclusive Days</th>
                <th style="width: 15%;">SO Numbers</th>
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
    </div>

    <div class="pagination-bar" style=" width: 100%; margin-top: 10px;">
        <?php if ($currentpage > 1) : ?>
            <a href="leave_requests.php?ID=<?php echo $id;?>&page=<?php echo $currentpage - 1;?>"class="btn-style">Previous &laquo;</a>
        <?php endif;?>

        <?php if ($currentpage < $total_pages) :?>
            <a href="leave_requests.php?ID=<?php echo $id;?>&page=<?php echo $currentpage + 1;?>"class="btn-style">Next &raquo;</a>
        <?php endif; ?>
    </div>

    <div style="width: 30%; margin-top: 10px;">
        <div>
            <table style="width: 100%;">
                <?php 
                    $stmt = $pdo->prepare("SELECT leave_type, SUM(days_number) as total_days
                    FROM `tbl_leave_applications` WHERE user_id =:aydi GROUP BY leave_type");
                    $stmt->execute(['aydi'=> $id]);
                    $all_leaves = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    
                    $total_leaves = [
                        'Sick Leave' => 0,
                        'Forced Leave' => 0,
                        'Wellness Leave' => 0,
                        'Special Privilege Leave' => 0,
                        'Vacation Leave' => 0,
                        'Paternity Leave' => 0
                    ];

                    // echo $all_leaves['leave_type'];

                    foreach ($all_leaves as $rows) {
                        $total_leaves[$rows['leave_type']] = $rows['total_days'];
                    }


                        // Isang query lang na magpangkat-pangkat (GROUP BY) ng kabuuang araw kada leave_type
                        // $stmt = $pdo->prepare("SELECT leave_type, SUM(days_number) as total_days 
                        //                     FROM tbl_leave_applications 
                        //                     WHERE user_id = :aydi 
                        //                     GROUP BY leave_type");
                        // $stmt->execute(['aydi' => $id]);
                        // $all_leaves = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    

                        // Gagawa tayo ng lalagyan para madaling tawagin mamaya
                        // $leave_totals = [
                        //     'Forced Leave' => 0,
                        //     'Sick Leave' => 0,
                        //     'Vacation Leave' => 0
                        // ];

                        // I-pasok ang mga nakuha sa database sa ating lalagyan
                        // foreach ($all_leaves as $row) {
                        //     $leave_totals[$row['leave_type']] = $row['total_days'];
                        // }

                        // Ngayon, maaari mo na silang i-echo nang direkta kahit saan sa page mo:
                        // echo "Forced Leave: " . $leave_totals['Forced Leave'];
                        // echo "Sick Leave: " . $leave_totals['Sick Leave'];
                        // echo "Vacation Leave: " . $leave_totals['Vacation Leave'];
                        
                    ?>
                <tr>
                    <th style="width: 60%;">Leave Type</th>
                    <th style="width: 40%;">Balance</th>
                </tr>
                <tr>
                    <td>Sick Leave</td>
                    <td><?php echo $total_leaves['Sick Leave']. " used";?></td>
                </tr>
                <tr>
                    <td>Forced Leave</td>
                    <td>
                        <?php
                        $fl_limit = 5;
                        $new_fl = $fl_limit - $total_leaves['Forced Leave'];
                        echo $new_fl . " remaining";
                        ?>
                    </td>
                </tr>
                <tr>
                    <td>Wellness Leave</td>
                    <td><?php
                        $wl_limit = 5;
                        $new_wl = $wl_limit - $total_leaves['Wellness Leave'];
                        echo $new_wl . " remaining";
                        ?>
                    </td>
                </tr>
                <tr>
                    <td>Special Privilege Leave</td>
                    <td>
                        <?php
                        $spl_limit = 3;
                        $new_spll = $spl_limit - $total_leaves['Special Privilege Leave'];
                        echo $new_spll . " remaining";
                        ?>
                    </td>
                </tr>
                <tr>
                    <td>Vacation Leave</td>
                    <td><?php echo $total_leaves['Vacation Leave']. " used";?></td>
                </tr>
                <tr>
                    <td>Paternity Leave</td>
                    <td>
                        <?php
                        $pl_limit = 7;
                        $new_pl = $pl_limit - $total_leaves['Paternity Leave'];
                        echo $new_pl . " remaining";
                        ?>
                    </td>
                </tr>
                </td>
            </table>
        </div>
    </div>

</div>
    

    
</body>
</html>