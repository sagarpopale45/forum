<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate" />


    <!-- Bootstrap CSS (must be in <head>) -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
     integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>comment</title>
    <style>
        .comment h4,
        .comment span,
        .darker h4,
        .darker span {
            display: inline;
        }

        .comment p,
        .comment span,
        .darker p,
        .darker span {
            color: black;
            /* rgb(184, 183, 183) */
        }

        h4 {
            color: white;
            font-weight: bold;
        }

        .darker {
            /* border: 1px solid black; */
            /* float: left; */
            width: 1000px;
            -webkit-text-fill-color: black;
            border-radius: 5px;
            padding-left: 40px;
            padding-right: 30px;
            margin-left: 120px;
            padding-top: 10px;
        }

        #delete-img {
            background: url(images/delete.png);
        }
        /* .follow-btn{
            background-color: black !important;
           
        } */
        /* .followspan{
            color: white;
        } */



    </style>
</head>

<body>
<div class="main-container" style="position: relative;
    top: 112px;
    height: 100px">
    <?php
ob_start();
header("Cache-Control: no-store, no-cache, must-revalidate");

    include 'header.php';


    include 'db_connect.php';




     // alert box after comment deleted
    if (isset($_SESSION['comment_delete'])) {
        if ($_SESSION['comment_delete'] === 'success') {
            echo '
              <div class="alert alert-dismissible fade show text-white d-flex align-items-center" role="alert"
                 style="background: linear-gradient(135deg,rgb(37, 37, 37),rgb(57, 58, 57)); 
                        border: none; padding: 1rem 1.5rem;
                        height: 70px; width: 100vw; border-radius: 10px;">
                <i class="bi bi-patch-check-fill me-3" style="font-size: 1.8rem;"></i>
                <div><strong>Comment Deleted!</strong> The comment successfully deleted..</div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"
                        style="filter: invert(100%); opacity: 1; position: relative; right: 10px;"></button>
            </div>';
        } else {
            echo '
           <div class="alert alert-dismissible fade show text-white d-flex align-items-center" role="alert"
                 style="background: linear-gradient(135deg,rgb(37, 37, 37),rgb(57, 58, 57)); 
                        border: none; padding: 1rem 1.5rem;
                        height: 70px; width: 100vw; border-radius: 10px;">
                <i class="bi bi-patch-check-fill me-3" style="font-size: 1.8rem;"></i>
                <div><strong>Error!</strong> Something went wrong, comment not deleted </div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"
                        style="filter: invert(100%); opacity: 1; position: relative; right: 10px;"></button>
            </div>';
        }
        unset($_SESSION['comment_delete']); // Clear so it doesn't repeat
      }
      
     // alert box after comment posted
      if (isset($_SESSION['comment_alert'])) {
      // echo $_SESSION['comment_alert'];
      
        if ($_SESSION['comment_alert'] === 'success') {
            echo '
            <div class="alert alert-dismissible fade show text-white d-flex align-items-center" role="alert"
                 style="background: linear-gradient(135deg,rgb(37, 37, 37),rgb(57, 58, 57)); 
                        border: none; padding: 1rem 1.5rem;
                        height: 70px; width: 100vw; border-radius: 10px;">
                <i class="bi bi-patch-check-fill me-3" style="font-size: 1.8rem;"></i>
                <div><strong>comment Added!</strong> Your new comment has been successfully posted.</div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"
                        style="filter: invert(100%); opacity: 1; position: relative; right: 10px;"></button>
            </div>';
        } else {
            echo '
            <div class="alert alert-dismissible fade show text-white d-flex align-items-center" role="alert"
                 style="background: linear-gradient(135deg,rgb(37, 37, 37),rgb(57, 58, 57)); 
                        border: none; padding: 1rem 1.5rem;
                        height: 70px; width: 100vw; border-radius: 10px;">
                <i class="bi bi-patch-check-fill me-3" style="font-size: 1.8rem;"></i>
                <div><strong>Error!</strong> Something went wrong, comment not posted </div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"
                        style="filter: invert(100%); opacity: 1; position: relative; right: 10px;"></button>
            </div>';
        }
        unset($_SESSION['comment_alert']); // Clear it so it won’t show again
      }
    ?>


    <?php

    //   if(isset($_GET['commentid']) && isset($_GET['quetioner'])){
    $id = intval($_GET['threadid']);
    // echo $id;
    $que = trim($_GET['quetioner'] ?? '');
    // $que = $_GET['quetioner'];
    // $que might contain 'john_doe ' (note trailing space)
