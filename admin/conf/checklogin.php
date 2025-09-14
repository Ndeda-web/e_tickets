<?php
function check_login()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // If session admin_id is not set or empty, redirect to login
    if (!isset($_SESSION['admin_id']) || strlen($_SESSION['admin_id']) == 0) {
        $_SESSION["admin_id"] = "";
        
        // Redirect to login page
        $host  = $_SERVER['HTTP_HOST'];
        $uri   = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
        $extra = "pages_login.php";
        header("Location: http://$host$uri/$extra");
        exit();
    }
}
?>
