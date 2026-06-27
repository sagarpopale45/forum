<?php
session_start();
include 'db_connect.php';
if (isset($_GET['comment_id'])) {
    $commentId = intval($_GET['comment_id']);
    $threadId = intval($_GET['thread_id']);
    // $quetionerName = trim($_GET['quetioner_name']);
    // echo $threadId, $commentId, $quetionerName;

    // echo $quetionerName;

    //query to fetch quetioner
    $sql = "SELECT thread_user_id FROM `threads` WHERE thread_id = '$threadId'";
    $result = mysqli_query($conn, $sql);
    $thread_user_id =  mysqli_fetch_assoc($result)['thread_user_id'];
    echo $thread_user_id;
    // $quetionerName =  str_replace('','%20',$quetionerName);
    // echo $quetionerName;
    
    //query to get user
    $usersql = "SELECT user_name FROM `users` WHERE user_id = '$thread_user_id'";
    $userresult = mysqli_query($conn, $usersql);
    $row = mysqli_fetch_assoc($userresult);
    $quetionerName = $row['user_name'];
    // echo $row['user_name'];

    $sql = "DELETE  FROM `comments` WHERE comment_id= '$commentId'";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        $_SESSION['comment_delete'] = 'success';
    } else {
       
        $_SESSION['comment_delete'] = 'error';
    }


        header("Location: thread.php?threadid=$threadId&quetioner= $quetionerName");
        exit();

    
    
} else {
    $quetionerName = trim($_GET['quetioner_name']);
    $threadId = intval($_GET['thread_id']);

   
    header("Location: thread.php?threadid=$threadId&quetioner= $quetionerName");
    exit();


}
?>


                 