//    echo var_dump($que);


    // $thread_user_id = $_GET['thread_user_id'];

    // echo $que;
    $sql = "SELECT user_id FROM `users` WHERE user_name = '$que'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    $queId = $row['user_id'];
    
    
    // echo $row;
    // echo $queId;
    $method = $_SERVER["REQUEST_METHOD"];
    if ($method == 'POST') {
        $comm = $_POST['comment'];
        $comm_by = $_POST['sno'];
        $logged_user_id = $_SESSION['sno'];

        // echo $comm, $comm_by;

        if($comm === ''){
            echo '
            <div class="alert alert-dismissible fade show text-white d-flex align-items-center" role="alert"
                 style="background: linear-gradient(135deg,rgb(37, 37, 37),rgb(57, 58, 57)); 
                        border: none; padding: 1rem 1.5rem;
                        height: 70px; width: 100vw; border-radius: 10px;">
                <i class="bi bi-patch-check-fill me-3" style="font-size: 1.8rem;"></i>
                <div><strong>Error!</strong> '.$_SESSION['user'].' you didn\'t enterd anything, Your comment not posted.</div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"
                        style="filter: invert(100%); opacity: 1; position: relative; right: 10px;"></button>
            </div>';
        }
        else{


        $comm = str_replace("<", "&lt;", $comm);
        $comm = str_replace(">", "&gt;", $comm);

        $sql = "INSERT INTO `comments` ( `comment_content`, `comment_by`, `thread_id`, `timestamp`) VALUES ('$comm', '$comm_by', '$id', current_timestamp())";
        $result = mysqli_query($conn, $sql);
        $_SESSION['comment_alert'] = $result ? "success" : "error";

        if($result){
            
            $sql = "SELECT thread_user_id FROM `threads` WHERE thread_id = $id";
            $result = mysqli_query($conn, $sql);
            // echo mysqli_fetch_assoc($result);
            $thread_user_id = mysqli_fetch_assoc($result)['thread_user_id'];
            if($thread_user_id != $comm_by){
            $message = "replay thread";
            $type = "thread-replay";
           
            $que_safe = "'" . mysqli_real_escape_string($conn, $que) . "'";
            $sql = "INSERT INTO `notifications` 
            (user_id, from_user_id, type, reference_id, go_page_id, message) 
            VALUES ($thread_user_id, $comm_by, 'thread-replay', $id, $que_safe, 'replay thread')";

            $result = mysqli_query($conn, $sql);
            }
        }

        // Redirect to prevent resubmission on refresh
        // header("Location: " . $_SERVER['REQUEST_URI']);
        // exit;

        header("Location: thread.php?threadid=$id&quetioner=$que");
         exit;

        }

    }




    $id = $_GET['threadid'];
    $sql = "SELECT * from `threads` WHERE thread_id = $id";
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
        $id = $row['thread_id'];
        $title = $row['thread_title'];
        $desc = $row['thread_desc'];
        $thread_user_id = $row['thread_user_id'];



        echo '<div class="container my-4">
            <div class="jumbotron">
                <p class="my-3 display-5 text-dark" style="text-transform: capitalize;">' . $title . '</p>
                <hr class="my-2">
                <p class="text-dark fs-3" style="text-transform: capitalize;" style="font-family: Sans-serif">' . $desc . '</p>
                <p>Posted by: <a href="profile.php?user_id='.$thread_user_id.'" style="text-decoration: none;
                                font-weight: 600;
                                font-size: 19px;
                                color: currentColor;">' . $que . '</a></p> 
                </div>
                </div>';
    }
    
    ?>

    <div class="container">
        <?php
        if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {
            echo '<form style="width: 800px; border: 1px solid black; padding: 30px; max-height: 400px;"
            action="' . $_SERVER['REQUEST_URI'] . '" method="post">
        <h3 style="margin-bottom: 30px;">Share Your Replay Here</h3>
        <div class="mb-3">
                
            <input type="textarea" style="height: 80px;" placeholder="Replay" class="form-control display-light my-0" id="comment" name="comment"rows="3">
            <input type="hidden" name="sno" value="' . $_SESSION['sno'] . '">
            </textarea>
        </div>
        <button type="submit" class="btn btn-primary">Post</button>
        </form>';
        } else {
            echo '<div class="d-flex justify-content-between" style="width: 900px; border: 1px solid black; padding: 30px; height: auto;">
        <p class="h4">Signup to Replay</p><button class="btn btn-secondary" type="button" data-bs-toggle="modal" data-bs-target="#signupModal">Signup</button></div>';
        }
        ?>
    </div>


    <div class="container_comm" style=" height: 1000px;">
       
    <?php
