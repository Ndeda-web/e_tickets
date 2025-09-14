<?php
function check_login()
{
    // Start session if not already started
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Check if client_id is set and not empty
    if (!isset($_SESSION['client_id']) || strlen($_SESSION['client_id']) == 0) {
        $_SESSION["client_id"] = ""; // Optional, you can remove this line if unnecessary

        $host = $_SERVER['HTTP_HOST'];
        $uri  = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
        $extra = "pages_login.php";

        header("Location: http://$host$uri/$extra");
        exit(); // Always call exit after header redirection
    }
}
?>
