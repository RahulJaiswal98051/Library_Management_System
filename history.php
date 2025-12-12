<?php 
include('includes/header.php');
include('includes/dbcon.php');
include('side_bar.php')
?>


            <div class="card border-0 shadow">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">
                            <i class="fas fa-receipt me-2"></i>Transaction History
                        </h3>
                        <a href="User_dashboad.php" class="btn btn-light">
                            <i class="fas fa-arrow-circle-left me-2"></i>Cancel
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th> Transaction ID</th>
                                    <th><i class="fas fa-user-tag"></i> User ID</th>
                                    <th><i class="fas fa-user"></i> Name</th>
                                    <th> Book ID</th>
                                    <th><i class="fas fa-book"></i> Book Title</th>
                                    <th><i class="fas fa-calendar-check"></i> Issued</th>
                                    <th><i class="fas fa-calendar-times"></i> Returned</th>
                                    <th><i class="fas fa-info-circle"></i> Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (isset($_SESSION['auth_user']['user_id'])) : 
                                    $user_id = $_SESSION['auth_user']['user_id'];
                                    $sql = "SELECT Transaction_id, user_id, user_name, book_id, book_name, 
                                                   issue_date, return_date, status 
                                            FROM transactions 
                                            WHERE user_id = ? AND status = 'R'";
                                    
                                    $stmt = mysqli_prepare($con, $sql);
                                    mysqli_stmt_bind_param($stmt, "i", $user_id);
                                    mysqli_stmt_execute($stmt);
                                    $result = mysqli_stmt_get_result($stmt);
                                ?>
                                
                                <?php if ($result && mysqli_num_rows($result) > 0) : ?>
                                    <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row["Transaction_id"]) ?></td>
                                            <td><?= htmlspecialchars($row["user_id"]) ?></td>
                                            <td><?= htmlspecialchars($row["user_name"]) ?></td>
                                            <td><?= htmlspecialchars($row["book_id"]) ?></td>
                                            <td class="text-truncate" style="max-width: 200px;">
                                                <?= htmlspecialchars($row["book_name"]) ?>
                                            </td>
                                            <td><?= $row["issue_date"]?></td>
                                            <td><?=$row["return_date"]?></td>
                                            <td>
                                                <span class="badge bg-secondary">
                                                    <i class="fas fa-check-circle me-2"></i>
                                                    <?= htmlspecialchars($row["status"]) ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                
                                <?php else : ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-5 text-muted">
                                            <i class="fas fa-inbox fa-2x mb-3"></i><br>
                                            No completed transactions found
                                        </td>
                                    </tr>
                                <?php endif; ?>
                                
                                <?php mysqli_stmt_close($stmt); ?>
                                
                                <?php else : ?>
                                    <tr>
                                        <td colspan="8" class="text-center text-danger py-5">
                                            <i class="fas fa-exclamation-triangle fa-2x mb-3"></i><br>
                                            Authentication required
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>