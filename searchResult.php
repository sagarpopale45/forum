<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />

    <!-- <link rel="stylesheet" href="style.css"> -->
    <title>SearchResult
    </title>
    <style>
        .jumbotron{
            background-color: #e9ecef;
            /* border: 1px solid black !important; */
            color: black;
            /* box-shadow: white; */
        }
        a{
            text-decoration: none;
            color: black;
        }
        h5 a:hover{
            text-decoration: underline;
        }
    </style>

</head>

<body>

    <?php
    ob_start();
    include 'db_connect.php';
    include 'header.php';



  //alert box login or signup
  if (isset($_SESSION['login_alert'])) {
    $alertType = $_SESSION['login_alert'];

    if ($alertType === "success") {
        echo '
        <div class="alert alert-dismissible fade show text-white d-flex align-items-center" role="alert"
           style="background: linear-gradient(135deg, rgb(37, 37, 37), rgb(57, 58, 57));
                  border: none;
                  padding: 1rem 1.5rem;
                  height: 70px;
                  width: 100vw;
                  position: relative;
                  top: 102px;">
          <i class="bi bi-patch-check-fill me-3" style="font-size: 1.8rem;"></i>
          <div><strong>Success! </strong>  ' . htmlspecialchars($_GET['alert']) . '</div>
          <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"
                  style="filter: invert(100%); opacity: 1; position: relative; right: 10px;"></button>
      </div>';
    } elseif ($alertType === "error") {
        echo '
       <div class="alert alert-dismissible fade show text-white d-flex align-items-center" role="alert"
           style="background: linear-gradient(135deg, rgb(37, 37, 37), rgb(57, 58, 57));
                  border: none;
                  padding: 1rem 1.5rem;
                  height: 70px;
                  width: 100vw;
                  position: relative;
                  top: 102px;">
          <i class="bi bi-patch-check-fill me-3" style="font-size: 1.8rem;"></i>
          <div><strong>Error!</strong> ' . htmlspecialchars($_GET['alert']) . '</div>
          <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"
                  style="filter: invert(100%); opacity: 1; position: relative; right: 10px;"></button>
      </div>';
    } elseif ($alertType === "logout") {
        echo '
         <div class="alert alert-dismissible fade show text-white d-flex align-items-center" role="alert"
           style="background: linear-gradient(135deg, rgb(37, 37, 37), rgb(57, 58, 57));
                  border: none;
                  padding: 1rem 1.5rem;
                  height: 70px;
                  width: 100vw;
                  position: relative;
                  top: 102px;">
          <i class="bi bi-patch-check-fill me-3" style="font-size: 1.8rem;"></i>
          <div><strong>Success! </strong>' . htmlspecialchars($_GET['alert']) . '</div>
          <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"
                  style="filter: invert(100%); opacity: 1; position: relative; right: 10px;"></button>
      </div>';
    }   
    // Clear the alert
    unset($_SESSION['login_alert']);
}



    ?>
    <div class="container" style="position: relative;
    top: 100px;  height: 1000px;
">
    
    

    <?php

