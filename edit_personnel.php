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

if (isset($_POST['update'])) {

    $rank_input = $_POST['rank'];
    $name_input = $_POST['name'];
    $midname_input = $_POST['middle_name'];
    $lastname_input = $_POST['lastname'];
    $username_input = $_POST['username'];
    $password_input = $_POST['password'];
    $role_input = $_POST['role'];
    $designation_input = $_POST['designation'];

    $new_rank = strtoupper(sanitize($rank_input));
    $new_name = ucwords(sanitize($name_input));
    $new_midname = ucwords(sanitize($midname_input));
    $new_lastname = ucwords(sanitize($lastname_input));
    $new_username = sanitize($username_input);
    $hashed_pass = password_hash($password_input, PASSWORD_DEFAULT);
    $new_role = strtolower(sanitize($role_input));
    $new_designation = sanitize($designation_input);
    $errors = [];

    if (empty($new_rank)) {
        $errors[] = "Please enter your Rank.";
    }
    if (empty($new_name)) {
        $errors[] = "Please enter your Name.";
    }
    if (empty($new_midname)) {
        $errors[] = "Please enter your Middlename.";
    }
    if (empty($new_lastname)) {
        $errors[] = "Please enter your Lastname.";
    }
    if (empty($new_username)) {
        $errors[] = "Please enter your Username.";
    } else {
        if (strlen($new_username) < 6 ) {
        $errors[] = "Username must be 6 characters.";
    }
    }
    if (empty($password_input)) {
        $errors[] = "Please enter your Password.";
    }
    if (empty($designation_input)) {
        $errors[] = "Please enter your Designation.";
    }
    if (empty($new_role)) {
        $errors[] = "Please enter your Role.";
    }

    $_SESSION['Errors'] = $errors;

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE `tbl_personnel` SET `rank`=:rnk,`name`=:nme,`midname`=:mnme,`lastname`=:lnme,`username`=:usrnme,`password`=:psswrd,`role`=:rle,`designation`=:desig WHERE id=:aydi");
        $stmt->execute(['rnk'=>$new_rank, 'nme'=>$new_name, 'mnme'=>$new_midname, 'lnme'=>$new_lastname, 'usrnme'=>$new_username, 'psswrd'=>$hashed_pass, 'rle'=>$new_role, 'desig'=>$new_designation, 'aydi'=>$id]);

        $_SESSION['SuccessMessage'] = "Personnel's information updated successfully!";
        redirect_to("view_personnel.php?ID=$id");
    }
    
}

$stmt = $pdo->prepare("SELECT * FROM `tbl_personnel` WHERE id =:aydi");
$stmt->execute(['aydi'=>$id]);
$result = $stmt->fetch();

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
                <p class="h4">Edit Information</p>
            </div>
        </div>

        <form class="row g-3" action="" method="post">
            <div class="col-md-3">
                <label for="inputEmail4" class="form-label">Name <span style="color: red;">*</span></label>
                <input type="text" name="name" value="<?php echo $result['name'];?>" class="form-control" id="inputZip">
            </div>
            <div class="col-md-3">
                <label for="inputEmail4" class="form-label">Middle Name <span style="color: red;">*</span></label>
                <input type="text" name="middle_name" value="<?php echo $result['midname'];?>" class="form-control" id="inputZip">
            </div>
            <div class="col-md-3">
                <label for="inputEmail4" class="form-label">Lastname <span style="color: red;">*</span></label>
                <input type="text" name="lastname" value="<?php echo $result['lastname'];?>" class="form-control" id="inputZip">
            </div>
            <div class="col-md-3">
                <label for="inputEmail4" class="form-label">Rank <span style="color: red;">*</span></label>
                <input type="text" name="rank" value="<?php echo $result['rank'];?>" class="form-control" id="inputZip">
            </div>
            <div class="col-md-9">
                <label for="inputEmail4" class="form-label">Designation <span style="color: red;">*</span></label>
                <input type="text" name="designation" value="<?php echo $result['designation'];?>" class="form-control" id="inputZip">
            </div>
            <div class="col-md-3">
                <label for="inputEmail4" class="form-label">Role <span style="color: red;">*</span></label>
                <input type="text" name="role" value="<?php echo $result['role'];?>" class="form-control" id="inputZip">
            </div>
            
            <div class="col-md-6">
                <label for="inputEmail4" class="form-label">Username <span style="color: red;">*</span></label>
                <input type="text" name="username" value="<?php echo $result['username'];?>" class="form-control" id="inputZip">
            </div>
            
            
            <div class="col-md-6">
                <label for="inputEmail4" class="form-label">Password <span style="color: red;">*</span></label>
                <input type="text" name="password" class="form-control" id="inputZip">
            </div>
            <!-- Binagong Submit Button: Magpapakita ng modal imbes na mag-submit agad -->
            <div class="col-12">
                <button type="button" name="add" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#confirmLeaveModal">
                    Update
                </button>
            </div>

            <!-- Bootstrap 5 Leave Confirmation Modal -->
            <div class="modal fade" id="confirmLeaveModal" tabindex="-1" aria-labelledby="confirmLeaveModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="confirmLeaveModalLabel">Update Personnel Information</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            Click "Confirm" to update this personnel's information to the database.
                        </div>
                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <!-- Ang totoong submit button na nasa loob ng modal -->
                            <button type="submit" name="update" class="btn btn-primary">Confirm</button>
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

