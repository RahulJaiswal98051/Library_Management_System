<?php
session_start();
// sessin destroy
if(!isset($_SESSION['logout_btn'])){

unset($_SESSION['auth']);
unset($_SESSION['auth_role']);
unset($_SESSION['auth_user']);
 $_SESSION['message'] = "Signout Successfully";
 header("location:index.php");
 exit(0);
}
?>