
<?php
ob_start(); // buffer output
// session_start(); // only if not already started
include 'header.php';
include 'db_connect.php';


    //sql for auto delete comments which thread not found
    $sql = "DELETE FROM `comments` WHERE `thread_id` NOT IN (SELECT `thread_id` FROM `threads`)";
    mysqli_query($conn, $sql);


// rest of your logic...

$id = $_GET['catid'];
$method = $_SERVER["REQUEST_METHOD"];

if ($method === 'POST') {
    $thread_title = str_replace(["<", ">"], ["&lt;", "&gt;"], $_POST['title']);
    $thread_desc = str_replace(["<", ">"], ["&lt;", "&gt;"], $_POST['desc']);
    $user_id = $_POST['sno'];

    if($thread_title === '' || $thread_desc === ''){
      echo '
      <div class="alert alert-dismissible fade show text-white d-flex align-items-center" role="alert"
           style="background: linear-gradient(135deg,rgb(37, 37, 37),rgb(57, 58, 57));
                  border: none; padding: 1rem 1.5rem;
                  height: 70px; width: 100vw; border-radius: 10px;">
          <i class="bi bi-patch-check-fill me-3" style="font-size: 1.8rem;"></i>
          <div><strong>Error!</strong> '.$_SESSION['user'].' you didn\'t enterd anything, Your thread not posted.</div>
          <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"
                  style="filter: invert(100%); opacity: 1; position: relative; right: 10px;"></button>
      </div>';
  }
  else{
    $sql = "INSERT INTO `threads` (`thread_title`, `thread_desc`, `thread_cat_id`, `thread_user_id`, `timestamp`)
            VALUES ('$thread_title', '$thread_desc', '$id', '$user_id', current_timestamp())";
    $result = mysqli_query($conn, $sql);

    $_SESSION['thread_alert'] = $result ? "success" : "error";

    // Redirect to prevent resubmission on refresh
    header("Location: " . $_SERVER['REQUEST_URI']);
    exit;
  }
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ThreadList</title>

  <!-- Remove integrity & crossorigin -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-BxctjogfCbnZpzNruEJ0QbYYZ+0X4VklwvEn2ogNVf18FgXzNkAo+CN0GH9+5pTZ"
      crossorigin="anonymous">
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">



  <style>
    * { margin: 0; padding: 0; }
    body { width: 100vw; }
    #login:hover { text-decoration: underline; }
  </style>
</head>
<body>
<div class="main-container" style="position: relative; top: 100px;">

<?php

//alert box login or signup
if (isset($_SESSION['login_alert'])) {
    $alertType = $_SESSION['login_alert'];

    if ($alertType === "success") {
        echo '
        <div class="alert alert-dismissible fade show text-white d-flex align-items-center" role="alert"
           style="background: linear-gradient(135deg,rgb(37, 37, 37),rgb(57, 58, 57));
                  border: none; padding: 1rem 1.5rem;
                  height: 70px; width: 100vw; border-radius: 10px;">
          <i class="bi bi-patch-check-fill me-3" style="font-size: 1.8rem;"></i>
          <div><strong>Success! </strong>  ' . htmlspecialchars($_GET['alert']) . '</div>
          <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"
                  style="filter: invert(100%); opacity: 1; position: relative; right: 10px;"></button>
      </div>';
    } elseif ($alertType === "error") {
        echo '
       <div class="alert alert-dismissible fade show text-white d-flex align-items-center" role="alert"
           style="background: linear-gradient(135deg,rgb(37, 37, 37),rgb(57, 58, 57));
                  border: none; padding: 1rem 1.5rem;
                  height: 70px; width: 100vw; border-radius: 10px;">
          <i class="bi bi-patch-check-fill me-3" style="font-size: 1.8rem;"></i>
          <div><strong>Error!</strong> ' . htmlspecialchars($_GET['alert']) . '</div>
          <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"
                  style="filter: invert(100%); opacity: 1; position: relative; right: 10px;"></button>
      </div>';
    } elseif ($alertType === "logout") {
        echo '
         <div class="alert alert-dismissible fade show text-white d-flex align-items-center" role="alert"
           style="background: linear-gradient(135deg,rgb(37, 37, 37),rgb(57, 58, 57));
                  border: none; padding: 1rem 1.5rem;
                  height: 70px; width: 100vw; border-radius: 10px;">
          <i class="bi bi-patch-check-fill me-3" style="font-size: 1.8rem;"></i>
          <div><strong>Success! </strong>' . htmlspecialchars($_GET['alert']) . '</div>
          <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"
                  style="filter: invert(100%); opacity: 1; position: relative; right: 10px;"></button>
      </div>';
    }

    // Clear the alert
    unset($_SESSION['login_alert']);
}

// alert box for thread delete
if (isset($_SESSION['thread_delete'])) {
  if ($_SESSION['thread_delete'] === 'success') {
      echo '
        <div class="alert alert-dismissible fade show text-white d-flex align-items-center" role="alert"
           style="background: linear-gradient(135deg,rgb(37, 37, 37),rgb(57, 58, 57));
                  border: none; padding: 1rem 1.5rem;
                  height: 70px; width: 100vw; border-radius: 10px;">
          <i class="bi bi-patch-check-fill me-3" style="font-size: 1.8rem;"></i>
          <div><strong>Thread Deleted!</strong> '.$_SESSION['user'].' your thread successfully deleted..</div>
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
          <div><strong>Error!</strong> Something went wrong, Thread not deleted </div>
          <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"
                  style="filter: invert(100%); opacity: 1; position: relative; right: 10px;"></button>
      </div>';
  }
  unset($_SESSION['thread_delete']); // Clear so it doesn't repeat
}
if (isset($_SESSION['thread_alert'])) {
// echo $_SESSION['thread_alert'];

  if ($_SESSION['thread_alert'] === 'success') {
      echo '
      <div class="alert alert-dismissible fade show text-white d-flex align-items-center" role="alert"
           style="background: linear-gradient(135deg,rgb(37, 37, 37),rgb(57, 58, 57));
                  border: none; padding: 1rem 1.5rem;
                  height: 70px; width: 100vw; border-radius: 10px;">
          <i class="bi bi-patch-check-fill me-3" style="font-size: 1.8rem;"></i>
          <div><strong>Thread Added!</strong> '.$_SESSION['user'].' Your new thread has been successfully posted.</div>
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
          <div><strong>Error!</strong> Something went wrong, Thread not posted </div>
          <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"
                  style="filter: invert(100%); opacity: 1; position: relative; right: 10px;"></button>
      </div>';
  }
  unset($_SESSION['thread_alert']); // Clear it so it won’t show again
}




$id = $_GET['catid'];
$sql = "SELECT * FROM `categories` WHERE `_id` = $id";
  $result = mysqli_query($conn, $sql);

  while ($row = mysqli_fetch_assoc($result)) {
    $_name = $row['_name'];
    $_desc = $row['_desc'];

    echo '<div class="container">
    <div class="jumbotron my-5 jumbotron-fluid">
        <h1 class="display-4"><b>Welcome To ' . $_name . ' Threads</b></h1>
        <p class="text-secondary">' . $_desc . '</p>
        <hr class="my-4">
        <h5>Rules for Threads: </h5>
        <p class="bold text-secondary">Be respectful: Treat others the way you want to be treated. Avoid hate speech,
            harassment, and personal attacks. Be professional: Use courteous and professional language.<br> Be
            inclusive: Encourage participation from a variety of perspectives. <br> Be considerate: Take a break before
            responding to content that may elicit a strong reaction. <br> Be helpful: Use the search feature to see if
            your question has already been answered. <br> Be clear: Use descriptive topic names. <br> Be mindful of
            others: Don\'t post anything that could be considered offensive, obscene, or sexually explicit.</p>
        <p class="lead"> <a class="btn btn-dark btn-lg"
                href="https://www.geeksforgeeks.org/introduction-to-javascript/" role="button">Learn more About ' .
                $_name . ' with geeksforgeeks</a> </p>
    </div>
</div>';
  }


  if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {
    echo '<form style="width: 900px; margin-left: 150px; border: 2px solid black; padding: 30px 40px 40px 40px; max-height: 400px"
    action="' . $_SERVER['REQUEST_URI'] . '" method="POST">
    <h3 class="mb-2 mx-1">Share Your Problem Here</h3>
    <div class="mb-3"><input type="text"
            class="form-control my-2" id="title" name="title" placeholder="problem title" aria-describedby="emailHelp">
        <input type="hidden" name="sno" value="' . $_SESSION['sno'] . '">
        <div id="emailHelp" class="form-text">Keep your problem title as short as possible</div>
    </div>


    <div class="mb-3"><textarea class="form-control" placeholder="concern" id="desc" name="desc" rows="3"></textarea></div><button type="submit"
        class="btn btn-primary">Submit</button>
</form>';

  } else {

    echo '<div class="d-flex justify-content-between"
    style="width: 900px; margin-left: 150px; border: 1px solid black; padding: 30px; height: auto;">
    <p class="h4">Signup to Post a Thread</p><button class="btn btn-dark" type="button" data-bs-toggle="modal"
        data-bs-target="#signupModal">Signup</button>
</div>';


  }

  ?>
  <div class="container" style="min-height: 750px;">

    <?php
    $id = $_GET['catid'];
    $sql = "SELECT * FROM `threads` WHERE thread_cat_id = $id";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){
      echo '<h1 class="my-3">Browse Quetions</h1>';
    }

    else{
      echo '<div class="card text-center" style="max-width: 500px; margin: 40px 0px; border: none; border-radius: 15px; padding: 2rem;">
  <div class="card-body">

    <h2 class="text-dark">Thread Not Found</h2>
    <p class="text-muted">Sorry, thread\'s you are looking for doesn\'t exist or may have been deleted.</p>
    <a href="index.php" class="btn btn-dark mt-3" style="padding: 10px 24px; border-radius: 6px;">Return to Home</a>
  </div>
</div>
';
    }


    $showOnce = true;

    while ($row = mysqli_fetch_assoc($result)) {
      $id = $row['thread_id'];
      $title = $row['thread_title'];
      $desc = $row['thread_desc'];
      $thread_user_id = $row['thread_user_id'];
      $thread_time = $row['timestamp'];
      $noResult = false;
      $catId = $_GET['catid'];

      $sql2 = "SELECT * FROM `users` where user_id = '$thread_user_id'";
      $result2 = mysqli_query($conn, $sql2);
      $row2 = mysqli_fetch_assoc($result2);


      if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {
        $user_id  = $_SESSION['sno'];


        $user_sql = "SELECT * FROM `threads` where thread_user_id = '$user_id'";
        $user_result = mysqli_query($conn, $user_sql);



        if($showOnce){
            while ($user_row =  mysqli_fetch_assoc($user_result)) {
              if($user_row['thread_cat_id'] == $_GET['catid']){

                // $thread_id = $user_row['thread_id'];

                $thread_id = $user_row['thread_id'];

                // Get like count
                $like_result = mysqli_query($conn, "SELECT COUNT(*) AS total_likes FROM thread_likes WHERE thread_id = $thread_id");
                $like_data = mysqli_fetch_assoc($like_result);
                $like_count = $like_data['total_likes'];

                // Check if current user already liked
                $liked_result = mysqli_query($conn, "SELECT * FROM thread_likes WHERE thread_id = $thread_id AND like_user_id = '" . $_SESSION['sno'] . "'");
                $has_liked = mysqli_num_rows($liked_result) > 0;
                ?>

                <div class="media d-flex">
                <?php
                   // Get current user’s profile image correctly
                  $user_data_sql = "SELECT * FROM users WHERE user_id = '$user_id'";
                  $user_data_result = mysqli_query($conn, $user_data_sql);
                  $current_user = mysqli_fetch_assoc($user_data_result);
                  // echo $current_user['profile_image'];

                  $profile_photo = !empty($current_user['profile_image'])
                      ? '' . htmlspecialchars($current_user['profile_image'])
                      : 'images/user_img2.png';


                    echo '<img src="' . $profile_photo . '" style="margin: 10px;" class="rounded-circle" width="45" height="50">';

                    ?>

    <div class="mt-2" style="display: inline-block;">
        <div class="d-flex align-items-start">
        <div style="display: flex; flex-direction: column; line-height: 1; width: 200px; gap: 3px;">
            <a href="profile.php?user_id=<?php echo $_SESSION['sno']; ?>"  style="margin-bottom: 0; text-decoration: none; color: var(--bs-heading-color); cursor: pointer; font-size: 20px; font-weight:600;"><?php echo $_SESSION['user']; ?></a>
            <p class="my-0" style="margin-top: 0;"><?php echo $user_row['thread_title']; ?></p>
          </div>
          <p class="my-0" style="margin-left: 13px;">- <?php echo $user_row['timestamp']; ?></p>


            <!-- Delete Icon -->
            <img src="images/delete.png"
                 style="height: 30px; cursor: pointer; position: relative; left: 170px;"
                 data-bs-toggle="modal" data-bs-target="#confirmThreadDeleteModal"
                 data-thread-id="<?php echo $thread_id; ?>"
                 cat-id="<?php echo $_GET['catid']; ?>" />




            <!-- Like Icon + Count (stacked vertically) -->
            <div style="display: flex; flex-direction: column; align-items: center;">
                <img src="<?php echo ($has_liked ? 'images/liked.png' : 'images/like.png'); ?>"
                     id="like-icon-<?php echo $thread_id; ?>"
                     style="height: 30px; cursor: pointer; margin-left: 7px;"
                     onclick="likeThread(<?= $thread_id ?>, <?= $catId ?>)"/>
                <span id="like-count-<?php echo $thread_id; ?>" style="font-size: 14px; margin-top: 2px; margin-left: 7px;">
                    <?php
                        $like_result = mysqli_query($conn, "SELECT COUNT(*) AS total_likes FROM thread_likes WHERE thread_id = '$thread_id'");
                        if ($like_result) {
                            $like_data = mysqli_fetch_assoc($like_result);
                              echo isset($like_data['total_likes']) ? $like_data['total_likes'] : '0';
                        } else {
                          echo '';
                        }
                    ?>
                </span>
                <!-- <p class="my-0" style="position: relative; bottom: 8px;"><?php echo $user_row['thread_title']; ?></p> -->
            </div>

        </div>


        <a class="text-secondary" style="text-decoration: none; display: block; position: relative; bottom: 10px;"
           href="thread.php?threadid=<?php echo $user_row['thread_id']; ?>&quetioner=<?php echo $_SESSION['user']; ?>">Replay</a>

    </div>
</div>




<?php

              }

            }
            $showOnce = false;
        }

        if($thread_user_id == $user_id){

        }
        else{


          $loggedInUserId = $_SESSION['sno'];
          $threadPostUserId = $row2['user_id'];
          $isFollowing = false;
          if ($loggedInUserId != $threadPostUserId ) {
              $stmt = mysqli_query($conn,"SELECT * FROM user_follows WHERE follower_id = '$loggedInUserId' AND followed_id = '$threadPostUserId'");

              $isFollowing = $stmt->num_rows > 0;
          }


 $cat_id = $_GET['catid'];
           // ELSE block for other users' threads
$like_result = mysqli_query($conn, "SELECT COUNT(*) AS total_likes FROM thread_likes WHERE thread_id = $id");
$like_data = mysqli_fetch_assoc($like_result);
$like_count = $like_data['total_likes'];

$liked_result = mysqli_query($conn, "SELECT * FROM thread_likes WHERE thread_id = $id AND like_user_id = '$user_id'");
$has_liked = mysqli_num_rows($liked_result) > 0;



echo
'<div class="media d-flex" style="margin-bottom: 15px;">';

$profile_photo = (!empty($row2['profile_image'])) ? '' . htmlspecialchars($row2['profile_image']) : 'images/user_img2.png';

echo '<img src="' . $profile_photo . '" class="rounded-circle" width="50" height="50" style="margin: 10px;">';





    echo '<div style="display: inline-block;" class="mt-2">
        <div class="d-flex align-items-start">

            <!-- User + Title stacked tightly -->
            <div style="display: flex; flex-direction: column; line-height: 1; width: 200px; gap: 3px;">
                 <a href="profile.php?user_id='. $row2['user_id'] .'"  style="margin-bottom: 0; text-decoration: none; color: var(--bs-heading-color); cursor: pointer; font-size: 20px; font-weight:600;">'.$row2['user_name'].'</a>
                <p class="my-0" style="margin: 0;">' . $title . '</p>
                <a class="text-secondary" style="text-decoration: none; display: block; position: relative;"
           href="thread.php?threadid=' . $id . '&quetioner=' . $row2['user_name'] . '">Replay</a>
            </div>

            <!-- Timestamp -->
            <p class="my-0 mx-2">- ' . $thread_time . '</p>

            <!-- Like Icon + Count stacked -->
            <div style="display: flex; flex-direction: column; align-items: center; margin-left: 30px;">
                <img src="' . ($has_liked ? 'images/liked.png' : 'images/like.png') . '"
                     id="like-icon-' . $id . '"
                     style="height: 30px; cursor: pointer;"
                     onclick="likeThread(' . $id . ','.$cat_id.')" />
                <span id="like-count-' . $id . '" style="font-size: 14px; margin-top: 4px;">' . $like_count . '</span>
            </div>



        </div>


    </div>

    <form action="threadFollowUnfollow.php" method="POST" class="preserve-scroll"">
    <input type="hidden" name="target_id" value="' . $threadPostUserId. '">
    <input type="hidden" name="catid" value="' .$cat_id. '">

    <button type="submit" style="position: relative; left: 80px; width: 87px;" class="btn btn-dark follow-btn" name="' . ($isFollowing ? 'unfollow' : 'follow') . '">'
      . ($isFollowing ? 'Unfollow' : 'Follow') .
    '</button>
  </form>

</div>';


        }
        }



    }


