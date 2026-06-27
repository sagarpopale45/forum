<?php
ob_start();
session_start();
include 'header.php';
include 'db_connect.php'; // your DB connection
include 'delete_chat.php';


$loggedInUserId = $_SESSION['sno'];
// $chatUserId = isset($_GET['chat_with']) ? (int)$_GET['chat_with'] : null;
if(isset($_GET['chat_with'])){
$chatUserId = isset($_GET['chat_with']) ? (int)$_GET['chat_with'] : null;

}
else{
$chatUserId = isset($_POST['chat_with']) ? (int)$_POST['chat_with'] : null;

}

// Fetch user to chat with
if ($chatUserId) {
    $stmt = $conn->prepare("SELECT user_name, profile_image FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $chatUserId);
    $stmt->execute();
    $chatUser = $stmt->get_result()->fetch_assoc();
    if (!$chatUser) {
        die("User not found.");
    }
}

// Fetch messages
$messages = [];
if ($chatUserId) {
    $stmt = $conn->prepare("
        SELECT * FROM messages 
        WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?)
        ORDER BY timestamp ASC
    ");
    $stmt->bind_param("iiii", $loggedInUserId, $chatUserId, $chatUserId, $loggedInUserId);
    $stmt->execute();
    $messages = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

// Send message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message'])) {
    $msg = trim($_POST['message']);
    if (!empty($msg)) {
        
        $msg = mysqli_real_escape_string($conn, $msg); // Escape string for safety
        $sql = "INSERT INTO `messages` (`sender_id`, `receiver_id`, `message`, `timestamp`) 
                VALUES ($loggedInUserId, $chatUserId, '$msg', current_timestamp())";
        $result = mysqli_query($conn, $sql);
        
        if (!$result) {
            die("SQL Error: " . mysqli_error($conn));
        }
        

        $type = "message";
        $notify = $conn->prepare("
            INSERT INTO notifications (user_id, from_user_id, type, message)
            VALUES (?, ?, ?, ?)
            ");
$notify->bind_param("iiss",
  $chatUserId,
  $loggedInUserId,
  $type,
  $msg
);

$notify->execute();


        header("Location: message.php?chat_with=$chatUserId");

        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate" />


    <!-- Bootstrap CSS (must be in <head>) -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
     integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<title>
<?php if (isset($chatUser)) {
    echo 'Chat with ' . htmlspecialchars($chatUser['user_name']);
} else {
    echo 'Chat';
} 


?>
</title>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f7f9;
            margin: 0;
            padding: 0;
        }
        .chat-container {
            max-width: 800px;
            margin: 50px auto;
            background: #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 10px;
            overflow: hidden;
        }
        .chat-header {
            /* background:rgb(169, 189, 208); */
            color: #fff;
            padding: 20px;
            font-size: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .chat-header img {
            cursor: pointer;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            /* object-fit: cover; */
        }
        .chat-header a{
            text-decoration: none;
            font-size: 20px;
            cursor: pointer;
            font-weight: 60px;
            color: white;
        }
        .chat-messages {
            padding: 20px;
            height: 400px;
            overflow-y: auto;
            background: #f9f9f9;
            border-bottom: 0.2px solid rgb(94, 93, 93);

        }
        .message {
            margin-bottom: 15px;
            max-width: 70%;
            padding: 10px 15px;
            border-radius: 15px;
            position: relative;
            font-size: 14px;
        }
        .message.you {
            background: #dcf8c6;
            margin-left: auto;
            border-bottom-right-radius: 0;
        }
        .message.them {
            background: #fff;
            margin-right: auto;
            border-bottom-left-radius: 0;
            border: 1px solid #ddd;
        }
        .timestamp {
            font-size: 10px;
            color: #888;
            margin-top: 4px;
            text-align: right;
        }
        .chat-input {
            display: flex;
            padding: 15px;
            background: #f1f1f1;
            border-top: 1px solid #ddd;
        }
        .chat-input input[type="text"] {
            flex: 1;
            padding: 10px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 20px;
            outline: none;
        }
         .chat-input button {
            /* background-color: white;
            border: black; */
            padding: 10px 20px;
            margin-left: 10px;
            border-radius: 20px;
            cursor: pointer;
        } 
         .btn-delete{
            position: relative;
            left: 41vw;
            bottom: 14px;
            font-size: 12px;
            border: none;
            background-color: revert-layer;
        }
         

        
    </style>
</head>
<body>
    <?php 
             //alert box when user follows
             
             if (isset($_SESSION['is_following'])) {
                 if ($_SESSION['is_following'] === 'success') {
                     echo '
                     <div class="alert alert-dismissible fade show text-white d-flex align-items-center" role="alert"
                     style="background: linear-gradient(135deg,rgb(37, 37, 37),rgb(57, 58, 57)); 
                    border: none; padding: 1rp 1.5rp;
                    height: 70px; width: 100vw; border-radius: 10px; position: relative;
                    top: 50px;">
                    <i class="bi bi-patch-check-fill me-3" style="font-size: 1.8rp;"></i>
                    <div><strong>Success!</strong>'.$_GET['alert'].'</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"
                    style="filter: invert(100%); opacity: 1; position: relative; right: 10px;"></button>
                    </div>';
                } else {
                    echo '
                    <div class="alert alert-dismissible fade show text-white d-flex align-items-center" role="alert"
                    style="background: linear-gradient(135deg,rgb(37, 37, 37),rgb(57, 58, 57)); 
                    border: none; padding: 1rp 1.5rp;
                    height: 70px; width: 100vw; border-radius: 10px;">
            <i class="bi bi-patch-check-fill me-3" style="font-size: 1.8rp;"></i>
            <div><strong>Error!</strong> '.$_GET['alert'].'</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"
                    style="filter: invert(100%); opacity: 1; position: relative; right: 10px;"></button>
                    </div>';
                }
                unset($_SESSION['is_following']); // Clear so it doesn't repeat
            }
            
            
            $isFollowing = false;
                if ($loggedInUserId != $chatUserId) {
                    $stmt = mysqli_query($conn,"SELECT * FROM user_follows WHERE follower_id = '$loggedInUserId' AND followed_id = '$chatUserId'");
                    $isFollowing = $stmt->num_rows > 0;
                }
            ?>

<?php if($isFollowing): ?>
    <div class="chat-container bg-dark" style="margin-top: 60px;">
    
    <div class="chat-header">
        <a href="<?php echo $chatUser['profile_image'] ?>"><img src="<?= htmlspecialchars($chatUser['profile_image'] ?? 'default.png') ?>" alt="Profile"> </a>
       <a href="profile.php?user_id=<?php echo $chatUserId; ?>"> <?=  htmlspecialchars($chatUser['user_name']); ?></a>
    </div>

    <div class="chat-messages">
        <?php foreach ($messages as $msg): ?>
            <?php
                $message = $msg['message'];
                $message_time = $msg['timestamp'];

                $sql = "SELECT * FROM `messages` WHERE message ='$message' AND timestamp ='$message_time'";
                $result = mysqli_query($conn, $sql);
                $row = mysqli_fetch_assoc($result);

                // echo $row['message_id'];
                ?>
   
            <div class="message <?= $msg['sender_id'] == $loggedInUserId ? 'you' : 'them' ?>">
                <?= htmlspecialchars($message) ?>
                <div class="timestamp"><?= $message_time ?></div>
            </div>
            <?php if($msg['sender_id'] == $loggedInUserId ) : ?>
            <button type="submit" class="btn btn-delete" data-bs-toggle="modal" data-bs-target="#confirmChatDeleteModal"
                data-chat-id=<?php echo $row['message_id']; ?> 
                chat-user-id = <?php echo $chatUserId; ?> >
                     Delete Chat
                </button>
                <?php endif; ?>
         

        <?php endforeach; ?>
    </div>
 <?php 
 
    echo '
    <form method="post" class="chat-input">
        <input type="text" name="message" placeholder="Type a message..." required autocomplete="off">
        <button type="submit" class="btn btn-dark">Send</button>
    </form>';
 

  
?>
</div>
<?php else: ?>
    <div class="card text-center" style="max-width: 500px;
                    margin: 0px;
                    position: relative;
                    left: 500px;
                    top: 300px;
                    border: none;
                    border-radius: 15px;">
        <div class="card-body">
        <!-- logic to fetch user name through user_id   -->
         <?php
         $sql = "SELECT user_name FROM `users` WHERE user_id = '$chatUserId'";
         $result = mysqli_query($conn, $sql);
         $row = mysqli_fetch_assoc($result);
         $chatUser = $row['user_name'];
         ?>
          <h2 class="text-dark">You are not Following <a type="button" href="profile.php?user_id=<?php echo $chatUserId ?>" class="text-decoration-none text-secondary"><?php echo $chatUser ?></a></h2>
          <p class="text-dark">Sorry, you can't chat untill you follow.</p>
          
          <!-- follow btn adding -->
          <form action="chatFollowUnfollow.php" method="POST">
            <input type="hidden" name="target_id" value="<?php echo $chatUserId ?>">
            <input type="hidden" name="chat_with" value="<?php echo $chatUserId ?>">
           
        
                <button type="submit" style="position: relative; width: 87px; left: 20px;" class="btn btn-dark follow-btn" name="follow">
                    <span class="followspan">Follow</span>
                </button>
            </form>
         
        </div>
      </div>

<?php endif; ?>
<?php
ob_end_flush();
include 'footer.php';
?>

</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script> 
    
    let currentChatId = null;
    let currentChatUserId = null;
  
    document.getElementById('confirmChatDeleteModal').addEventListener('show.bs.modal', function (event) {
      const triggerImg = event.relatedTarget;
      currentChatId  = triggerImg.getAttribute('data-chat-id');
      currentChatUserId = triggerImg.getAttribute('chat-user-id');

      console.log(currentChatId, currentChatUserId)
      
     
      
    });

    document.getElementById('confirmChatDeleteBtn').addEventListener('click', function () {
      if (currentChatId ) {


        window.location.href = '_handleChatDelete.php?chat_id=' + encodeURIComponent(currentChatId ) +
                       '&chat_user_id=' + encodeURIComponent(currentChatUserId); 
      }
      else{
        window.location.href = '_handleChatDelete.php?chat_user_id=' + encodeURIComponent(currentChatUserId);


      }
    });
    </script>
<script>
    // Scroll chat to bottom on page load
    window.onload = function () {
        const chatBox = document.querySelector('.chat-messages');
        if (chatBox) {
            chatBox.scrollTop = chatBox.scrollHeight;
        }
    };
</script>
<script>
     setTimeout(() => {
        const alert = document.querySelector('.alert');
        if (alert) {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }
    }, 2000); // Closes alert after 5 seconds
</script>

<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> -->

    

</html>
