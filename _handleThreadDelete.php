<?php

session_start(); // ✅ REQUIRED to use $_SESSION
include 'db_connect.php';

if (isset($_GET['thread_id'])) {

    $thread_id = $_GET['thread_id'];
    $cat_id = $_GET['cat_id'];

    // alert thread
    $sql = "DELETE FROM threads WHERE thread_id = $thread_id";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        $_SESSION['thread_delete'] = 'success';
    } else {
       
        $_SESSION['thread_delete'] = 'error';
    }

    header("Location: threadList.php?catid=$cat_id");
    exit;
} else {
   
    $_SESSION['thread_delete'] = 'error';
    header("Location: threadList.php?catid=$cat_id");
    exit;
}


?>


                 