if(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true){
if (isset($_SESSION['thread_delete'])) {
    if ($_SESSION['thread_delete'] === 'success') {
        echo '
          <div class="alert alert-dismissible fade show text-white d-flex align-items-center" role="alert"
             style="background: linear-gradient(135deg,rgb(37, 37, 37),rgb(57, 58, 57)); 
                    border: none; padding: 1rp 1.5rp;
                    height: 70px; width: 100vw; border-radius: 10px; position: relative;
    right: 145px;">
            <i class="bi bi-patch-check-fill me-3" style="font-size: 1.8rp;"></i>
            <div><strong>Success!</strong> '.$_SESSION['user'].' '.$_GET['alert'].'</div>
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
    unset($_SESSION['thread_delete']); // Clear so it doesn't repeat
  }
    


    $query = $_GET['search'];
    $logged_in_user_id = $_SESSION['sno'];
  
    // checking if query is empty
    if(empty($query)){
        $redirectTo = $_SERVER['HTTP_REFERER'] ?? 'index.php';
        header("Location: $redirectTo");
        exit;
    }

    // search for users

    $sql = "SELECT * FROM `users` WHERE user_name LIKE '%$query%'";
    $result = mysqli_query($conn, $sql);
    echo '<h1 class="h3 fw-bold d-flex gap-2 mx-2" style="height: 34px; margin-top: 30px;">
    Search Results of Users For 
    <p class="display-6 mx-2" style="position: relative;
    bottom: 10px;">"' . htmlspecialchars($query) . '"</p>
   </h1>';
    
    
    
    $found = false;

    while ($row = mysqli_fetch_assoc($result)) {
        $id = $row['user_id'];
        $user_name = $row['user_name'];
        $user_id = $row['user_id'];
        // echo "sagar";
        $user_login_time = $row['timestamp'];
        

        if($user_name == $logged_in_user_id){

        }
        else{
            $found = true;
      
        
            echo ' <div class="darker my-3 d-flex">';
                  // Get current user’s profile image correctly
   $user_data_sql = "SELECT * FROM users WHERE user_id = '$id'";
   $user_data_result = mysqli_query($conn, $user_data_sql);
   $current_user = mysqli_fetch_assoc($user_data_result);
   // echo $current_user['profile_image'];

   // logic for follow unfollow button 
   $isFollowing = false;
   if ($logged_in_user_id != $user_id ) {
       $stmt = mysqli_query($conn,"SELECT * FROM user_follows WHERE follower_id = '$logged_in_user_id' AND followed_id = '$user_id'");
       $isFollowing = $stmt->num_rows > 0;
   }

   $profile_photo = !empty($current_user['profile_image']) 
       ? '' . htmlspecialchars($current_user['profile_image']) 
       : 'images/user_img2.png';


     echo '<img src="' . $profile_photo . '" style="position: relative; margin: 6px; bottom: 5px;" class="rounded-circle" width="45" height="50">';
     
               echo '<div class="user-name-date row my-1" style="width: 450px;">
                    <div style="display: flex;
                                align-itmes: center;
                                flex-direction: row;
                                line-height: 1;
                                position: relative;
                                top: 10px;">
                        <a style="margin-left: 4px; max-width: 150px; font-size: 20px; font-weight: 600; text-decoration: none; color: var(--bs-heading-color);" class="col my-0 px-0" href="profile.php?user_id='.$id.'">' . htmlspecialchars($user_name) . '</a>';
                        
                        //checking if user gets is id
                        if($logged_in_user_id != $user_id){
                        echo '<form action="searchFollowUnfollow.php" method="POST" class="preserve-scroll"">
                        <input type="hidden" name="target_id" value="' . $user_id. '">
                        <input type="hidden" name="search" value="' .$query. '">
                            
                        <button type="submit" style="position: relative; width: 87px; bottom: 10px;" class="btn btn-dark follow-btn" name="' . ($isFollowing ? 'unfollow' : 'follow') . '">'
                        . ($isFollowing ? 'Unfollow' : 'Follow') .
                        '</button>
                    </form>';
                        }
                        else{
                            echo '
                                
                            <a type="button" href="profile.php?user_id='.$user_id.'" style="position: relative; width: 87px; height: 39px; bottom: 10px;" class="btn btn-dark"> You
                            </a>
                        ';
                        }
                   echo '</div>
                
                </div>
                </div>';
        // <div style="display: flex; flex-direction: column; align-items: center; margin-right: 15px; margin-top: 5px;">
        //     <img src="' . ($has_liked ? 'images/liked.png' : 'images/like.png') . '" 
        //          id="like-icon-' . $comment_id . '" 
        //          style="height: 30px; cursor: pointer;" 
        //          onclick="likeComment(' . $comment_id . ')" />
        //     <span id="like-count-' . $comment_id . '" 
        //           style="font-size: 14px; margin-top: 4px;">' . $like_count . '</span>
        // </div>';
        }
    

    }
    if (!$found) {
        echo '<div class="card text-center" style="max-width: 500px; margin: 0px; position: relative; right: 50px; border: none; border-radius: 15px; padding: 2rp;">
        <div class="card-body">
          
          <h2 class="text-dark">User\'s Not Found</h2>
          <p class="text-muted">Sorry, Users\'s you are looking for doesn\'t exist.</p>
          
        </div>
      </div>
      ';
    }


    // search for threads
    
    $sql = "SELECT * FROM `threads` WHERE thread_title LIKE '%$query%'";
    $result = mysqli_query($conn, $sql);

    
    echo '<h1 class="h3 fw-bold d-flex gap-2 my-3 mx-2">
        Search Results of Threads For 
        <p class="display-6 mx-2"  style="position: relative;
    bottom: 10px;">"' . htmlspecialchars($query) . '"</p>
    </h1>';
    
    $found = false;
    
    while ($row = mysqli_fetch_assoc($result)) {
        $id = $row['thread_id'];
        // $count++;
        $title = $row['thread_title'];
        $desc = $row['thread_desc'];
        $thread_user_id = $row['thread_user_id'];
        $thread_time = $row['timestamp'];
        $found = true;
    
        // Get user name
        $user_sql = "SELECT user_name FROM users WHERE user_id = '$thread_user_id'";
        $user_result = mysqli_query($conn, $user_sql);
        $user_row = mysqli_fetch_assoc($user_result);
        $user_name = $user_row['user_name'];
    
        // Like count
        $like_result = mysqli_query($conn, "SELECT COUNT(*) AS total_likes FROM thread_likes WHERE thread_id = $id");
        $like_data = mysqli_fetch_assoc($like_result);
        $like_count = $like_data['total_likes'];
    
        // Like check
        $logged_in_user_id = $_SESSION['sno'] ?? null;
        $has_liked = false;
        if ($logged_in_user_id) {
            $liked_result = mysqli_query($conn, "SELECT * FROM thread_likes WHERE thread_id = $id AND like_user_id = '$logged_in_user_id'");
            $has_liked = mysqli_num_rows($liked_result) > 0;
        }
        // <h5 class="my-0">' . htmlspecialchars($user_name) . '</h5>


       // folllow btn logic 
        $isFollowing = false;
        if ($logged_in_user_id != $thread_user_id ) {
            $stmt = mysqli_query($conn,"SELECT * FROM user_follows WHERE follower_id = '$logged_in_user_id' AND followed_id = '$thread_user_id'");
            $isFollowing = $stmt->num_rows > 0;
        }
    
        echo '
        <div class="media d-flex mb-3">';
              // Get current user’s profile image correctly
            $user_data_sql = "SELECT * FROM users WHERE user_id = '$thread_user_id'";
            $user_data_result = mysqli_query($conn, $user_data_sql);
            $current_user = mysqli_fetch_assoc($user_data_result);
            // echo $current_user['profile_image'];

            $profile_photo = !empty($current_user['profile_image']) 
                ? '' . htmlspecialchars($current_user['profile_image']) 
                : 'images/user_img2.png';


                echo '<img src="' . $profile_photo . '" style="position: relative; margin: 10px;" class="rounded-circle" width="45" height="50">';
                
     
           echo  '<div class="mt-2" style="display: inline-block;">
                <div class="d-flex align-items-start justify-content-between w-100">
    <!-- User info and thread -->
    <div style="display: flex; flex-direction: column; line-height: 1; width: 200px; gap: 3px;">
    <a href="profile.php?user_id='.
    $thread_user_id.'"  style="margin-bottom: 0; text-decoration: none; color: var(--bs-heading-color); cursor: pointer; font-size: 20px; font-weight:600;">'.$user_name.'</a>
        <p class="my-0">' . htmlspecialchars($title) . '</p>
    </div>

    <p class="my-0 mx-2" style="width: 200px;">- ' . $thread_time . '</p>

    <!-- Right-side icons: like and delete -->
    <div class="d-flex align-items-center" style="gap: 20px; margin-left: auto;">
        <!-- Like icon + count -->
        <div style="display: flex; flex-direction: column;">
            <img src="' . ($has_liked ? 'images/liked.png' : 'images/like.png') . '" 
                id="like-icon-' . $id . '" 
                style="height: 30px; cursor: pointer;" 
              onclick="likeThread(' . $id . ', ' . htmlspecialchars(json_encode($query), ENT_QUOTES, 'UTF-8') . ')">

            <span id="like-count-' . $id . '" style="font-size: 14px; margin-top: 4px; margin-left: 11px;">' . $like_count . '</span>
        </div>';
        
        if($logged_in_user_id != $thread_user_id){

    echo '<form action="searchFollowUnfollow.php" method="POST" class="preserve-scroll"">
    <input type="hidden" name="target_id" value="' . $thread_user_id. '">
    <input type="hidden" name="search" value="' .$query. '">
        
    <button type="submit" style="position: relative; width: 87px; bottom: 10px;" class="btn btn-dark follow-btn" name="' . ($isFollowing ? 'unfollow' : 'follow') . '">'
      . ($isFollowing ? 'Unfollow' : 'Follow') .
    '</button>
  </form>';
        }
        else{
            echo ' <form class="preserve-scroll">
                     <img src="images/delete.png" 
                        style="height: 30px; cursor: pointer; position: relative; left: 20px; bottom: 10px;" 
                        data-bs-toggle="modal" data-bs-target="#confirmThreadDeleteModal" 
                        data-thread-id="'. $id .'" 
                        search = "'.$query.'"
                     />
                   </form>';
        }
       
   echo ' </div>
</div>

                <a class="text-secondary" style="text-decoration: none; display: block; position: relative; bottom: 10px;" 
                   href="thread.php?threadid=' . $id . '&quetioner=' . htmlspecialchars($user_name) . '">Reply</a>
            </div>
        </div>';
    }
    
    if (!$found) {
        echo '<div class="card text-center" style="max-width: 500px; margin: 0px; position: relative; right: 50px; border: none; border-radius: 15px; padding: 2rp;">
        <div class="card-body">
          
          <h2 class="text-dark">Threads\'s Not Found</h2>
          <p class="text-muted">Sorry, thread\'s you are looking for doesn\'t exist or may have been deleted.</p>
          
        </div>
      </div>
      ';
    }

    
    // 🔎 Search in COMMENTS
    $sql = "SELECT * FROM `comments` WHERE comment_content LIKE '%$query%'";
    $result = mysqli_query($conn, $sql);
    $noResult = true;

        echo '<h1 class="h3 fw-bold d-flex gap-2 my-3 mx-2">
        Search Results of Comments For 
        <p class="display-6 mx-2" style="position: relative;
    bottom: 10px;">"' . htmlspecialchars($_GET['search']) . '"</p>
      </h1>';

     

    while ($row = mysqli_fetch_assoc($result)) {
        $comment = $row['comment_content'];
        $time = $row['timestamp'];
        $comment_id = $row['comment_id'];
        $thread_id = $row['thread_id'];
        $comment_by = $row['comment_by'];
        $noResult = false;

        // Get commenter name
        $user_q = mysqli_query($conn, "SELECT user_name FROM users WHERE user_id = '$comment_by'");
        $user = mysqli_fetch_assoc($user_q);
        $user_name = $user['user_name'];

        // Like count
        $like_result = mysqli_query($conn, "SELECT COUNT(*) AS total_likes FROM comment_likes WHERE comment_id = '$comment_id'");
        $like_data = mysqli_fetch_assoc($like_result);
        $like_count = $like_data['total_likes'];
    
        // Like check
        $logged_user_id = $_SESSION['sno'] ?? null;
        $has_liked = false;
        if ($logged_user_id) {
            $liked_result = mysqli_query($conn, "SELECT * FROM comment_likes WHERE comment_id = '$comment_id' AND user_id = '$logged_user_id'");
            $has_liked = mysqli_num_rows($liked_result) > 0;
        }

        // <h5 class="my-0">' . htmlspecialchars($user_name) . '</h5>


        echo '
        <div class="media d-flex mb-3">';
             // Get current user’s profile image correctly
            $user_data_sql = "SELECT * FROM users WHERE user_id = '$comment_by'";
            $user_data_result = mysqli_query($conn, $user_data_sql);
            $current_user = mysqli_fetch_assoc($user_data_result);
            // echo $current_user['profile_image'];

            $profile_photo = !empty($current_user['profile_image']) 
                ? '' . htmlspecialchars($current_user['profile_image']) 
                : 'images/user_img2.png';


                echo '<img src="' . $profile_photo . '" style="position: relative; margin: 10px;" class="rounded-circle" width="45" height="50">';
                
            echo '<div class="mt-2" style="display: inline-block;">
                <div class="d-flex align-items-start justify-content-between w-100">
    <!-- User info and thread -->
    <div style="display: flex; flex-direction: column; line-height: 1; width: 200px; gap: 3px;">
    <a href="profile.php?user_id='.$comment_by.'" style="width: 120px; text-decoration: none; color: var(--bs-heading-color); cursor: pointer; font-size: 20px; font-weight: 600;">' . htmlspecialchars($user_name) . '</a>
        
        <a class="my-0" style="text-decoration: none; display: block; color: var(--bs-heading-color);" 
         href="thread.php?threadid=' . $thread_id . '&quetioner=' . htmlspecialchars($user_name) . '">' . htmlspecialchars($comment) . '</a>
    </div>

    <p class="my-0 mx-2" style="width: 200px;">- ' . $time . '</p>

    <!-- Right-side icons: like and delete -->
    <div class="d-flex align-items-center" style="gap: 20px; margin-left: auto;">
        <!-- Like icon + count -->
        <div style="display: flex; flex-direction: column; align-items: center;">
            <img src="' . ($has_liked ? 'images/liked.png' : 'images/like.png') . '" 
                id="like-icon-' . $comment_id . '" 
                style="height: 30px; cursor: pointer;" 
                onclick="likeComment(' . $comment_id . ',' . htmlspecialchars(json_encode($query), ENT_QUOTES, 'UTF-8') . ')">
            <span id="like-count-' . $comment_id . '" style="font-size: 14px; margin-top: 4px;">' . $like_count . '</span>
        </div>

        <!-- Delete icon (only if user owns the thread) -->
        ' . (($_SESSION['sno'] ?? null) == $comment_by ? '
        <img src="images/delete.png" 
             style="height: 30px; cursor: pointer; position: relative; left: 20px; bottom: 10px;" 
             data-bs-toggle="modal" data-bs-target="#confirmCommentDeleteModal" 
             data-comment-id="' . $comment_id . '" search="'.$query.'" />' : '') . '
    </div>';
      if ($logged_user_id != $comment_by) {
            $commentPostUserId = $comment_by;
            $isFollowing = false;
            if ($logged_user_id  != $commentPostUserId ) {
                $stmt = mysqli_query($conn,"SELECT * FROM user_follows WHERE follower_id = '$logged_user_id ' AND followed_id = '$commentPostUserId'");
                 
                $isFollowing = $stmt->num_rows > 0;
            }
            ?>
    <form action="searchFollowUnfollow.php" method="POST" class="preserve-scroll">
    <input type="hidden" name="target_id" value="<?php echo $comment_by ?>">
    <input type="hidden" name="search" value="<?php echo $query ?>">
    <?php
    echo
        
    '<button type="submit" style="position: relative; width: 87px; left: 20px;" class="btn btn-dark follow-btn" name="' . ($isFollowing ? 'unfollow' : 'follow') . '"><span class="followspan">'
      . ($isFollowing ? 'Unfollow' : 'Follow') .
    '</span></button>
  </form>';
        }
echo '</div>

                
            </div>
        </div>';
         }

    // ❗ No matches
    if ($noResult) {
         // Comment by ' . htmlspecialchars($user_name) . '
         echo '<div class="card text-center" style="max-width: 500px; margin: 0px; position: relative; right: 50px; border: none; border-radius: 15px;">
         <div class="card-body">
           
           <h2 class="text-dark">Comment\'s Not Found</h2>
           <p class="text-muted">Sorry, comment\'s you are looking for doesn\'t exist or may have been deleted.</p>
           
         </div>
       </div>
       ';
    }
    ?>
</div>

    <?php
    }
    else{
        echo '<div class="card text-center" style="    max-width: 500px;
                        margin: 0px;
                        position: relative;
                        left: 400px;
                        top: 250px;
                        border: none;
                        border-radius: 15px">
        <div class="card-body">
          
          <h2 class="text-dark">You are not Loged in</h2>
          <p class="text-muted">Sorry, you can\'t see search results untill you  log in, Signup to see search results.</p>
          <button class="btn mx-2 fw-normal bg-dark" style="color: white; border-radius: 10px;" id="btn" type="button" data-bs-toggle="modal" data-bs-target="#signupModal">Signup</button>
        </div>
      </div>
      ';
    }
    include 'footer.php';
    ob_end_flush();
    ?>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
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

<script>
function likeThread(threadId, search) {
    console.log(threadId,search)
    fetch("like_thread.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "thread_id=" + threadId
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {

         
             //inserting in notifications
             if(data.has_liked){
              fetch("searchThreadNotify.php", {
              method: "POST",
              headers: { "Content-Type": "application/x-www-form-urlencoded" },
              body: "thread_id=" + encodeURIComponent(threadId) +
                    "&search=" + encodeURIComponent(search)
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


         











            const countElp = document.getElementById("like-count-" + threadId);
            const iconElp = document.getElementById("like-icon-" + threadId);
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
     function likeComment(commentId, search) {
    fetch("like_comment.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "comment_id=" + commentId
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {

            //inserting in notifications
            if(data.has_liked){
              fetch("searchCommentNotify.php", {
              method: "POST",
              headers: { "Content-Type": "application/x-www-form-urlencoded" },
              body: "comment_id=" + encodeURIComponent(commentId) +
                    "&search=" + encodeURIComponent(search)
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
    //  script for delete thread
    let currentThreadId = null;
    let currentSearch = null;
  
    document.getElementById('confirmThreadDeleteModal').addEventListener('show.bs.modal', function (event) {
      const triggerImg = event.relatedTarget;
      currentThreadId = triggerImg.getAttribute('data-thread-id');
      currentSearch = triggerImg.getAttribute('search');
      
      
      currentSearch = currentSearch.replace('/','');
      
    });

    document.getElementById('confirmThreadDeleteBtn').addEventListener('click', function () {
      if (currentThreadId) {
        // window.location.href = '_handleCommentdelete.php?comment_id=' + encodeURIComponent(currentCommentId)&'thread_id=' + encodeURIComponent(currentThreadId)&'quetioner_name=' + encodeURIComponent(currentQuetionerName);

        window.location.href = '_handleThreadSearchDelete.php?thread_id=' + encodeURIComponent(currentThreadId) +
                       '&search=' + encodeURIComponent(currentSearch); 
      }
      else{
        window.location.href = '_handleThreadDelete.php?search=' + encodeURIComponent(currentSearch);


      }
    });
    </script>
    <script>
    //  script for comment thread
    let Search = null;
    let currentCommentId = null;

  
    document.getElementById('confirmCommentDeleteModal').addEventListener('show.bs.modal', function (event) {
      const triggerImg = event.relatedTarget;
      currentCommentId = triggerImg.getAttribute('data-comment-id');
      Search = triggerImg.getAttribute('search');
      
      
      Search = Search.replace('/','');
      
    });

    document.getElementById('confirmCommentDeleteBtn').addEventListener('click', function () {
      if (currentCommentId) {
        // window.location.href = '_handleCommentdelete.php?comment_id=' + encodeURIComponent(currentCommentId)&'thread_id=' + encodeURIComponent(currentThreadId)&'quetioner_name=' + encodeURIComponent(currentQuetionerName);

        window.location.href = '_handleCommentSearchDelete.php?comment_id=' + encodeURIComponent(currentCommentId) +
                       '&search=' + encodeURIComponent(Search); 
      }
      else{
        window.location.href = '_handleCommentSearchDelete.php?search=' + encodeURIComponent(Search);


      }
    });
</script>


<script>
// Save scroll position on form submit
document.querySelectorAll('form.preserve-scroll').forEach(form => {
  form.addEventListener('submit', () => {
    sessionStorage.setItem('scrollPos', window.scrollY);
  });
});

// Restore scroll position on page load
window.addEventListener('load', () => {
  const scrollPos = sessionStorage.getItem('scrollPos');
  if (scrollPos !== null) {
    window.scrollTo({ top: parseInt(scrollPos), behavior: 'auto' });
    sessionStorage.removeItem('scrollPos'); // remove if you want this only once
  }
});
</script>


</html>