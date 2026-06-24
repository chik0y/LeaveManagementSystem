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

$search = $_GET['search'] ?? '';

$currentpage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($currentpage < 1) $currentpage = 1;

$limit = 5;

$offset = ($currentpage - 1) * $limit;

// echo 'current page is '.$currentpage;

if (!empty($search)) {
    $search = '%'.$search.'%';   
    
    $col_stmt = $pdo->prepare("SELECT COUNT(*) FROM `tbl_leave_applications` INNER JOIN tbl_personnel 
                                ON tbl_leave_applications.user_id = tbl_personnel.id 
                                WHERE tbl_personnel.name LIKE :search
                                OR tbl_personnel.lastname LIKE :search
                                OR tbl_leave_applications.leave_type LIKE :search
                                ORDER BY tbl_leave_applications.id DESC");
    $col_stmt->execute(['search'=>$search]);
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
    $stmt->bindValue('search', $search, PDO::PARAM_STR);
    $stmt->execute();
    $res = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($res as $r){
        $date =$r['date'];

        $date_obj = new DateTime($date);
        $new_date = $date_obj->format("F j, Y");

    }


} else {

    $col_stmt = $pdo->prepare("SELECT COUNT(*) FROM `tbl_leave_applications` INNER JOIN tbl_personnel 
                                ON tbl_leave_applications.user_id = tbl_personnel.id");
    $col_stmt->execute();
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
                        ORDER BY tbl_leave_applications.id DESC
                        LIMIT :limit OFFSET :offset");

    $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue('offset', $offset, PDO::PARAM_INT);                   
    $stmt->execute();
    $res = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($res as $r){
        $date =$r['date'];

        $date_obj = new DateTime($date);
        $new_date = $date_obj->format("F j, Y");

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
    <a href="logout.php">Logout</a> <br>
    
    <?php display_flash(); ?>
    
    <?php if ($_SESSION['Role'] == 'admin') { ?>

    <h1>Recent Transactions</h1>

    <a href="apply_leave.php?ID=<?php echo $id;?>">Submit Leave</a><br>
    <a href="add_personnel.php?ID=<?php echo $id;?>">Add Personnel</a><br>
    
    <form action="search.php?ID=<?php echo $id;?>&page=<?php echo $search;?>" method="get">
        <input type="hidden" name="ID" value="<?php echo $id;?>">
        <input type="search" name="search" placeholder="Search Here">
        <input type="submit" value="Search"><a href="dashboard.php?ID=<?php echo $id;?>">Clear</a>
    </form>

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
                <td><?php echo $new_date?></td>
                <td><?php echo $r['rank']. " " .$r['name']. " " .$r['lastname'];?></td>
                <td><?php echo $r['days_number'];?></td>
                <td><?php echo $r['leave_type'];?></td>
                <td><?php echo $r['inclusive_days'];?></td>
                <td><?php echo $r['so_numbers'];?></td>
            </tr>
            <?php }?>
        
    </table>


    <!------------------------------- Pagination ------------------------------->

    <div style="margin-top: 25px;">

    <?php if ($currentpage > 1) : ?>
    <a href="dashboard.php?ID=<?php echo $id;?>&page=<?php echo $currentpage - 1;?>">Previous &laquo;</a>
    <?php endif;?>

    <span>Page <?php echo $currentpage;?></span>

    <?php if ($currentpage < $total_pages) :?>
    <a href="dashboard.php?ID=<?php echo $id;?>&page=<?php echo $currentpage + 1;?>">Next &raquo;</a>
    <?php endif; ?>
    </div>

    <!-------------------------------- End Pagination ------------------------------->

   <?php } else { ?>

        <h1>My Leave Requests</h1>

        <a href="leave_requests.php?ID=<?php echo $id; ?>">View Here</a>
        

   <?php } ?>

    
</body>
</html>