<!-- <div class="container">
    <h1 class="h3. fw-1 my-5 mx-2">Search Result's For 
        <em class="display-6 mx-2">'<?php echo $_GET['search']; ?>'</em>
    </h1>
    <?php
    $query = $_GET['search'];
    $sql = "SELECT * FROM `comments` WHERE MATCH (comment_content) AGAINST ('$query')";
    $result = mysqli_query($conn, $sql);
    $noResult = true;
    while ($row = mysqli_fetch_assoc($result)) {
    $comm =  $row['comment_content'];
    $time =  $row['timestamp'];
    $id = $row['thread_id'];
    $comment_user_id = $row['comment_by'];
    $noResult = false;
    $sql2 = "SELECT * FROM `users` where user_id = '$comment_user_id'";
    $result2 = mysqli_query($conn, $sql2);
    $row2 = mysqli_fetch_assoc($result2);
    $user_name = $row2['user_name'];
    echo '<div class="Result my-2">
        <div class="darker mt-2 d-flex">
                        <img src="images/user_img2.png" class="rounded-circle my-1" width="40" height="40">
                        <div class="user-name-date row my-1">
                        <h5 style="margin: 0px 0px 0px 15px; max-width: 150px;" class="col my-0 px-0"><a href="thread.php?  threadid=' . $id .' &quetioner=' . $user_name . '">' . $title. '</a></h5>
                        <span style="height: 25px;" class="col px-0"> - ' . $time . '</span>
                        <p class="mx-1">' . $desc . '</p>
                        </div>
                        </div>
    </div>';
    }
    if ($noResult) {
        echo '<div class="jumbotron jumbotron-fluid p-4">
        <div class="container">
            <p class="display-5">No Results Found</p>
            <p class="lead"> Suggestions: <ul>
                    <li>Make sure that all words are spelled correctly.</li>
                    <li>Try different keywords.</li>
                    <li>Try more general keywords. </li></ul>
            </p>
        </div>
     </div>';
    }
    ?>

</div> -->
<img style="height: 30px; cursor: pointer;" 
                 onclick="likeComment(' . $comment_id . ')" />

<?php

$query = $_GET['search'];
$sql = "SELECT * FROM `comments` WHERE MATCH (comment_content) AGAINST ('$query')";
$result = mysqli_query($conn, $sql);

echo '<h1 class="h3 fw-bold my-3 mx-2">
    Search Results of Comments For 
    <em class="display-6 mx-2">"' . htmlspecialchars($query) . '"</em>
</h1>';

$found = false;

while ($row = mysqli_fetch_assoc($result)) {
            $comm = $row['comment_content'];
            $comm_time = $row['timestamp'];
            $comm_user_id = $row['comment_by'];
            $comment_id = $row['comment_id'];

    $found = true;

    // Get user name
    $user_sql = "SELECT user_name FROM users WHERE user_id = '$thread_user_id'";
    $user_result = mysqli_query($conn, $user_sql);
    $user_row = mysqli_fetch_assoc($user_result);
    $user_name = $user_row['user_name'];

    // Like count
    $like_result = mysqli_query($conn, "SELECT COUNT(*) AS total_likes FROM comment_likes WHERE comment_id = $comment_id");
    $like_data = mysqli_fetch_assoc($like_result);
    $like_count = $like_data['total_likes'];

    // Like check
    $logged_in_user_id = $_SESSION['sno'] ?? null;
    $has_liked = false;
    if ($logged_in_user_id) {
        $liked_result = mysqli_query($conn, "SELECT * FROM comment_likes WHERE comment_id = $comment_id AND user_id = '$logged_in_user_id'");
        $has_liked = mysqli_num_rows($liked_result) > 0;
    }

    echo '
    <div class="media d-flex mb-3">
        <img src="images/user_img2.png" width="54px" height="54px" class="my-2 mx-2">
        <div class="mt-2" style="display: inline-block;">
            <div class="d-flex align-items-start justify-content-between w-100">
<!-- User info and thread -->
<div style="display: flex; flex-direction: column; line-height: 1; width: 200px; gap: 3px;">
    <h5 class="my-0">' . htmlspecialchars($user_name) . '</h5>
    <p class="my-0">' . htmlspecialchars($title) . '</p>
</div>

<p class="my-0 mx-2">- ' . $thread_time . '</p>

<!-- Right-side icons: like and delete -->
<div class="d-flex align-items-center" style="gap: 20px; margin-left: auto;">
    <!-- Like icon + count -->
    <div style="display: flex; flex-direction: column; align-items: center;">
        <img src="' . ($has_liked ? 'images/liked.png' : 'images/like.png') . '" 
            id="like-icon-' . $id . '" 
            style="height: 30px; cursor: pointer;" 
            onclick="likeThread(' . $id . ')" />
        <span id="like-count-' . $id . '" style="font-size: 14px; margin-top: 4px;">' . $like_count . '</span>
    </div>

    <!-- Delete icon (only if user owns the thread) -->
    ' . (($_SESSION['sno'] ?? null) == $thread_user_id ? '
    <img src="images/delete.png" 
         style="height: 30px; cursor: pointer; position: relative; bottom: 10px;" 
         data-bs-toggle="modal" data-bs-target="#confirmThreadDeleteModal" 
         data-thread-id="' . $id . '" search="'.$query.'" />' : '') . '
</div>
</div>

            <a class="text-secondary" style="text-decoration: none; display: block; position: relative; bottom: 10px;" 
               href="thread.php?threadid=' . $id . '&quetioner=' . htmlspecialchars($user_name) . '">Reply</a>
        </div>
    </div>';
}

if (!$found) {
    echo '<div class="card text-center" style="max-width: 500px; margin: 0px; position: relative; right: 50px; border: none; border-radius: 15px; padding: 2rem;">
    <div class="card-body">
      
      <h2 class="text-dark">Threads\'s Not Found</h2>
      <p class="text-muted">Sorry, threads\'s you are looking for doesn\'t exist or may have been deleted.</p>
      <a href="index.php" class="btn btn-dark mt-3" style="padding: 10px 24px; border-radius: 6px;">Return to Home</a>
    </div>
  </div>
  ';
}


?>