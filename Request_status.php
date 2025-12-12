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
                            <i class="fas fa-hourglass-half me-2"></i>Request Status
                        </h4>
                        <div>
                            <a href="User_dashboad.php" class="btn btn-light">
                            <i class="fas fa-arrow-circle-left me-2"></i>Cancel
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
<div class="table-responsive" style="max-height: 400px; overflow-y: auto;">

                        <table class="table table-striped table-hover table-bordered">
                            <thead class="table-info">
                                <tr>
                                    <th scope="col">RID</th>
                                    <th scope="col">UID</th>
                                    <th scope="col">User Name</th>
                                    <th scope="col">BID</th>
                                    <th scope="col">Book Name</th>
                                    <th scope="col">Publication</th>
                                    <th scope="col">Request Date</th>
                                    <th scope="col">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $user_id = $_SESSION['auth_user']['user_id'];
                                $sql = "SELECT request_id, user_id, user_name, book_id, book_title, publication, request_date, status FROM request WHERE user_id = ?";
                                $stmt = mysqli_prepare($con, $sql);

                                if ($stmt) {
                                    mysqli_stmt_bind_param($stmt, "i", $user_id);
                                    mysqli_stmt_execute($stmt);
                                    $result = mysqli_stmt_get_result($stmt);

                                    $row_count = mysqli_num_rows($result); // Count the number of rows returned
                                    echo "Number of records: " . $row_count . "<br>"; // Debugging output
                                    
                                    if ($row_count > 0) {
                                        while ($row = mysqli_fetch_assoc($result)) {
                                            
                                            ?>
                                            <tr>
                                                <td class="fw-bold"><?= htmlspecialchars($row["request_id"]) ?></td>
                                                <td>UID-<?= htmlspecialchars($row["user_id"]) ?></td>
                                                <td><?= htmlspecialchars($row["user_name"]) ?></td>
                                                <td>BID-<?= htmlspecialchars($row["book_id"]) ?></td>
                                                <td class="text-truncate" style="max-width: 200px;"><?= htmlspecialchars($row["book_title"]) ?></td>
                                                <td><?= htmlspecialchars($row["publication"]) ?></td>
                                                <td><?= date('d M Y', strtotime($row["request_date"])) ?></td>
                                                <td><?= htmlspecialchars($row["status"]) ?></td>
                                            </tr>
                                        <?php
                                        }
                                    } else {
                                        echo '<tr><td colspan="8" class="text-muted py-4">No transactions found.</td></tr>';
                                    }

                                    mysqli_stmt_close($stmt);
                                } else {
                                    echo '<tr><td colspan="8" class="text-danger py-4">Error preparing statement.</td></tr>';
                                }

                                mysqli_close($con);
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>
