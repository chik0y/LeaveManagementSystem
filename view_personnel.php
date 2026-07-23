<?php


include_once("connection/connection.php");
include("helpers/helpers.php");
session_start();

if (empty($_SESSION['UserLogin'])) {
    redirect_to("index_v2.php");
}

$pdo = connection();

$_SESSION['UserLogin'];

$id = $_GET['ID'];

$search = $_GET['search'] ?? '';

$currentpage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($currentpage < 1) $currentpage = 1;

$limit = 8;

$offset = ($currentpage - 1) * $limit;

$user = "user";

// echo 'current page is '.$currentpage;

$lmt_stmt = $pdo->prepare("SELECT COUNT(*) FROM `tbl_personnel` WHERE role =:rle");
    $lmt_stmt->execute(['rle'=>$user]);
    $lmt_rows = $lmt_stmt->fetchColumn();

    $total_pages = ceil($lmt_rows / $limit);

    $stmt = $pdo->prepare("SELECT * FROM `tbl_personnel` WHERE role =:rle ORDER BY lastname ASC LIMIT :limit OFFSET :offset");
    $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue('offset', $offset, PDO::PARAM_INT);   
    $stmt->bindValue('rle', $user, PDO::PARAM_STR);                
    $stmt->execute();
    $res = $stmt->fetchAll(PDO::FETCH_ASSOC);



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
            <div class="col-9">
                <p class="h4">List of Personnel</p>
            </div>
            <div class="col-3">
                <p class="h4">Total = <?php echo $lmt_rows;?> </p>
            </div>
        </div>

        <br>
        <table class="table table-striped">
            <tr>
                <th style="width: 10%;">Rank</th>
                <th style="width: 20%;">Name</th>
                <th style="width: 50%;">Designation</th>
                <th style="width: 20%;">Edit / Delete</th>
            </tr>
            <?php foreach ($res as $r) { ?>
            <tr>
                <td><?php echo htmlspecialchars($r['rank']);?></td>
                <td>
                    <?php 
                        // Solusyon sa "Uninitialized string offset 0" error
                        $midInitial = (!empty($r['midname'])) ? $r['midname'][0] . "" : "";
                        echo htmlspecialchars($r['lastname'] . ", " . $r['name'] . " " . $midInitial);
                    ?>
                </td>
                <td><?php echo htmlspecialchars($r['designation']);?></td>
                <td>
                    <!-- Edit Button -->
                    <a href="edit_personnel.php?ID=<?php echo $r['id'];?>"><button type="button" class="btn btn-outline-primary">Edit</button></a>
                
                    <!-- Delete Button (Dynamic target gamit ang ID) -->
                    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $r['id'];?>">Delete</button>

                    <!-- Bootstrap 5 Delete Confirmation Modal (Dynamic ID) -->
                    <div class="modal fade" id="deleteModal<?php echo $r['id'];?>" tabindex="-1" aria-labelledby="deleteModalLabel<?php echo $r['id'];?>" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="deleteModalLabel<?php echo $r['id'];?>">Confirm Delete</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body text-start">
                                    Are you sure you want to delete <strong><?php echo htmlspecialchars($r['rank']. " ".$r['name'] . " " . $r['lastname']. " ". $midInitial); ?></strong>?
                                </div>
                                <div class="modal-footer border-0 d-flex justify-content-end gap-2 pt-0">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <a href="delete_personnel.php?ID=<?php echo $r['id'];?>" class="btn btn-danger">Yes, Delete</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </td>
            </tr>
            <?php } ?>
            
        </table>
        <nav aria-label="...">
            <ul class="pagination">
                <?php if ($currentpage > 1) : ?>
                    <li class="page-item"><a href="view_personnel.php?ID=<?php echo $id;?>&page=<?php echo $currentpage - 1;?>" class="page-link">Previous</a></li>
                <?php endif;?>
                <?php if ($currentpage < $total_pages) :?>
                <li class="page-item"><a class="page-link" href="view_personnel.php?ID=<?php echo $id;?>&page=<?php echo $currentpage + 1;?>">Next</a></li>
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

