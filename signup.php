<?php
session_start();
include ('navbar_index.php');
if(isset($_SESSION['auth'])){
    if(!isset($_SESSION['message'])){
        $_SESSION['message'] = "You are already Signed in..!";
    }
    header("Location: index.php");
}
?>
<body background="images/library.jpg"></body>
<div class="py-3 d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">

                <?php include('message.php');?>
                <br>
                <div class="card bg-transparent blur-navbar" style="position: relative;">
                <div class="bg-transparent text-white" style="text-align: center; margin-top: 20px;">
                
                        <h4>SignUp Form</h4>
                        <i class="fas fa-times" style="position: absolute; top: 15px; right: 15px; cursor: pointer; font-size: 1.2em;" 
   onclick="hideSignupForm()"></i>

                    </div>
                    <div class="card-body">
                        <form action="SignupCode.php" method="POST" id="signupForm">

                            <div class="form-group mb-3">
                                <label for="">Name</label>
                                <input type="text" required placeholder="Enter Your Name" name="name" class="form-control" >
                            </div>
                            <div class="form-group mb-3">
                                <label for="">Address</label>
                                <input type="text" required placeholder="Enter Your Address" name="address" class="form-control">
                            </div>
                            <div class="form-group mb-3">
                                <label for="">Email</label>
                                <input type="email" required placeholder="example@gmail.com" name="email" class="form-control" >
                            </div>
                            <div class="form-group mb-3">
                                <label for="">Password</label>
                                <input type="password" required placeholder="Enter Password" name="password" class="form-control" >
                            </div>
                            <div class="form-group mb-3">
                                <label for="">Confirm Password</label>
                                <input type="password" required placeholder="Confirm Password" name="cnfrmpassword" class="form-control" >
                            </div>
                            <div class="form-group mb-3">
                                <label for="">Profile</label>
                                <input type="file" name="profile" class="form-control" >
                            </div>
                            <div class="form-group mb-3">
                                <label for="">Status</label>
                                <input type="checkbox" name="status"  width="70px" height="70px">
                            </div>
                            <div class="form-group">
                             <center>   <button type="submit" name="signup_btn" class="btn btn-warning" >SignUp</button> </center>
                            </div>
                        </form>
                    </div>
                    <div class="bg-transparent text-white">
                        <p class="text-center">You have an account? <a href="login.php" style="color: yellow;">Login here</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function hideSignupForm() {
    const card = document.querySelector('.card.bg-transparent.blur-navbar');
    card.style.display = 'none';
}
</script>

<?php
include ('includes/footer.php');
?>
