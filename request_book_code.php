<?php
session_start();
include('includes/dbcon.php'); // Include the database connection

if(isset($_POST['request_book_btn'])) {
    $book_ids = $_POST['book_id'];
    $user_id = $_SESSION["auth_user"]["user_id"]; 
    $user_name = $_SESSION["auth_user"]["user_name"]; 
   
    foreach ($book_ids as $book_id) {
        // Fetch book title and publication
        $book_query = "SELECT title , publisher FROM books WHERE id = ?";
        $book_stmt = mysqli_prepare($con, $book_query);
        mysqli_stmt_bind_param($book_stmt, 'i', $book_id);
        $book_stmt->execute();
        $book_result = $book_stmt->get_result();
        $book_data = $book_result->fetch_assoc();
        $book_title = $book_data['title'];
        $publication = $book_data['publisher'];
        
        // Prepare the SQL statement
        $query = "INSERT INTO request (book_id, user_id, user_name, book_title, publication, request_date, status)
                  VALUES (?, ?, ?, ?, ?, NOW(), 'Pending')";
        $stmt = mysqli_prepare($con, $query);
        mysqli_stmt_bind_param($stmt, 'iisss', $book_id, $user_id, $user_name, $book_title, $publication);
        $query_run = mysqli_stmt_execute($stmt); 
    }

    if($query_run) {
        $_SESSION['message'] = 'Book Requested Successfully';
        header('Location: book_request.php');
        exit(0);
    } else {
        $_SESSION['message'] = 'Something Went Wrong';
        header('Location: book_request.php');
        exit(0);
    }
}
?>
