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


//--------------------------------------------------------------------------------------

$tot_stmt = $pdo->prepare("SELECT COUNT(*)
                         FROM tbl_leave_applications 
                        INNER JOIN tbl_personnel ON tbl_leave_applications.user_id = tbl_personnel.id 
                         WHERE tbl_personnel.id =:aydi ORDER BY tbl_leave_applications.id DESC");
$tot_stmt->execute(['aydi'=>$id]);
$tot_res = $tot_stmt->fetchColumn();

$tot_pages = ceil($tot_res / $limit);

$stmts = $pdo->prepare("SELECT   tbl_personnel.name,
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

$stmts->bindValue('limit', $limit, PDO::PARAM_INT);
$stmts->bindValue('offset', $offset, PDO::PARAM_INT);
$stmts->bindValue('aydi', $id, PDO::PARAM_INT);
$stmts->execute();
$tot_res = $stmts->fetchAll(PDO::FETCH_ASSOC);

?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Leave Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>

    <!-- SUCCESS TOAST CONTAINER (ILAGAY SA DASHBOARD.PHP) -->
    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1100;">
        <?php if (isset($_SESSION['SuccessMessage'])): ?>
            <div id="successToast" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">
                        <strong>🎉</strong> <?php echo $_SESSION['SuccessMessage']; ?>
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
            <?php 
                // BURAHIN ANG SESSION MESSAGE PARA HINDI NA MAG-POPUP ULIT KAPAG NAG-RELOAD ANG USER
                unset($_SESSION['SuccessMessage']); 
            ?>
        <?php endif; ?>
    </div>

    <div class="container-md">

        <?php if ($_SESSION['Role'] == 'admin') { ?>

        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNavDropdown">
                <ul class="navbar-nav">
                    <li class="nav-item">
                    <a class="nav-link" href="dashboard_v2.php?ID=<?php echo $id;?>">Dashboard</a>
                    </li>
                    <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Leave Applications
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="apply_leave_v2.php?ID=<?php echo $id;?>">Submit Leave</a></li>
                        <li><a class="dropdown-item" href="ammend_leave.php?ID=<?php echo $id;?>">Ammend Leave</a></li>
                        <li><a class="dropdown-item" href="https://docs.google.com/spreadsheets/d/1hnwehU0atv2peVhaOp23waWNPrfLm4AwtOckt1JXhVY/edit?gid=1278415470#gid=1278415470" target="_blank"">PJAO Leave Database</a></li>
                        <li><a class="dropdown-item" href="https://drive.google.com/drive/folders/1sR37XvFeWluiWVpvWdvLcUHy5kiJ0I0z" target="_blank">Upload SO and Leave Applications</a></li>
                    </ul>
                    </li>
                    <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Personnel
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="add_personnel_v2.php?ID=<?php echo $id;?>">Add Personnel</a></li>
                        <li><a class="dropdown-item" href="add_designation_v2.php?ID=<?php echo $id;?>">Add Designation</a></li>
                        <li><a class="dropdown-item" href="view_personnel.php?ID=<?php echo $id;?>">View Personnel</a></li>
                        <li><a class="dropdown-item" href="https://drive.google.com/drive/folders/1LGkzgQYwAMo0Ulon_FK9fKlpnqrNATTO?usp=sharing" target="_blank">Disposition</a></li>
                    </ul>
                    </li>
                    <li class="nav-item">
                    <!-- <a class="nav-link" href="logout.php">Logout</a> -->
                        <!-- Button/Link Trigger (Palitan mo 'yung dating logout link nito) -->
                    <li class="nav-item">
                    <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#logoutModal">Logout</a>
                    </li>

                        <!-- Bootstrap 5 Logout Confirmation Modal -->
                        <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="logoutModalLabel">Confirm Logout</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                Are you sure you want to logout?
                            </div>
                            <div class="modal-header border-0 d-flex justify-content-end gap-2 pt-0">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <a href="logout.php" class="btn btn-danger">Logout</a>
                            </div>
                            </div>
                        </div>
                        </div>

                    </li>
  
                </ul>
                </div>
            </div>
        </nav>
        <br>

        
        
        <div class="row">
            <div class="col-6">
                <p class="h4">Recent Leave Transactions</p>
            </div>
            <div class="col-6">
                <form action="search_v2.php?ID=<?php echo $id;?>&page=<?php echo $search;?>" method="get" class="form-inline">
                    <input type="hidden" name="ID" value="<?php echo $id;?>">
                    <input class="form-control mr-sm-2" name="search" style="width: 55%; float: left; margin-right: 10px;" type="search" placeholder="Search" aria-label="Search">
                    <button class="btn btn-outline-success my-2 my-sm-0" style="width: 25%;" type="submit">Search</button>
                    <a href="dashboard_v2.php?ID=<?php echo $id;?>"><button class="btn btn-outline-success my-2 my-sm-0" style="width: 15%;" type="submit">Clear</button></a>
                </form>
                <div class="clearfix"></div>
            </div>
        </div>

        <br>
        <table class="table table-striped">
            <tr>
                <th style="width: 6%;">Date Filed</th>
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
        <nav aria-label="...">
            <ul class="pagination">
                <?php if ($currentpage > 1) : ?>
                    <li class="page-item"><a href="dashboard_v2.php?ID=<?php echo $id;?>&page=<?php echo $currentpage - 1;?>" class="page-link">Previous</a></li>
                <?php endif;?>
                <?php if ($currentpage < $total_pages) :?>
                <li class="page-item"><a class="page-link" href="dashboard_v2.php?ID=<?php echo $id;?>&page=<?php echo $currentpage + 1;?>">Next</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>

    <?php } else { ?>

    <br><br>

    <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNavDropdown">
                <ul class="navbar-nav">
                    <li class="nav-item">
                    <a class="nav-link" href="dashboard_v2.php?ID=<?php echo $id;?>">Dashboard</a>
                    </li>
                    <li class="nav-item">
                    <!-- <a class="nav-link" href="logout.php">Logout</a> -->
                        <!-- Button/Link Trigger (Palitan mo 'yung dating logout link nito) -->
                    <li class="nav-item">
                    <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#logoutModal">Logout</a>
                    </li>

                        <!-- Bootstrap 5 Logout Confirmation Modal -->
                        <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="logoutModalLabel">Confirm Logout</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                Are you sure you want to logout?
                            </div>
                            <div class="modal-header border-0 d-flex justify-content-end gap-2 pt-0">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <a href="logout.php" class="btn btn-danger">Logout</a>
                            </div>
                            </div>
                        </div>
                        </div>

                    </li>
  
                </ul>
                </div>
            </div>
        </nav>

    <div class="row">
        <div class="col-6">
            <p class="h4">My Profile</p>
        </div>
        <?php 
            $stmt = $pdo->prepare("SELECT * FROM `tbl_personnel` WHERE id =:aydi");
            $stmt->execute(['aydi'=>$id]);
            $u_res = $stmt->fetch(PDO::FETCH_ASSOC);

            //echo $u_res['name'];
        ?>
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
                    ?>
        <div class="col-6"></div>
            <div class="col-3" style="background-color: gray;">
                <img src="..." class="img-fluid" alt="">
            </div>
        <div class="col-4">
            <div class="col-5" style="float: left;">
                <strong>Rank</strong>
            </div>
            <div class="col-7" style=" float: right;">
                <label><?php echo $u_res['rank'];?></label>
            </div>
            <div class="col-5" style=" float: left;">
            <strong>Name</strong>
            </div>
            <div class="col-7" style=" float: right;">
                <label><?php echo $u_res['name'];?></label>
            </div>
            <div class="col-5" style=" float: left;">
            <strong>Middle Name</strong> 
            </div>
            <div class="col-7" style=" float: right;">
                <label><?php echo $u_res['midname'];?></label>
            </div>
            <div class="col-5" style=" float: left;">
            <strong>Lastname</strong>
            </div>
            <div class="col-7" style=" float: right;">
                <label><?php echo $u_res['lastname'];?></label>
            </div>
            <div class="col-5" style=" float: left;">
            <strong>Designation</strong>
            </div>
            <div class="col-7" style=" float: right;">
                <label><?php echo $u_res['designation'];?></label>
            </div>
        </div>
        <div class="col-5">
            <div class="col-7" style=" float: right; ">
                <label><?php echo $total_leaves['Sick Leave']. " used";?></label>
            </div>
            <div class="col-5" style=" float: left;">
            <strong>Sick Leave</strong>
            </div>
            <div class="col-7" style=" float: right;">
                <label><?php
                        $fl_limit = 5;
                        $new_fl = $fl_limit - $total_leaves['Forced Leave'];
                        echo $new_fl . " remaining";
                        ?></label>
            </div>
            <div class="col-5" style=" float: left;">
            <strong>Forced Leave</strong> 
            </div>
            <div class="col-7" style=" float: right;">
                <label><?php
                        $wl_limit = 5;
                        $new_wl = $wl_limit - $total_leaves['Wellness Leave'];
                        echo $new_wl . " remaining";
                        ?></label>
            </div>
            <div class="col-5" style=" float: left;">
            <strong>Wellness Leave</strong>
            </div>
            <div class="col-7" style=" float: right;">
                <label><?php
                        $spl_limit = 3;
                        $new_spll = $spl_limit - $total_leaves['Special Privilege Leave'];
                        echo $new_spll . " remaining";
                        ?></label>
            </div>
            <div class="col-5" style=" float: left;">
            <strong>Special Privilege Leave</strong>
            </div>
            <div class="col-7" style=" float: right;">
                <label><?php echo $total_leaves['Vacation Leave']. " used";?></label>
            </div>
            <div class="col-5" style=" float: left;">
            <strong>Vacation Leave</strong>
            </div>
            <div class="col-7" style=" float: right;">
                <label><?php
                        $pl_limit = 7;
                        $new_pl = $pl_limit - $total_leaves['Paternity Leave'];
                        echo $new_pl . " remaining";
                        ?></label>
            </div>
            <div class="col-5" style=" float: left;">
            <strong>Paternity Leave</strong>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>

    <br>

    <div class="col-6">
            <p class="h4">Leave History Requests</p>
    </div>

    <div class="table-bar">
        <table class="table table-striped">
            <tr>
                <th style="width: 6%;">Date Filed</th>
                <th style="width: 10%;">Name</th>
                <th style="width: 5%;">No. of days</th>
                <th style="width: 10%;">Type of Leave</th>
                <th style="width: 10%;">Inclusive Days</th>
                <th style="width: 15%;">SO Numbers</th>
            </tr>
            <?php foreach ($tot_res as $tr) {?>
                <?php $date =$tr['date'];

                    $date_obj = new DateTime($date);
                    $new_date = $date_obj->format("F j, Y");

                ?>
                <tr>
                    <td><?php echo $new_date?></td>
                    <td><?php echo $tr['rank']. " " .$tr['name']. " " .$tr['lastname'];?></td>
                    <td><?php echo $tr['days_number'];?></td>
                    <td><?php echo $tr['leave_type'];?></td>
                    <td><?php echo $tr['inclusive_days'];?></td>
                    <td><?php echo $tr['so_numbers'];?></td>
                </tr>
                <?php }?>
        </table>
        <nav aria-label="...">
            <ul class="pagination">
                <?php if ($currentpage > 1) : ?>
                    <li class="page-item"><a href="dashboard_v2.php?ID=<?php echo $id;?>&page=<?php echo $currentpage - 1;?>" class="page-link">Previous</a></li>
                <?php endif;?>
                <?php if ($currentpage < $tot_pages) :?>
                <li class="page-item"><a class="page-link" href="dashboard_v2.php?ID=<?php echo $id;?>&page=<?php echo $currentpage + 1;?>">Next</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>

    <?php } ?>

    
    <!-- AUTOMATIC TRIGGER PARA SA SUCCESS TOAST -->
    <script>
      document.addEventListener("DOMContentLoaded", function() {
        const successElement = document.getElementById('successToast');
        if (successElement) {
          const toastInstance = new bootstrap.Toast(successElement, {
            autohide: true,  // Kusang mawawala ang popup
            delay: 4000      // Mananatili ng 4 na segundo bago mawala
          });
          toastInstance.show();
        }
      });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
</body>
</html>

