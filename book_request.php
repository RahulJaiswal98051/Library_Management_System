<?php 
include('side_bar.php');
include('includes/dbcon.php');
include('Admin/includes/scripts.php');  
?>

<div class="main-panel">
    <div class="content-wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                <?php include('message.php'); ?>
                    <div class="card shadow mb-3">
                        <div class="card-header bg-primary d-flex justify-content-between align-items-center">
                            <h3 class="mb-0"><i class="fas fa-hand-paper mr-2"></i>Request Book</h3>
                            <a href="User_dashboad.php" class="btn btn-light">
                                    <i class="fas fa-arrow-circle-left me-2"></i>Cancel
                                    </a>
                        </div>
                        <div class="card-body">
                            <form action="request_book_code.php" method="POST" onsubmit="return validateForm()">
                               

                                <!-- Book Entries -->
                                <div id="book-entries">
                                    <div class="row book-entry">
                                        <div class="col-md-4">
                                            <label>Book ID</label>
                                            <input type="text" name="book_id[]" class="form-control" required placeholder="Enter Book ID">
                                        </div>
                                        <div class="col-md-1 d-flex align-items-end">
                                            <button type="button" class="btn btn-danger remove-entry">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-md-12">
                                        <button type="submit" name="request_book_btn" class="btn btn-primary me-2">
                                            <i class="fas fa-paper-plane me-2"></i>Submit Request
                                        </button>
                                        <button type="button" class="btn btn-info" id="add-more">
                                        <i class="fas fa-plus-circle me-2"></i><i class="fas fa-book me-2"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Search Results Table -->
                    <div class="card shadow">
                        <div class="card-header">
                            <h4 class="card-title"><i class="fas fa-search mr-2"></i>Available Books</h4>
                        </div>
                        <div class="card-body p-0">
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <div class="input-group p-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                                        </div>
                                        <input type="text" 
                                               class="form-control" 
                                               id="searchInput" 
                                               placeholder="Search by book title, author, or ISBN...">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="table-container" style="max-height: 600px; overflow-y: auto;">
                                <table class="table table-bordered table-hover mb-0">
                                    <thead class="table-info sticky-top">
                                        <tr>
                                            <th class="bg-info text-dark">Book ID</th>
                                            <th class="bg-info text-dark">Title</th>
                                            <th class="bg-info text-dark">Author</th>
                                            <th class="bg-info text-dark">ISBN</th>
                                            <th class="bg-info text-dark">Availability</th>
                                        </tr>
                                    </thead>
                                    <tbody id="bookTable">
                                        <?php
                                        $sql = "SELECT * FROM books";
                                        $result = mysqli_query($con, $sql);
                                        while ($row = mysqli_fetch_assoc($result)) {
                                            $availability = $row["stock"] > 0 
                                                ? '<span class="badge badge-success">Available</span>' 
                                                : '<span class="badge badge-danger">Out of Stock</span>';
                                        ?>
                                        <tr>
                                            <td><?= $row["id"] ?></td>
                                            <td><?= $row["title"] ?></td>
                                            <td><?= $row["author"] ?></td>
                                            <td><?= $row["isbn"] ?></td>
                                            <td><?= $availability ?></td>
                                        </tr>
                                        <?php } ?>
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

<?php include('Admin/includes/scripts.php'); ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Live search functionality
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('#bookTable tr');

        rows.forEach(row => {
            let text = row.innerText.toLowerCase();
            row.style.display = text.includes(filter) ? '' : 'none';
        });
    });

    // Add more book entry fields
    document.getElementById('add-more').addEventListener('click', function() {
        let bookEntries = document.getElementById('book-entries');
        let newEntry = document.createElement('div');
        newEntry.classList.add('row', 'book-entry');
        newEntry.innerHTML = `
            <div class="col-md-4">
                <label>Book ID</label>
                <input type="text" name="book_id[]" class="form-control" required placeholder="Enter Book ID">
            </div>
            <div class="col-md-1 d-flex align-items-end">
                <button type="button" class="btn btn-danger remove-entry">
                    <i class="fas fa-minus"></i>
                </button>
            </div>
        `;
        bookEntries.appendChild(newEntry);
    });

    // Remove book entry field
    document.getElementById('book-entries').addEventListener('click', function(event) {
        if (event.target.closest('.remove-entry')) {
            event.target.closest('.book-entry').remove();
        }
    });

    // Form validation
    function validateForm() {
        let userId = document.getElementById('user_id').value.trim();
        let bookIds = document.querySelectorAll('input[name="book_id[]"]');
        
        if (!userId) {
            alert("Requester ID is required.");
            return false;
        }

        let allValid = Array.from(bookIds).every(input => input.value.trim() !== "");
        if (!allValid) {
            alert("All Book ID fields must be filled.");
            return false;
        }

        return true;
    }
});
</script>
