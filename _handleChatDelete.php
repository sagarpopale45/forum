<?php
// session_start();
include 'db_connect.php';
if (isset($_GET['chat_id'])) {
    $chatId = intval($_GET['chat_id']);
    
    $chat_user_id = intval($_GET['chat_user_id']);

    echo $chat_user_id, $chatId;
    
    $sql = "DELETE  FROM `messages` WHERE message_id= '$chatId'";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        $_SESSION['message_delete'] = 'success';
    } else {
       
        $_SESSION['message_delete'] = 'error';
    }

        
        header("Location: message.php?chat_with=$chat_user_id");
        exit();

    
    
} else {
    $chat_user_id = intval($_GET['chat_user_id']);
  
    header("Location: message.php?chat_with=$chat_user_id");
    exit();


}
?>


                 
