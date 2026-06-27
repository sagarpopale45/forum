<?php 
header('Content-Type: application/json');
session_start();
include 'db_connect.php';

if (!isset($_POST['thread_id']) || !isset($_POST['search'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

 
    //   $thread_id = $_POST['thread_id'];
      $user_id = $_SESSION['sno'];
      $thread_id = intval($_POST['thread_id']);
      $search = trim($_POST['search']);


    // $catId = 1;
    // $thread_id = 161;
        // 🔔 Insert notification
        $owner_result = mysqli_query($conn, "SELECT * FROM `threads` WHERE thread_id = '$thread_id'");
        $owner_row = mysqli_fetch_assoc($owner_result);
        $thread_owner_id = $owner_row['thread_user_id'];
        // echo $thread_owner_id;
  
        // Only send notification if not liking your own thread
        if ($thread_owner_id != $user_id) {
            $message = "liked your thread";
            $type = "search-thread-like";
            // $reference_id = $thread_id;
            $searchEscaped = mysqli_real_escape_string($conn, $search);

            $sql = "INSERT INTO `notifications` (user_id, from_user_id, type, reference_id, go_page_id, message, is_read)
                    VALUES ($thread_owner_id, $user_id, '$type', '$thread_id', '$searchEscaped', '$message', 0)";
            $result = mysqli_query($conn, $sql);
            // mysqli_num_rows($result);
            // echo var_dump($result);
            if($result){
            echo json_encode([
                "success" => true,
                // "has_liked" => $liked,
                //  "thread_id" => $thread_id,
                 "message" => "Records Inserted"
            ]);
            exit;
        }
        else{
            echo json_encode(["success" => false, "message" => "Records not Inserted"]);
            exit;
        }
        }
  

             ?>