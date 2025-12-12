<?php
session_start();
require('includes/dbcon.php');
require('includes/header.php');


if(isset($_GET['email']) && isset($_GET['reset_token'])) {
    $email = mysqli_real_escape_string($con, $_GET['email']);
    $reset_token = mysqli_real_escape_string($con, $_GET['reset_token']);

    // Check token validity with UNIX timestamp comparison
    $current_time = time();
    $query = "SELECT * FROM users 
             WHERE email = '$email' 
             AND reset_token = '$reset_token'
             AND token_expiry > $current_time";

    $result = mysqli_query($con, $query);

    if(mysqli_num_rows($result) == 1) {
        // Show password reset form
        if(isset($_POST['updatePass_btn'])) {
            $password = mysqli_real_escape_string($con, $_POST['password']);
            $confirm_password = mysqli_real_escape_string($con, $_POST['cnfrmpassword']);

            if($password == $confirm_password) {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $update_query = "UPDATE users SET 
                                password = '$hashed_password',
                                reset_token = NULL,
                                token_expiry = NULL
                                WHERE email = '$email'";
                
                if(mysqli_query($con, $update_query)) {
                    $_SESSION['message'] = "Password updated successfully!";
                    header("Location: login.php");
                    exit();
                }
            } else {
                $_SESSION['message'] = "Passwords don't match!";
            }
        }
        ?>
 <head>  <style>
        .blur-navbar {
            backdrop-filter: blur(10px);
            background-color: rgba(255, 255, 255, 0.1);
        }
        .card {
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style></head>       
<body background="images/library.jpg">
    <br><br><br><br><br>
         <!-- <div class="py-3 d-flex align-items-center" style="background-image: url('images/library.jpg'); background-size: cover; height:630px;"> -->
         <div class="py-3 d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
                    <div class="col-md-4">
                        <?php include('message.php'); ?>
                        <div class="card bg-transparent blur-navbar" style="position: relative;">
            <div class="bg-transparent text-white" style="text-align: center; margin-top: 20px;">
                <h3>Update Password</h3>
                </div><div class="card-body">
                                <form method="POST">
                                    <!-- Include hidden input for email -->
                                    <input type="hidden" name="email" value="<?= $email ?>">
                                    <div class="form-group mb-3">
                                        <label for="password">New Password</label>
                                        <input type="password" required placeholder="Enter Password" name="password" class="form-control">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="cnfrmpassword">Confirm Password</label>
                                        <input type="password" required placeholder="Confirm Password" name="cnfrmpassword" class="form-control">
                                    </div>
                                    <div class="form-group">
                                      <center> <button type="submit" name="updatePass_btn" class="btn btn-warning ">Submit</button> </center>
                                    </div>
                                </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </body>
    </div>
        <?php
    } else {
        $_SESSION['message'] = "Invalid or expired reset link";
        header("Location: login.php");
        exit();
    }
}
require('includes/footer.php');
?>