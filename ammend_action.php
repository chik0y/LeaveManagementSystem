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


if (isset($_POST['ammend_leave'])) {
    
$stmt = $pdo->prepare("UPDATE `tbl_leave_applications` SET `days_number`= '0' WHERE id =:aydi");
$stmt->execute(['aydi'=>$id]);



$user_id = $_SESSION['UserID'];


$_SESSION['SuccessMessage'] = "Ammended successfully!";
redirect_to("dashboard_v2.php?ID=$user_id");

}

?>