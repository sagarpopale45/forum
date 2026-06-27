<?php 
header('Content-Type: application/json');

session_start();
include 'db_connect.php';

if (!isset($_POST['comment_id']) || !isset($_POST['search'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

      $comment_id = $_POST['comment_id'];
      $logged_user_id = $_SESSION['sno'];
    //   $queId = $_POST['que_id'];
      $search = $_POST['search'];

    
        

        // 🔔 Insert notification
        $owner_result = mysqli_query($conn, "SELECT * FROM `comments` WHERE comment_id = '$comment_id'");
        $owner_row = mysqli_fetch_assoc($owner_result);
        $comment_owner_id = $owner_row['comment_by'];
        // echo $comment_owner_id;
  
        // Only send notification if not liking your own thread
        if ($comment_owner_id != $logged_user_id) {
            $message = "liked your comment";
            $type = "search-comment-like";
            // $reference_id = $thread_id;

            $searchEscaped = mysqli_real_escape_string($conn, $search);

            $sql = "INSERT INTO `notifications` (user_id, from_user_id, type, reference_id, go_page_id, message, is_read)
                    VALUES ($comment_owner_id, $logged_user_id, '$type', '$comment_id', '$searchEscaped', '$message', 0)";
            $result = mysqli_query($conn, $sql);
           
            if($result){
            echo json_encode([
                "success" => true,
             
            ]);
            exit;
        }
        else{
            echo json_encode(["success" => false, "message" => "Records not Inserted"]);
        }
        }



             ?>