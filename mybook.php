<?php 
include('includes/header.php');
include('includes/dbcon.php');
include('side_bar.php');
?>
<!-- Main Content -->
        <div class="col-md-12 col-lg-12 p-4">
            <div class="row">
                <div class="col-md-12 mb-4">
                    <div class="card shadow">
                        <div class="card-header bg-primary text-white">
                            <div class="d-flex justify-content-between align-items-center">
                                <h4 class="mb-0">
                                    <i class="fas fa-history me-2"></i>Your Transactions
                                </h4>
                                <div>
                                    <a href="User_dashboad.php" class="btn btn-light">
                                    <i class="fas fa-arrow-circle-left me-2"></i>Cancel
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover table-bordered">
                                    <thead class="table-info">
                                        <tr>
                                            <th scope="col">Transaction ID</th>
                                            <th scope="col"><i class="fas fa-user-tag"></i> User ID</th>
                                            <th scope="col"><i class="fas fa-user"></i> Name</th>
                                            <th scope="col"><i class="fas fa-bookmark"></i> Book ID</th>
                                            <th scope="col"><i class="fas fa-book"></i> Book Name</th>
                                            <th scope="col"><i class="fas fa-calendar-day"></i> Issue Date</th>
                                            <th scope="col"><i class="fas fa-calendar-check"></i> Return Date</th>
                                            <th scope="col"><i class="fas fa-info-circle"></i> Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (isset($_SESSION['auth_user']['user_id'])) {
                                            $user_id = $_SESSION['auth_user']['user_id'];

                                            $sql = "SELECT Transaction_id, user_id, user_name, book_id, book_name, issue_date, return_date, status 
                                                    FROM transactions 
                                                    WHERE user_id = ? and status = 'I'";
                                            
                                            $stmt = mysqli_prepare($con, $sql);
                                            mysqli_stmt_bind_param($stmt, "i", $user_id);
                                            mysqli_stmt_execute($stmt);
                                            $result = mysqli_stmt_get_result($stmt);

                                            if ($result && mysqli_num_rows($result) > 0) {
                                                while ($row = mysqli_fetch_assoc($result)) {
                                                    $status_badge = $row["status"] === 'I' ? 
                                                        '<span class="badge bg-success">Issued</span>' : 
                                                        '<span class="badge bg-danger">Overdue</span>';
                                        ?>
                                                    <tr>
                                                        <td class="fw-bold"><?= htmlspecialchars($row["Transaction_id"]) ?></td>
                                                        <td>UID-<?= htmlspecialchars($row["user_id"]) ?></td>
                                                        <td><?= htmlspecialchars($row["user_name"]) ?></td>
                                                        <td>BID-<?= htmlspecialchars($row["book_id"]) ?></td>
                                                        <td class="text-truncate" style="max-width: 200px;"><?= htmlspecialchars($row["book_name"]) ?></td>
                                                        <td><?= date('d M Y', strtotime($row["issue_date"])) ?></td>
                                                        <td><?= date('d M Y', strtotime($row["return_date"])) ?></td>
                                                        <td><?= $status_badge ?></td>
                                                    </tr>
                                        <?php
                                                }
                                            } else {
                                                echo '<tr><td colspan="8" class="text-muted py-4">No transactions found.</td></tr>';
                                            }

                                            mysqli_stmt_close($stmt);
                                        } else {
                                            echo '<tr><td colspan="8" class="text-danger py-4">User not logged in.</td></tr>';
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>