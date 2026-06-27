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
if(isset($_POST['messageUser']) && isset($_POST['target_id'])){
    if (isset($_POST['follow'])) {
        $stmt = $conn->prepare("INSERT IGNORE INTO user_follows (follower_id, followed_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $me, $target);
        $stmt->execute();
        $sql = "INSERT INTO `notifications` (user_id, from_user_id, type, go_page_id, message) VALUES ($target, $me, 'follow', $me, 'started following')";
        $result = mysqli_query($conn, $sql);
    } elseif (isset($_POST['unfollow'])) {
        $stmt = $conn->prepare("DELETE FROM user_follows WHERE follower_id = ? AND followed_id = ?");
        $stmt->bind_param("ii", $me, $target);
        $stmt->execute();
    }

     $search = urlencode($_POST['search'] ?? '');
     $anchor = $_POST['anchor'] ?? '';
     header("Location: messageList.php?search=$search#$anchor");
     exit;

}
if (isset($_POST['follow'])) {
    $stmt = $conn->prepare("INSERT IGNORE INTO user_follows (follower_id, followed_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $me, $target);
    $stmt->execute();
    $sql = "INSERT INTO `notifications` (user_id, from_user_id, type, go_page_id, message) VALUES ($target, $me, 'follow', $me, 'started following')";
    $result = mysqli_query($conn, $sql); 
} elseif (isset($_POST['unfollow'])) {
    $stmt = $conn->prepare("DELETE FROM user_follows WHERE follower_id = ? AND followed_id = ?");
    $stmt->bind_param("ii", $me, $target);
    $stmt->execute();
}
$search = $_POST['search'];

header("Location: searchResult.php?search=$search");
exit;
?>

