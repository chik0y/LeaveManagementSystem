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

    $_SESSION['Errors'] = $errors;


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
        $vl = "Vacation Leave";
        $pl = "Paternity Leave";

        //Wellness and Forced Leave Limit -------------------
        if ((($new_leave == $wl) && $new_total_sum > 5) || (($new_leave == $fl) && $new_total_sum > 5)) {
            $errors[]= '<div style="color: red;">'."Please check your available number of leave.".'</div>';
        } 
        //Special Privilege  Leave Limit -------------------
        elseif (($new_leave == $spl) && $new_total_sum > 3) {
            $errors[]= '<div style="color: red;">'."Please check your available number of leave.".'</div>';
        }
        //Vacation Leave Limit -------------------
        elseif (($new_leave == $vl) && $new_total_sum > 15) {  
            $errors[]= '<div style="color: red;">'."Please check your available number of leave.".'</div>';
        }
        //Paternity Leave Limit -------------------
        elseif (($new_leave == $pl) && $new_total_sum > 15) {  
            $errors[]= '<div style="color: red;">'."Please check your available number of leave.".'</div>';
        }
        else {
            $stmt = $pdo->prepare("INSERT INTO `tbl_leave_applications`(`user_id`, `date`, `days_number`, `leave_type`, `inclusive_days`, `so_numbers`) 
                        VALUES (:usrid, :dte, :dys, :lv, :incdys, :sonum)");
                        $stmt->execute(['usrid'=>$personnel_id, 'dte'=>$date, 'dys'=>$days, 'lv'=>$new_leave, 'incdys'=>$new_inclusivedays, 'sonum'=>$new_so_number]);                                   
                    
                        $_SESSION['SuccessMessage'] = "Leave application added successfully!";
                        redirect_to("dashboard_v2.php?ID=$id");
        }

    }

}

    $stmt = $pdo->prepare("SELECT * FROM `tbl_personnel` WHERE role =:rle ORDER BY rank DESC ");
    $stmt->execute(['rle'=>'user']);
    $users_res = $stmt->fetchAll(PDO::FETCH_ASSOC);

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

    <!-- ⚠️ IDAGDAG ITONG BUONG TOAST CONTAINER SA ILALIM NG BODY TAG -->
    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1100;">
        <?php if (!empty($errors)): ?>
            <div id="errorToast" class="toast align-items-center text-bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">
                        <!-- <strong class="d-block mb-1">⚠️ Validation Notice:</strong> -->
                        <ul class="mb-0 ps-3">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo $error; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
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
            <div class="col-6">
                <p class="h4">Leave Application</p>
            </div>
        </div>

        <form class="row g-3" action="" method="post">
            <div class="col-md-6">
                <label for="inputEmail4" class="form-label">Select Personnel</label>
                <select id="inputState" name="sel_personnel" class="form-select">
                <option selected disabled hidden>Choose...</option>
                    <?php foreach ($users_res as $user) { ?>
                        <option value="<?php echo $user['id']; ?>"><?php echo $user['rank']. " ". $user['lastname']. ", ". $user['name']. " " .$user['midname'][0]?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-4">
                <label for="inputState" class="form-label">Date of Filling</label>
                <input type="date" name="date" class="form-control" id="inputZip">
            </div>
            <div class="col-md-2">
                <label for="inputZip" class="form-label">No. of Days</label>
                <input type="text" name="days" class="form-control" id="inputZip">
            </div>
            <div class="col-md-4">
                <label for="inputEmail4" class="form-label">Type of Leave</label>
                <select id="inputState" name="leave_type" class="form-select">
                <option selected>Choose...</option>
                    <option value="Sick Leave">Sick Leave</option>
                    <option value="Forced Leave">Forced Leave</option>
                    <option value="Wellness Leave">Wellness Leave</option>
                    <option value="Special Privilege Leave">Special Privilege Leave</option>
                    <option value="Vacation Leave">Vacation Leave</option>
                    <option value="Paternity Leave">Paternity Leave</option>
                </select>
            </div>
            <div class="col-md-4">
                <label for="inputEmail4" class="form-label">Inclusive Days</label>
                <input type="text" name="inclusivedays" class="form-control" id="inputZip">
            </div>
            <div class="col-md-4">
                <label for="inputEmail4" class="form-label">SO Numbers</label>
                <input type="text" name="specialorder" class="form-control" id="inputZip">
            </div>
            <!-- Binagong Submit Button: Magpapakita ng modal imbes na mag-submit agad -->
            <div class="col-12">
                <button type="button" name="submit_leave" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#confirmLeaveModal">
                    Submit
                </button>
            </div>

            <!-- Bootstrap 5 Leave Confirmation Modal -->
            <div class="modal fade" id="confirmLeaveModal" tabindex="-1" aria-labelledby="confirmLeaveModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="confirmLeaveModalLabel">Confirm Leave Application</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            Are you sure you want to submit this leave application? Please verify your dates and leave type before proceeding.
                        </div>
                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <!-- Ang totoong submit button na nasa loob ng modal -->
                            <button type="submit" name="submit_leave" class="btn btn-primary">Yes, Submit</button>
                        </div>
                    </div>
                </div>
            </div>

        </form>

        
    </div>


    <!-- ⚠️ IDAGDAG ITONG SCRIPT SA PINAKABABANG BAHAGI NG CODE MO -->
    <script>
      document.addEventListener("DOMContentLoaded", function() {
        // Hahanapin ng JS kung ginawa ng PHP ang errorToast element
        const toastElement = document.getElementById('errorToast');
        if (toastElement) {
          // Kapag nahanap, pilit itong papalutasin sa screen
          const toastInstance = new bootstrap.Toast(toastElement, {
            autohide: true,  // Kusang mawawala pagkalipas ng ilang segundo
            delay: 6000      // Mananatili ng 6 na segundo sa screen
          });
          toastInstance.show();
        }
      });
    </script>

    
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
</body>
</html>

