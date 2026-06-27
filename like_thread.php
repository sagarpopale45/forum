<?php
header('Content-Type: application/json');

session_start();
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $thread_id = (int) $_POST['thread_id'];
    $user_id = $_SESSION['sno'];

    // Check if already liked
    $result = mysqli_query($conn, "SELECT * FROM thread_likes WHERE thread_id = $thread_id AND like_user_id = $user_id");

    if (mysqli_num_rows($result) > 0) {
        // Unlike
        $likeResult = mysqli_query($conn, "DELETE FROM thread_likes WHERE thread_id = $thread_id AND like_user_id = $user_id");
        $liked = false;
    } else {
        // Like      
        $likeResult = mysqli_query($conn, "INSERT INTO thread_likes (thread_id, like_user_id) VALUES ($thread_id, $user_id)");
        $liked = true;

      
}

    // get updated like count
    $like_result = mysqli_query($conn, "SELECT COUNT(*) AS total_likes FROM thread_likes WHERE thread_id = $thread_id");
    $like_data = mysqli_fetch_assoc($like_result);

    echo json_encode([
        "success" => true,
        "has_liked" => $liked,
        //  "thread_id" => $thread_id,
        "new_like_count" => $like_data['total_likes']
    ]);
    exit;
}

echo json_encode(["success" => false, "message" => "Invalid request"]);
