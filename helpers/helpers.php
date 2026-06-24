<?php

if (!function_exists('sanitize')) {
    function sanitize ($data) {
        $data = htmlspecialchars($data);
        //$data = strtolower($data);
        return $data;
    } 
}

if (!function_exists('redirect_to')) {
    function redirect_to ($url) {
        header("Location: ".$url);

        return $url;
    }
}

if (!function_exists('session')) {
    function session () {
        if (empty($_SESSION['UserLogin'])) {

            header("Location: index.php");
        }
    }
}

if (!function_exists('success_flash')) {
    function success_flash($message) {
        $_SESSION['success_flash'] = $message;
    }
}

if (!function_exists('display_flash')) {
    function display_flash() {
            if (isset($_SESSION['success_flash'])) {

            echo '<div style="color: green;">'.$_SESSION['success_flash'].'</div>';
            
            unset($_SESSION['success_flash']);
        }
    }
}
?>