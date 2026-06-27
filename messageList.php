<?php
ob_start();
 include 'header.php';
  
include 'db_connect.php';
   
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
                top: 142px;">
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

      
      
      
      
      


if(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true){
$loggedInUserId = $_SESSION['sno'] ?? null;
if (!$loggedInUserId) {
    die("Please log in first.");
}

$searchTerm = $_GET['search'] ?? '';
 
if ($searchTerm) {
    $stmt = $conn->prepare("SELECT user_id, user_name, profile_image FROM users WHERE user_id != ? AND user_name LIKE CONCAT('%', ?, '%')");
    $stmt->bind_param("is", $loggedInUserId, $searchTerm);
} else {
    $stmt = $conn->prepare("SELECT user_id, user_name, profile_image FROM users WHERE user_id != ?");
    $stmt->bind_param("i", $loggedInUserId);
}
$stmt->execute();
$users = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    
    <!-- Bootstrap CSS (must be in <head>) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <title>Message List</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            /* padding: 20px; */
        }
        .main-container{
            position: relative;
            top: 130px;
            /* right: 100px; */
        }
        h2{
            text-align: center;
        }
        .search-box {
            margin-bottom: 20px;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .search-box input[type="text"] {
            /* margin-top: 5px; */
        
            padding: 10px;
            width: 250px;
            border-radius: 25px;
            height: 39px;
            border: 1px solid #ccc;
        }

        .user-list {
            display: flex;
            flex-direction: column;
            /* justify-content: center; */
            position: relative;
            left: 23vw;
            top: 10px;
            gap: 10px;
            height: 450px;
            width: 700px;
            overflow-y: scroll;
        }

        .user-item {
            display: flex;
            align-items: center;
            background: white;
            width: 500px;
            margin-left: 150px;
            padding: 10px;
            border-radius: 8px;
            box-shadow: 0 0 4px rgba(0,0,0,0.1);
            transition: background 0.3s;
        }

        .user-item:hover {
            background: #eaeaea;
        }

        .user-item img {
            border-radius: 50%;
            width: 50px;
            height: 50px;
            /* object-fit: cover; */
            margin-right: 15px;
        }

        .user-item a {
            text-decoration: none;
            color: #333;
            width: 100px;
            font-size: 16px;
            flex-grow: 1;
            position: relative;
            left: 10px;
        }

        .user-item button {
            padding: 8px 12px;
            background-color:rgb(38, 40, 42);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

      
    </style>
</head>
<body>



    <div class="main-container">

<h2>Start a Chat</h2>

<div class="search-box">
    <form method="get" action="messageList.php">
        <input type="text" name="search" placeholder="Search users..." value="<?= htmlspecialchars($searchTerm) ?>">
        <button type="submit" class="btn btn-dark"> Search</button>
    </form>
</div>

<div class="user-list">
    <?php if (empty($users)): ?>
        <p>No users found.</p>
    <?php else: ?>
        <?php foreach ($users as $user): ?>
            <?php         
                $isFollowing = false;
                $user_id = $user['user_id'];
                if ($loggedInUserId != $user_id ) {
                    $stmt = mysqli_query($conn,"SELECT * FROM user_follows WHERE follower_id = '$loggedInUserId' AND followed_id = '$user_id'");
                    $isFollowing = $stmt->num_rows > 0;
                }
            ?>

            <div class="user-item">
                <img src="<?= htmlspecialchars($user['profile_image'] ?? 'default.png') ?>" alt="Profile">
                <a href="profile.php?user_id=<?= $user['user_id'] ?>"><?= htmlspecialchars($user['user_name']) ?></a>
              
                <a href="message.php?chat_with=<?= $user['user_id'] ?>"><button class="btn-dark">Message</button></a>
                

                <!-- follow unfollow button -->
                <?php
                    $anchorId = 'user_' . $user['user_id']; // Create unique anchor for each user
                    echo '<div id="' . $anchorId . '">'; // Wrap the user item with this ID

                    echo '<form action="searchFollowUnfollow.php" method="POST" class="preserve-scroll">
                        <input type="hidden" name="target_id" value="' . $user_id. '">
                        <input type="hidden" name="search" value="' . $searchTerm . '">
                        <input type="hidden" name="anchor" value="' . $anchorId . '">
                        <input type="hidden" name="messageUser" value="' .$user['user_name']. '">
                        
                        <button type="submit" style="position: relative; width: 87px; right: 30px;" class="btn btn-dark follow-btn" name="' . ($isFollowing ? 'unfollow' : 'follow') . '">'
                        . ($isFollowing ? 'Unfollow' : 'Follow') .
                        '</button>
                    </form>';

                    echo '</div>'; // Close anchor wrapper
                    ?>

            </div>
        <?php endforeach; ?>
    <?php endif; 

    ob_end_flush();
}
else{
    echo '<div class="card text-center" style="    max-width: 500px;
                margin: 0px;
                position: relative;
                left: 520px;
                top: 350px;
                border: none;
                border-radius: 15px;">
    <div class="card-body">
      
      <h2 class="text-dark">You are not Loged in</h2>
      <p class="text-muted">Sorry, you can\'t message untill you log in, signup to message.</p>
      <button class="btn mx-2 fw-normal bg-dark" style="color: white; border-radius: 10px;" id="btn" type="button" data-bs-toggle="modal" data-bs-target="#signupModal">Signup</button>
    </div>
  </div>
  ';
}
include 'footer.php';
    ?>
</div>
    </div>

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
<script>
    setTimeout(() => {
        const alert = document.querySelector('.alert');
        if (alert) {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }
    }, 2000); // Closes alert after 5 seconds

</script>
</body>


</html>
