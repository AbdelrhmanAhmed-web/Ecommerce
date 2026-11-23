<?php
    session_start();
    header("content-type:text/html;charset=UTF-8");

    if(isset($_SESSION["emp_email"]) && isset($_SESSION["emp_role"]) && $_SESSION["emp_role"]==="Admin"){
        echo '<a href="admin_signup.php" class = "add-pro-btn" target="_blank">👤➕Add Employee</a>';
    }
    else{
        echo '';
    }
?>