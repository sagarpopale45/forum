<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['sno'], $_POST['target_id'])) {
    exit("Access denied.");
}

$me = $_SESSION['sno'];
$target = intval($_POST['target_id']);

if ($me == $target) {
    exit("You can't follow yourself.");
}

if (isset($_POST['follow'])) {
    $stmt = $conn->prepare("INSERT IGNORE INTO user_follows (follower_id, followed_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $me, $target);
    
    
} 
$stmt = $conn->prepare("INSERT IGNORE INTO user_follows (follower_id, followed_id) VALUES (?, ?)");
$stmt->bind_param("ii", $me, $target);

//sql to access target user name
$sql = "SELECT user_name FROM `users` WHERE user_id = '$target'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$chatUser = $row['user_name'];

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        $_SESSION['is_following'] = "success";
        $showAlert = ' You started following '.$chatUser.', Now you can chat.';
    } else {
        $_SESSION['is_following'] = "error";
        $showAlert = ' Something went wrong, Try again later.';
    }
} else {
    $_SESSION['is_following'] = "error";
    $showAlert = ' Something went wrong, Try again later.';
}


// $chatUserId = $_POST['chat_with'];

header("Location: message.php?chat_with=$target&alert=$showAlert");
exit;
?>

