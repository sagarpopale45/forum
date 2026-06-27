<?php
session_start();
include 'db_connect.php';



if(isset($_GET['notif'])){
    $currentUserId = $_SESSION['sno'] ?? 0;
    $notifId = $_GET['notif'];
    // echo $notifId;
    
$sql = "SELECT * FROM `notifications` WHERE id = $notifId";
$result = mysqli_query($conn, $sql);
$type = mysqli_fetch_assoc($result)['type'];
echo $type;

// Mark the notification as read
$markRead = $conn->prepare("UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?");
$markRead->bind_param("ii", $notifId, $currentUserId);
$markRead->execute();

if($type == "message"){
$fromUserId = $_GET['from'] ?? 0;

header("Location: message.php?chat_with=" . $fromUserId);
exit;

}

else if($type == "thread-like"){
    $catId = $_GET['catid'] ?? 0;
    // echo $catId;
    header("Location: threadList.php?catid=" . $catId);
    exit;
}

else if($type == "comment-like"){
    $threadId = $_GET['threadid'] ?? 0;
    $queId = $_GET['queid'] ?? 0;

    $sql = "SELECT * FROM `users` WHERE user_id = $queId";
    $result = mysqli_query($conn, $sql);
    $queName = mysqli_fetch_assoc($result)['user_name'] ?? "unvalid quetioner";
    header("Location: thread.php?threadid=$threadId&quetioner=$queName");
    exit;
}

else if($type == "follow"){
    $profileId = $_GET['profileid'] ?? 0;
    header("Location: profile.php?user_id=$profileId");
    exit;
}

else if($type == "search-thread-like" || $type == "search-comment-like"){
    $search = $_GET['search'] ?? 0;
    // echo $catId;
    header("Location: searchResult.php?search=" . $search);
    exit;
}

else if($type == "thread-replay"){
    $threadId = $_GET['threadid'];
    $quetioner = $_GET['quetioner'];
    // echo $threadId, $quetioner;
    header("Location: thread.php?threadid=$threadId&quetioner=$quetioner");
    exit;
}
else{
    header("Location: index.php");
    exit;
}




}
else{
    header("Location: index.php");
    exit;
}
