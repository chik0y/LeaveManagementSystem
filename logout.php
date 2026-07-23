<?php 

include_once("connection/connection.php");
include("helpers/helpers.php");
session_start();


unset($_SESSION['UserLogin']);
unset($_SESSION['Role']);

redirect_to("index_v2.php");


?>