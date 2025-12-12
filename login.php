<?php
session_start();
include('navbar_index.php');

if(isset($_SESSION['auth'])) {
    if(!isset($_SESSION['message'])) {
        $_SESSION['message'] = "You are already logged in..!";
    }
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .blur-navbar {
            backdrop-filter: blur(10px);
            background-color: rgba(255, 255, 255, 0.1);
        }
        .card {
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body background="images/library.jpg">
<div class="py-3 d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <?php include('message.php'); ?>
                
                <br><br><br><br>

                <div class="card bg-transparent blur-navbar" style="position: relative;">
<div class="bg-transparent text-white" style="text-align: center; margin-top: 20px;">


<h3 id="formHeading">Login Form</h3>
<i class="fas fa-times" style="position: absolute; top: 15px; right: 15px; cursor: pointer; font-size: 1.2em;" 
   onclick="hideLoginForm()"></i>

                    </div>

                    <div class="card-body">
                        <!-- Login Form -->
                        <form action="loginCode.php" method="POST" id="loginForm">
                            <div class="form-group mb-4">
                                <label>Email</label>
                                <input type="email" required placeholder="example@gmail.com" name="email" class="form-control">
                            </div>
                            <div class="form-group mb-3">
                                <label>Password</label>
                                <input type="password" required placeholder="Enter Password" name="password" class="form-control">
                            </div>
                            <div class="form-group">
                                <center><button type="submit" name="login_btn" class="btn btn-warning">Login</button></center>
                            </div>
                        </form>

                        <!-- Forgot Password Form -->
                        <div id="forgotPasswordForm" style="display: none;">
                            <form action="forgotCode.php" method="POST">
                                <div class="form-group mb-4">
                                    <label>Email</label>
                                    <input type="email" required placeholder="Enter your email" name="email" class="form-control">
                                </div>
                                <div class="form-group">
                                    <center>
                                        <button type="submit" name="forgot_btn" class="btn btn-warning">Submit</button>
                                        
                                    </center>
                                </div>
                            </form>
                        </div>

                        <div class="bg-transparent text-white">
                            <p class="text-center">
                                Don't have an account? <a href="signup.php" style="color: yellow;">SignUp Here</a><br>
                                <a href="#" id="forgotPasswordLink" onclick="toggleForgotPassword(true)" 
                                   style="color: yellow; display: block; margin-top: 10px;">
                                    Forgot Password?
                                </a>
                            </p>
                        </div>

                        <script>
function hideLoginForm() {
    const card = document.querySelector('.card.bg-transparent.blur-navbar');
    card.style.display = 'none';
}

function toggleForgotPassword(showForgotForm) {

                                const loginForm = document.getElementById('loginForm');
                                const forgotForm = document.getElementById('forgotPasswordForm');
                                const forgotLink = document.getElementById('forgotPasswordLink');
                                const card = document.querySelector('.card.bg-transparent.blur-navbar');
                                const formHeading = document.getElementById('formHeading');

                                if (showForgotForm) {
                                    // Show forgot password form
                                    loginForm.style.display = 'none';
                                    forgotForm.style.display = 'block';
                                    forgotLink.style.display = 'none';
                                    formHeading.textContent = 'Reset Password';
                                } else {
                                    if (forgotForm.style.display === 'block') {
                                        // Return to login form
                                        loginForm.style.display = 'block';
                                        forgotForm.style.display = 'none';
                                        forgotLink.style.display = 'block';
                                        formHeading.textContent = 'Login Form';
                                    } else {
                                        // Close the popup
                                        card.style.display = 'none';
                                    }
                                }
                            }
                        </script>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>
</body>
</html>