//


     ob_end_flush(); ?>

  </div>

</body>

<script>
    setTimeout(() => {
        const alert = document.querySelector('.alert');
        if (alert) {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }
    }, 2000); // Closes alert after 5 seconds

    let currentThreadId = null;
    let currentCatId = null;



    document.getElementById('confirmThreadDeleteModal').addEventListener('show.bs.modal', function (event) {
      const triggerImg = event.relatedTarget;
      currentThreadId = triggerImg.getAttribute('data-thread-id');
      currentCatId = triggerImg.getAttribute('cat-id');


      currentCatId = currentCatId.replace('/','');

    });

    document.getElementById('confirmThreadDeleteBtn').addEventListener('click', function () {
      if (currentThreadId) {
        // window.location.href = '_handleCommentdelete.php?comment_id=' + encodeURIComponent(currentCommentId)&'thread_id=' + encodeURIComponent(currentThreadId)&'quetioner_name=' + encodeURIComponent(currentQuetionerName);

        window.location.href = '_handleThreadDelete.php?thread_id=' + encodeURIComponent(currentThreadId) +
                       '&cat_id=' + encodeURIComponent(currentCatId);
      }
      else{
        window.location.href = '_handleThreadDelete.php?cat_id=' + encodeURIComponent(currentCatId);


      }
    });
</script>

<script>
function likeThread(threadId, catId) {
  // console.log(catId, threadId)
 fetch("like_thread.php", {
  method: "POST",
  headers: { "Content-Type": "application/x-www-form-urlencoded" },
  body: "thread_id=" + encodeURIComponent(threadId)
})

    .then(response => response.json())
    .then(data => {
        if (data.success) {

          //inserting in notifications
             if(data.has_liked){
              fetch("threadNotify.php", {
              method: "POST",
              headers: { "Content-Type": "application/x-www-form-urlencoded" },
              body: "thread_id=" + encodeURIComponent(threadId) +
                    "&cat_id=" + encodeURIComponent(catId)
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

             //remaining like code
            const countElem = document.getElementById("like-count-" + threadId);
            const iconElem = document.getElementById("like-icon-" + threadId);
            if (countElem && iconElem) {
                countElem.innerText = data.new_like_count;
                iconElem.src = data.has_liked ? "images/liked.png" : "images/like.png";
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






<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</html>