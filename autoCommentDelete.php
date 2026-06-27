<?php
// include 'db_connect.php';

// $thread_sql = "SELECT * FROM `threads`";
// $thread_result = mysqli_query($conn, $thread_sql);
// $comment_sql = "SELECT * FROM `comments`";
// $comment_result = mysqli_query($conn, $comment_sql);

// // $arr = array();

// while($thread_row = mysqli_fetch_assoc($thread_result)){

// while($comment_row = mysqli_fetch_assoc($comment_result)){
  
//     if($thread_row['thread_id'] === $comment_row['thread_id']){
//         echo $comment_row['thread_id']."Thread Existssssssssssssssssssssssssssssssssssssssssssssssssssssss";
//         echo "<br>";
       
//         // break;

//     }else{
//         echo $comment_row['thread_id']."Thread Not Exist";;
//         echo "<br>";
//         // break;
//     }
// }
// }





include 'db_connect.php';

// Delete comments where thread_id doesn't exist in threads table
$sql = "DELETE FROM `comments` WHERE `thread_id` NOT IN (SELECT `thread_id` FROM `threads`)";
if (mysqli_query($conn, $sql)) {
    echo "Orphan comments deleted successfully.";
} else {
    echo "Error: " . mysqli_error($conn);
}




?>