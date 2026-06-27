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
    $stmt->execute();
} elseif (isset($_POST['unfollow'])) {
    $stmt = $conn->prepare("DELETE FROM user_follows WHERE follower_id = ? AND followed_id = ?");
    $stmt->bind_param("ii", $me, $target);
    $stmt->execute();
}

header("Location: profile.php?user_id=$target");
exit;