$id = $_GET['threadid'];
$sql = "SELECT * FROM `comments` WHERE thread_id = $id";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    echo '<h4 class="my-4 darker" style="margin-left: 120px;"> Comments: </h4>';
} else {
    echo '<div class="card text-center" style="max-width: 500px; margin: 40px 100px; border: none; border-radius: 15px; padding: 2rem;">
        <div class="card-body">
          <h2 class="text-dark">Reply\'s Not Found</h2>
          <p class="text-muted">Sorry, comment\'s you are looking for doesn\'t exist or may have been deleted.</p>
          <a href="index.php" class="btn btn-dark mt-3" style="padding: 10px 24px; border-radius: 6px;">Return to Home</a>
        </div>
      </div>';
}

while ($row = mysqli_fetch_assoc($result)) {
    $comm = $row['comment_content'];
    $comm_time = $row['timestamp'];
    $comm_user_id = $row['comment_by'];
    $comment_id = $row['comment_id'];
    $thread_id = $row['thread_id'];

    // Get commenter name
    $user_q = mysqli_query($conn, "SELECT user_name FROM users WHERE user_id = '$comm_user_id'");
    $user = mysqli_fetch_assoc($user_q);
    $user_name = $user['user_name'];

    // Like count
    $like_result = mysqli_query($conn, "SELECT COUNT(*) AS total_likes FROM comment_likes WHERE comment_id = '$comment_id'");
    $like_data = mysqli_fetch_assoc($like_result);
    $like_count = $like_data['total_likes'];

    // Has logged-in user liked this comment?
    $logged_user_id = $_SESSION['sno'] ?? null;
    $has_liked = false;
    if ($logged_user_id) {
        $liked_result = mysqli_query($conn, "SELECT * FROM comment_likes WHERE comment_id = '$comment_id' AND user_id = '$logged_user_id'");
        $has_liked = mysqli_num_rows($liked_result) > 0;
    }

   

    // Render comment
    echo '
    <div class="darker mt-3 d-flex">';
        
    
    // Get current user’s profile image correctly
   $user_data_sql = "SELECT * FROM users WHERE user_id = '$comm_user_id'";
   $user_data_result = mysqli_query($conn, $user_data_sql);
   $current_user = mysqli_fetch_assoc($user_data_result);
   // echo $current_user['profile_image'];

   $profile_photo = !empty($current_user['profile_image']) 
       ? '' . htmlspecialchars($current_user['profile_image']) 
       : 'images/user_img2.png';


     echo '<img src="' . $profile_photo . '" style="position: relative; margin: 10px; bottom: 5px;" class="rounded-circle" width="45" height="50">';
     


    //  <h5 style="margin-left: 4px; max-width: 120px;" class="col my-0 px-0">' . htmlspecialchars($user_name) . '</h5>

        echo '<div class="user-name-date row my-1" style="width: 450px;">
            <div style="display: flex; flex-direction: row; line-height: 1;">
             <a href="profile.php?user_id='.$comm_user_id.'" style="margin-left: 4px; width: 120px; text-decoration: none; color: var(--bs-heading-color); cursor: pointer; font-size: 20px; font-weight:600;">' . htmlspecialchars($user_name) . '</a>
                <span style="height: 25px; width: 60px; position: relative; top: 4px;" class="col px-0"> - ' . $comm_time . '</span>
            </div>
            <p class="mx-1" style="margin-left: 15px;">' . htmlspecialchars($comm) . '</p>
        </div>
        <div style="display: flex; flex-direction: column; align-items: center; margin-right: 15px;">
            <img src="' . ($has_liked ? 'images/liked.png' : 'images/like.png') . '" 
                 id="like-icon-' . $comment_id . '" 
                 style="height: 30px; cursor: pointer;" 
                 onclick="likeComment(' . $comment_id . ','.$thread_id.','.$queId.')" />
            <span id="like-count-' . $comment_id . '" 
                  style="font-size: 14px; margin-top: 4px;">' . $like_count . '</span>
        </div>';
        
        if ($logged_user_id != $comm_user_id) {
            $commentPostUserId = $comm_user_id;
            $isFollowing = false;
            if ($logged_user_id  != $commentPostUserId ) {
                $stmt = mysqli_query($conn,"SELECT * FROM user_follows WHERE follower_id = '$logged_user_id ' AND followed_id = '$commentPostUserId'");
                 
                $isFollowing = $stmt->num_rows > 0;
            }
            ?>
    <form action="commentFollowUnfollow.php" method="POST" class="preserve-scroll">
    <input type="hidden" name="target_id" value="<?php echo $comm_user_id ?>">
    <input type="hidden" name="thread_id" value="<?php echo $id ?>">
    <input type="hidden" name="quetioner" value="<?php echo $que ?>">
    <?php
    echo
        
    '<button type="submit" style="position: relative; width: 87px;" class="btn btn-dark follow-btn" name="' . ($isFollowing ? 'unfollow' : 'follow') . '"><span class="followspan">'
      . ($isFollowing ? 'Unfollow' : 'Follow') .
    '</span></button>
  </form>';
        }

    // Show delete icon if comment belongs to logged-in user
    if ($logged_user_id == $comm_user_id) {
        echo '
        <form class="preserve-scroll">
        <img src="images/delete.png" 
             style="height: 30px; cursor: pointer; margin-top: 7px; margin-left: 20px;" 
             data-bs-toggle="modal" 
             data-bs-target="#confirmCommentDeleteModal" 
             data-comment-id="' . $comment_id . '" 
             thread-id="' . $id . '" 
             quetioner-name="' . htmlspecialchars($user_name) . '" />
             </form>';
    }

    echo '</div>';
}
?>
    </div>





    <?php
    include 'footer.php';
    ob_end_flush(); 

    ?>
    </div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>

