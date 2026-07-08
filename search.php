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

$search = $_GET['search'] ?? '';

$currentpage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($currentpage < 1) $currentpage = 1;

$limit = 5;

$offset = ($currentpage - 1) * $limit;

// echo 'current page is '.$currentpage;

if (!empty($search)) {
    
    $col_stmt = $pdo->prepare("SELECT COUNT(*) FROM `tbl_leave_applications` INNER JOIN tbl_personnel 
                                ON tbl_leave_applications.user_id = tbl_personnel.id 
                                WHERE tbl_personnel.name LIKE :search
                                OR tbl_personnel.lastname LIKE :search
                                OR tbl_leave_applications.leave_type LIKE :search
                                ORDER BY tbl_leave_applications.id DESC");
    $col_stmt->execute(['search'=>'%'.$search.'%']);
    $total_rows = $col_stmt->fetchColumn();

    $total_pages = ceil($total_rows / $limit);

    $stmt = $pdo->prepare("SELECT   tbl_personnel.name,
                                    tbl_personnel.lastname,
                                    tbl_personnel.rank, 
                                    tbl_leave_applications.date, 
                                    tbl_leave_applications.days_number, 
                                    tbl_leave_applications.leave_type, 
                                    tbl_leave_applications.inclusive_days, 
                                    tbl_leave_applications.so_numbers 
                        FROM tbl_leave_applications INNER JOIN tbl_personnel 
                        ON tbl_leave_applications.user_id = tbl_personnel.id 
                        WHERE tbl_personnel.name LIKE :search
                        OR tbl_personnel.lastname LIKE :search
                        OR tbl_leave_applications.leave_type LIKE :search
                        ORDER BY tbl_leave_applications.id DESC
                        LIMIT :limit OFFSET :offset");
    $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue('offset', $offset, PDO::PARAM_INT);
    $stmt->bindValue('search', '%'.$search.'%', PDO::PARAM_STR);
    $stmt->execute();
    $res = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($res as $r){
        $date =$r['date'];

        $date_obj = new DateTime($date);
        $new_date = $date_obj->format("F j, Y");

    }
} else {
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

<div class="wrapper">

<span>Welcome <?php echo $_SESSION['Role'];?></span>

 <a href="logout.php">Logout</a> <br>
    
    <?php display_flash(); ?>
    
    <?php if ($_SESSION['Role'] == 'admin') { ?>
    <br>

    <div class="button-nav">
        <a href="apply_leave.php?ID=<?php echo $id;?>"class="btn-style">Submit Leave</a>
    </div>
    <div class="button-nav">
        <a href="add_personnel.php?ID=<?php echo $id;?>"class="btn-style">Add Personnel</a>
    </div>
    <div class="button-nav">
        <a href="logout.php" class="btn-style">Logout</a>
    </div>
    <div class="clearboth"></div>

    <h1>Recent Leave Transactions</h1>

    <div class="search-bar">
       <form action="search.php?ID=<?php echo $id;?>&page=<?php echo $search;?>" method="get">
            <input type="hidden" name="ID" value="<?php echo $id;?>">
            <input type="search" name="search" class="input-field" placeholder="Search Here">
            <input type="submit" value="Search" class="button">
            <a href="dashboard.php?ID=<?php echo $id;?>"class="btn-style">Clear</a>
        </form>
    </div>

    <div class="table-bar"">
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
                <td><?php echo $new_date?></td>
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
            <a href="search.php?ID=<?php echo $id;?>&search=<?php echo $search;?>&page=<?php echo $currentpage - 1;?>"class="btn-style">Previous &laquo;</a>
        <?php endif;?>

    <!-- <span>Page <?php echo $currentpage;?></span> -->

        <?php if ($currentpage < $total_pages) :?>
            <a href="search.php?ID=<?php echo $id;?>&search=<?php echo $search;?>&page=<?php echo $currentpage + 1;?>"class="btn-style">Next &raquo;</a>
        <?php endif; ?>
    </div>


   <?php } else { ?>

        <h1>My Leave Requests</h1>

        <a href="leave_requests.php?ID=<?php echo $id; ?>">View Here</a>
        

   <?php } ?>


</div>

   

    
</body>
</html>