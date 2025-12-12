<?php
session_start();
include('includes/dbcon.php');

if (isset($_POST['signup_btn'])) {
    $name = ($_POST['name']);
    $address = ($_POST['address']);
    $email = ($_POST['email']);
    $profile = ($_POST['profile']);     
    $password = ($_POST['password']);
    $cnfrmpassword = ($_POST['cnfrmpassword']);
    $status = $_POST['status'] == true ? '1' : '0';

    if ($password == $cnfrmpassword) {
        // Hash the password before storing
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Check Email
        $checkemail = "SELECT email FROM users WHERE email='$email'";
        $checkemail_run = mysqli_query($con, $checkemail);

        if (mysqli_num_rows($checkemail_run) > 0) {
            // Email already exists
            $_SESSION['message'] = "Email already exists";
            header("Location: signUp.php");
            exit(0);
        } else {
            $user_query = "INSERT INTO `users`( `name`, `address`, `email`, `password`, `role`, `profile`, `status`) VALUES ('$name', '$address', '$email','$hashed_password','User','$profile' ,'$status')";
            $user_query_run = mysqli_query($con, $user_query);

            if ($user_query_run) {
                $_SESSION['message'] = "Registered Successfully";
                header("Location: login.php");
                exit(0);
            } else {
                $_SESSION['message'] = "Something Went Wrong";
                header("Location: signUp.php");
                exit(0);
            }
        }
    } else {
        $_SESSION['message'] = "Password and Confirm Password do not match";
        header("Location: signUp.php");
        exit(0);
    }
} else {
    header("Location: signUp.php");
    exit(0);
}
