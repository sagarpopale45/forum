<?php



session_start(); // ✅ REQUIRED to use $_SESSION
include 'db_connect.php';

if (isset($_GET['thread_id'])) {

    $thread_id = $_GET['thread_id'];
    $search = $_GET['search'];

    // alert thread
    $sql = "DELETE FROM threads WHERE thread_id = $thread_id";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        $_SESSION['thread_delete'] = 'success';
        $showAlert = ' Your thread has been deleted.';
    } else {
        $_SESSION['thread_delete'] = 'error';
        $showAlert = ' Something went wrong, Thread not deleted.';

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


                 
