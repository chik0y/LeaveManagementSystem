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
                                OR tbl_leave_applications.so_numbers LIKE :search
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
                        OR tbl_leave_applications.so_numbers LIKE :search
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
    redirect_to("dashboard_v2.php?ID=$id");
}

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
                        <li><a class="dropdown-item" href="https://drive.google.com/drive/folders/1LGkzgQYwAMo0Ulon_FK9fKlpnqrNATTO?usp=sharing" target="_blank">Disposition</a></li>
                    </ul>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" href="logout.php">Logout</a>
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
                    <li class="page-item"><a href="search_v2.php?ID=<?php echo $id;?>&search=<?php echo $search;?>&page=<?php echo $currentpage - 1;?>" class="page-link">Previous</a></li>
                <?php endif;?>
                <?php if ($currentpage < $total_pages) :?>
                <li class="page-item"><a class="page-link" href="search_v2.php?ID=<?php echo $id;?>&search=<?php echo $search;?>&page=<?php echo $currentpage + 1;?>">Next</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
    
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

