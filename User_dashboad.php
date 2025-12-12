
<?php include('side_bar.php'); ?>

    <!-- Main Content -->
   <?php include('message.php'); ?>
        <div class="dashboard-container">
            <div class="card-container">
                <div class="option-card">
                    <i class="fas fa-book fa-2x"></i>
                    <a href="mybook.php"><h5>My Books</h5></a>
                </div>
               
               
                 <!-- <div class="option-card">
                   <i class="fas fa-hourglass-half"></i>
                   <h5>Profile</h5>
                </div> -->
                <div class="option-card">
                    <i class="fas fa-book-medical fa-2x"></i>
                   <a href="book_request.php"> <h5>Request for Book</h5></a>
                </div>
                <div class="option-card">
                <i class="fas fa-hourglass-half fa-2x"></i>
                   <a href="Request_status.php"> <h5>Request Status</h5></a>
                </div> 
                <div class="option-card">
                    <i class="fas fa-history fa-2x"></i>
                    <a href="history.php"> <h5>Borrow History</h5></a>
                </div>
            </div>
        </div>
    </div>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
