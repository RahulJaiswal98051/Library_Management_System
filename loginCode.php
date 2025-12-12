<?php
session_start();
include('includes/dbcon.php');

if(isset($_POST['login_btn']))
{
    $email = ($_POST['email']);
    $password = ($_POST['password']);

    // Check the email and hashed password
    $login_query="SELECT * FROM users WHERE email='$email' LIMIT 1";
    $login_query_run= mysqli_query($con, $login_query);

    if(mysqli_num_rows($login_query_run)> 0 )
    {
        $data = mysqli_fetch_assoc($login_query_run);
        $hashed_password = $data['password'];

        // Verify the password
        if (password_verify($password, $hashed_password)) {
            $user_id = $data['id'];
            $user_name = $data['name'];
            $user_email = $data['email'];
            $role= $data['role'];
            $profile_image = $data['profile']; // Retrieve profile image

            $_SESSION['auth']=true;
            $_SESSION['auth_role']=$role;
            $_SESSION['auth_user'] = [
                'user_id' => $user_id,
                'user_name' => $user_name,
                'user_email' => $user_email,
                'profile_image' => $profile_image, // Add profile image to session
                'user_role' => $role
            ];

            error_log(print_r($_SESSION, true)); // Debugging: Log session variables

            if($_SESSION['auth_role']=="Admin")
            {
                $_SESSION['message'] = "Welcome to Admin Pannel";
                header("Location: Admin/index.php");    // Redirect to admin dashboard
                exit(0);
            }
            elseif($_SESSION['auth_role']=='User')
            {
                $_SESSION['message'] = "Signin Successfully!";
                header("Location:User_dashboad.php"); // Redirect to user dashboard
                exit(0);
            }
            elseif($_SESSION['auth_role']=='Librarian')
            {
                $_SESSION['message'] = "Welcome to Librarian Pannel";
                header("Location: Librarian/index.php");    // Redirect to librarian dashboard
                exit(0);
            }
        } else {
            $_SESSION['message'] = "Invalid Email and Password";
            header("Location: login.php");
            exit(0);
        }
    }
    else
    {
        $_SESSION['message'] = "Invalid Email and Password";
        header("Location: login.php");
        exit(0);
    }
}
else{
    $_SESSION['message'] = "Plz first the Register!";
    header("Location: signup.php");
    exit(0);
}
?>
