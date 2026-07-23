<?php

include_once("connection/connection.php");
include("helpers/helpers.php");
session_start();
// session();

if (!empty($_SESSION['UserLogin'])) {
    unset($_SESSION['UserLogin']);
    unset($_SESSION['Role']);
    redirect_to("index.php");
}

$pdo = connection();

if (isset($_POST['login'])) {

    $user_input = $_POST['username'];
    $password = $_POST['password'];
    $errors = [];

    if (empty($user_input)) {
        $errors[] = "Please enter your username.";
    }
    if (empty($password)) {
        $errors[] = "Please enter your password.";
    }
    if (empty($errors)) {
        $username = $user_input;

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM `tbl_personnel` WHERE username =:user");
        $stmt->execute(['user'=>$username]);
        $user_res = $stmt->fetchColumn();


        if (empty($user_res)) {
            $errors[] = "No user found.";
        }

        $_SESSION['Errors'] = $errors;

        if (!empty($user_res)) {

            $stmt = $pdo->prepare("SELECT * FROM `tbl_personnel` WHERE username =:user");
            $stmt->execute(['user'=>$username]);
            $user_res = $stmt->fetch(PDO::FETCH_ASSOC);

            $hashedpass = $user_res['password'];

            if (password_verify($password, $hashedpass)) {
            
            $_SESSION['UserLogin'] = $user_res['username'];
            $_SESSION['Role'] = $user_res['role'];
            $_SESSION['UserID'] = $user_res['id'];

            $_SESSION['SuccessMessage'] = "Welcome " . $_SESSION['Role'];
            header("Location: dashboard_v2.php?ID=".$user_res['id']);
            exit();

            } else {
                $errors[] = "Incorect username or password.";
            }

        }

    }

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

    <div class="container text-center">
        <div class="row" style="margin-top: 20%;">
            <div class="col"></div>
            <div class="col-5">
            
            <p class="h3">Leave Management System</p>
                <form action="" method="post" id="login-form">
                    <div class="row mb-3 ">
                        <label class="col-sm-2 col-form-label">Username</label>
                        <div class="col-sm-10 ">
                        <input type="text" class="form-control" name="username">
                        </div>
                    </div>
                    <div class="row mb-3 ">
                        <label for="inputPassword3" class="col-sm-2 col-form-label">Password</label>
                        <div class="col-sm-10">
                        <input type="password" class="form-control" name="password">
                        </div>
                    </div>
                    <button type="submit" name="login" class="btn btn-primary">Login</button>
                </form>

            </div>
            <div class="col"></div>
        </div>
    </div>


        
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