setTimeout(() => {
        const alert = document.querySelector('.alert');
        if (alert) {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }
    }, 2000); // Closes alert after 5 seconds

        let currentCommentId = null;
        let currentcommentId = null;
        let currentQuetionerName = null;


        document.getElementById('confirmCommentDeleteModal').addEventListener('show.bs.modal', function(event) {
            const triggerImg = event.relatedTarget;
            currentCommentId = triggerImg.getAttribute('data-comment-id');
            currentThreadId = triggerImg.getAttribute('thread-id');
            currentQuetionerName = triggerImg.getAttribute('quetioner-name');
            currentQuetionerName = currentQuetionerName.replace('//', '').replace('/', '');
            // console.log(currentCommentId, currentQuetionerName, currentcommentId);
            // console.log(encodeURIComponent(currentQuetionerName));
        });

        document.getElementById('confirmCommentDeleteBtn').addEventListener('click', function() {
            if (currentCommentId) {
                // window.location.href = '_handleCommentdelete.php?comment_id=' + encodeURIComponent(currentCommentId)&'comment_id=' + encodeURIComponent(currentcommentId)&'quetioner_name=' + encodeURIComponent(currentQuetionerName);

                window.location.href = '_handleCommentDelete.php?comment_id=' + encodeURIComponent(currentCommentId) +
                    '&thread_id=' + encodeURIComponent(currentThreadId) +
                    '&quetioner_name=' + encodeURIComponent(currentQuetionerName);
                console.log(encodeURIComponent(currentQuetionerName))

            } else {
                window.location.href = '_handleCommentDelete.php?comment_id=' + encodeURIComponent(currentcommentId) +
                    '&quetioner_name=' + encodeURIComponent(currentQuetionerName);


            }
        });
    </script>
    <script>
       function likeComment(commentId,threadId, queId) {
    fetch("like_comment.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "comment_id=" + encodeURIComponent(commentId)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {

         
            if(data.has_liked){
              fetch("commentNotify.php", {
              method: "POST",
              headers: { "Content-Type": "application/x-www-form-urlencoded" },
              body: "comment_id=" + encodeURIComponent(commentId) + "&thread_id=" + encodeURIComponent(threadId) +
                    "&que_id=" + encodeURIComponent(queId)
            })

                  .then(response => response.json())
                  .then(data => {
                    if(data.success){
                      console.log("notification Inserted");
                    }
                    else {
                    alert(data.message || "Failed to Insert Record.");
                    }

                  });

             }



            const countElp = document.getElementById("like-count-" + commentId);
            const iconElp = document.getElementById("like-icon-" + commentId);
            if (countElp && iconElp) {
                countElp.innerText = data.new_like_count;
                iconElp.src = data.has_liked ? "images/liked.png" : "images/like.png";
            }
        } else {
            alert(data.message || "Failed to like.");
        }
    })
    .catch(error => {
        console.error("Error:", error);
    });
}
    </script>
    <script>
// Save scroll position
document.querySelectorAll('form.preserve-scroll').forEach(form => {
  form.addEventListener('submit', () => {
    sessionStorage.setItem('scrollPos', window.scrollY);
  });
});

// Restore scroll on page load
window.addEventListener('load', () => {
  const scrollPos = sessionStorage.getItem('scrollPos');
  if (scrollPos !== null) {
    window.scrollTo({ top: parseInt(scrollPos), behavior: 'auto' });
    sessionStorage.removeItem('scrollPos');
  }
});

</script>
</body>

</html>