<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
   
    <!-- // link for custom css -->
   <link rel="stylesheet" href="css/custom.css">
</head>
<body>

    <?php session_start(); ?>
    <!-- Sidebar -->
    <div class="sidebar">

 <center> <a href="update_profile.php"><img src="images/profile/<?php echo isset($_SESSION["auth_user"]["profile_image"]) ? $_SESSION["auth_user"]["profile_image"] : 'default.png'; ?>" alt="profile" class="profile-pic"></a></center>

        <h5 id="username"><?=$_SESSION["auth_user"]["user_name"];?></h5>
        <a href="User_dashboad.php"><i class="fas fa-home"></i> Dashboard</a>
        <a href="mybook.php"><i class="fas fa-book"></i> My Books</a>
        <!-- <a href="#"><i class="fas fa-search"></i> Search Books</a> -->
        <a href="book_request.php"><i class="fas fa-book-medical"></i> Request for Book</a>
        <a href="history.php"><i class="fas fa-history"></i> Borrow History</a>
        
    </div>
 <!-- Main Content -->
 <div class="col-md-9 col-lg-10 p-4">
            <!-- Top Navigation Bar -->
            <nav class="navbar navbar-light bg-light mb-4 shadow-sm">
                <div class="container-fluid">
                    <a class="navbar-brand fw-bold text-primary" href="#">
                        <i class="fas fa-book-open me-2"></i>Library Management System
                    </a>
                    <a href="logout.php" class="btn btn-danger">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a>
                </div>
            </nav>