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


} 

else {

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


<div class="wrapper">

    <span>Welcome <?php echo $_SESSION['Role'];?></span>

    <br>
    
    <?php display_flash(); ?>
    
    <?php if ($_SESSION['Role'] == 'admin') { ?>

    <br>
    <div class="dropdown">
        <!-- Ang trigger element (Maaaring button o normal na link) -->
        <button class="dropdown-btn">Leave Applications ▾</button>
        
        <!-- Ang menu na lalabas kapag tinapatan ng mouse -->
        <div class="dropdown-menu">
            <a href="apply_leave.php?ID=<?php echo $id;?>"class="btn-style">Submit Leave</a>
            <a href="https://docs.google.com/spreadsheets/d/1hnwehU0atv2peVhaOp23waWNPrfLm4AwtOckt1JXhVY/edit?gid=1278415470#gid=1278415470" target="_blank" class="btn-style">PJAO Leave Database</a>
            <a href="https://drive.google.com/drive/folders/1sR37XvFeWluiWVpvWdvLcUHy5kiJ0I0z" target="_blank" class="btn-style">Upload SO & Leave App</a>
        </div>
    </div>
    <div class="dropdown">
        <!-- Ang trigger element (Maaaring button o normal na link) -->
        <button class="dropdown-btn">Personnel ▾</button>
        
        <!-- Ang menu na lalabas kapag tinapatan ng mouse -->
        <div class="dropdown-menu">
            <a href="add_personnel.php?ID=<?php echo $id;?>"class="btn-style">Add Personnel</a>
            <a href="add_designation.php?ID=<?php echo $id;?>"class="btn-style">Add Designation</a>
            <a href="https://drive.google.com/drive/folders/1LGkzgQYwAMo0Ulon_FK9fKlpnqrNATTO?usp=sharing" target="_blank" class="btn-style">Disposition</a>
        </div>
    </div>
    <div class="button-nav" style="float: right;">
        <a href="logout.php" class="btn-style">Logout</a> 
    </div>
    
    
    <div class="clearboth"></div>

    <h1>Recent Leave Transactions</h1>

    <div class="search-bar">
        <form action="search.php?ID=<?php echo $id;?>&page=<?php echo $search;?>" method="get">
            <input type="hidden" name="ID" value="<?php echo $id;?>">
            <input type="search" name="search" class="input-field" placeholder="Search Here">
            <input type="submit" value="Search" class="button">
            <a href="dashboard.php?ID=<?php echo $id;?>" class="btn-style">Clear</a>
        </form>
    </div>

    <div class="table-bar" style=" width: 100%;">
        <table class="dash-table" style="width: 100%;">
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
            <a href="dashboard.php?ID=<?php echo $id;?>&page=<?php echo $currentpage - 1;?>"class="btn-style">Previous &laquo;</a>
        <?php endif;?>

    <!-- <span>Page <?php echo $currentpage;?></span> -->

        <?php if ($currentpage < $total_pages) :?>
            <a href="dashboard.php?ID=<?php echo $id;?>&page=<?php echo $currentpage + 1;?>" class="btn-style">Next &raquo;</a>
        <?php endif; ?>
    </div>

    
   <?php } else { ?>

        <br>
        <div class="button-nav">
            <a href="leave_requests.php?ID=<?php echo $id;?>"class="btn-style">Leave Requests</a>
        </div>
        <div class="button-nav">
            <a href="logout.php" class="btn-style">Logout</a> 
        </div>
        <div class="clearboth"></div>

   
        <h1>My Profile</h1>
        <?php 
            $stmt = $pdo->prepare("SELECT * FROM `tbl_personnel` WHERE id =:aydi");
            $stmt->execute(['aydi'=>$id]);
            $u_res = $stmt->fetch(PDO::FETCH_ASSOC);

            //echo $u_res['name'];
        ?>
        <div style="border: 1px solid black; height: 300px; width: 30%; float: left; border-right: none;">
            <div style="background-color: rgb(205, 205, 207); height: 93%; margin: 10px;"></div>
        </div>
        <div style="border: 1px solid black; height: 300px; width: 70%; float: right;">
            <div style="height: 300px; width: 25%; float: left; line-height: 40px;">
                <div class="my-profile-lbel"><label>Rank</label></div>
                <div class="my-profile-lbel"><label>Name</label></div>
                <div class="my-profile-lbel"><label>Middle Name</label></div>
                <div class="my-profile-lbel"><label>Lastname</label></div>
                <div class="my-profile-lbel"><label>Designation</label></div>
            </div>
            <div style="height: 300px; width: 45%; float: left; padding-left: 20px; line-height: 40px;">
                <div class="my-profile-dtls"><label><?php echo $u_res['rank'];?></label></div>
                <div class="my-profile-dtls"><label><?php echo $u_res['name'];?></label></div>
                <div class="my-profile-dtls"><label><?php echo $u_res['midname'];?></label></div>
                <div class="my-profile-dtls"><label><?php echo $u_res['lastname'];?></label></div>
                <div class="my-profile-dtls"><label><?php echo $u_res['designation'];?></label></div>
            </div>
            <div style="height: 300px; width: 30%; float: right; padding-left: 20px; line-height: 40px;">
                <div><a href="">PDS</a></div>
                <div><a href="">SALN</a></div>
                <div><a href="">SERVICE RECORD</a></div>
                <div><a href="">OFFICE ORDER</a></div>
                <div><a href="">JOB DESCRIPTION</a></div>
                <div><a href="">2X2 PICTURE</a></div>
                <div><a href="">SIGNATURE</a></div>
            </div>
            <div class="clearboth"></div>
        </div>
        <div class="clearboth"></div>

        


<?php } ?>


</div>
    

    
</body>
</html>