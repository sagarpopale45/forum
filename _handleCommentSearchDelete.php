<?php



session_start(); // ✅ REQUIRED to use $_SESSION
include 'db_connect.php';

if (isset($_GET['comment_id'])) {

    $comment_id = $_GET['comment_id'];
    $search = $_GET['search'];

    // alert comment
    $sql = "DELETE FROM comments WHERE comment_id = $comment_id";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        $_SESSION['thread_delete'] = 'success';
        $showAlert = ' Your comment has been deleted.';
    } else {
        $_SESSION['thread_delete'] = 'error';
        $showAlert = ' Something went wrong, comment not deleted.';

    }

    header("Location: searchResult.php?search=$search&alert=$showAlert");

    exit;
} 

    else {
    $showAlert = ' Something went wrong, Try again later.';
       $_SESSION['thread_delete'] = 'error';
    header("Location: searchResult.php?search=$search&alert=$showAlert");
    exit;
}


?>


                 
