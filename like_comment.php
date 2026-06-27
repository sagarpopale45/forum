<?php
header('Content-Type: application/json');


session_start();
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $comment_id = (int) $_POST['comment_id'];
    $user_id = $_SESSION['sno'];

    // Check if already liked
    $result = mysqli_query($conn, "SELECT * FROM comment_likes WHERE comment_id = '$comment_id' AND user_id = '$user_id'");
    
    if (mysqli_num_rows($result) > 0) {
        // Unlike
        mysqli_query($conn, "DELETE FROM comment_likes WHERE comment_id = '$comment_id' AND user_id = '$user_id'");
        $liked = false;
    } else {
        // Like
        mysqli_query($conn, "INSERT INTO comment_likes (comment_id, user_id) VALUES ('$comment_id', '$user_id')");
        $liked = true;
    }

    // New like count
    $like_result = mysqli_query($conn, "SELECT COUNT(*) AS total_likes FROM comment_likes WHERE comment_id = '$comment_id'");
    $like_data = mysqli_fetch_assoc($like_result);
    
    echo json_encode([
        "success" => true,
        "has_liked" => $liked,
        "new_like_count" => $like_data['total_likes']
    ]);
    exit;
}

echo json_encode(["success" => false, "message" => "Invalid request"]);
