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

$stmt = $pdo->prepare("DELETE FROM `tbl_personnel` WHERE id=:aydi");
$stmt->execute(['aydi'=>$id]);

$_SESSION['SuccessMessage'] = "Personnel deleted successfully!";
redirect_to("view_personnel.php?ID=$id");


?>


