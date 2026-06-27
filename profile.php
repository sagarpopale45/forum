<?php
session_start();
require 'db_connect.php'; // adjust path as needed

$viewer_id = $_SESSION['sno'];
$profile_id = intval($_GET['user_id']);

// echo $viewer_id, $profile_id;
$isSelf = ($viewer_id === $profile_id);


// $stmt = $conn->prepare("SELECT user_name, timestamp FROM `users` WHERE user_id = ?");
$stmt = $conn->prepare("SELECT user_name, timestamp, profile_image FROM users WHERE user_id = ?");

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}
$stmt->bind_param("i", $profile_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    die("User not found.");
}

$loggedInUserId = $_SESSION['sno'] ?? null;

$isFollowing = false;
if ($loggedInUserId !== $profile_id) {
    $stmt = $conn->prepare("SELECT * FROM user_follows WHERE follower_id = ? AND followed_id = ?");
    $stmt->bind_param("ii", $loggedInUserId, $profile_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $isFollowing = $result->num_rows > 0;
}


// Check follow status
$stmt = $conn->prepare("SELECT 1 FROM user_follows WHERE follower_id = ? AND followed_id = ?");
$stmt->bind_param("ii", $viewer_id, $profile_id);
$stmt->execute();
$isFollowing = $stmt->get_result()->num_rows > 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($user['user_name']) ?>'s Profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f0f2f5;
    }
    .profile-card {
      max-width: 600px;
      margin:  auto;
      border: 3px solid #6c757d;
      height: auto;
      background: white;
      position: relative;
      top: 60px;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      padding: 30px;
    }
    .profile-img {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      /* object-fit: cover; */
      /* border: 4px solid #ddd; */
    }
    .follow-btn {
      margin-top: 15px;
    }
    .message-box {
      margin-top: 30px;
    }
  </style>
</head>
<body>
    <?php
    include 'header.php';
    // Count followers
$stmt = $conn->prepare("SELECT COUNT(*) AS follower_count FROM user_follows WHERE followed_id = ?");
$stmt->bind_param("i", $profile_id);
$stmt->execute();
$result = $stmt->get_result();
$followerData = $result->fetch_assoc();
$followerCount = $followerData['follower_count'];

// Count followers
$stmt = $conn->prepare("SELECT COUNT(*) AS follower_count FROM user_follows WHERE followed_id = ?");
$stmt->bind_param("i", $profile_id);
$stmt->execute();
$result = $stmt->get_result();
$followerData = $result->fetch_assoc();
$followerCount = $followerData['follower_count'];

// Count following
$stmt = $conn->prepare("SELECT COUNT(*) AS following_count FROM user_follows WHERE follower_id = ?");
$stmt->bind_param("i", $profile_id);
$stmt->execute();
$result = $stmt->get_result();
$followingData = $result->fetch_assoc();
$followingCount = $followingData['following_count'];

?>



<div class="profile-card text-center">
    
    
<?php

  $profileImage = !empty($user['profile_image']) ? 'uploads/' . htmlspecialchars($user['profile_image']) : 'images/user_img2.png';
?>
<img src="<?= htmlspecialchars($user['profile_image']) ?>" alt="Profile" class="profile-img mb-3">

<!-- <img src="<?= $profileImage ?>" alt="Profile" class="profile-img mb-3"> -->
<?php if ($viewer_id == $profile_id): ?>
  <form action="upload_profile_image.php" method="POST" enctype="multipart/form-data" class="mt-3">
    <input type="file" name="profile_image" accept="image/*" id="fileSelect" style="display: none; width: 300px;
   
    margin: 30px 0px 30px 120px;" class="form-control mb-2" required>
    <button class="btn btn-sm btn-secondary" id="changePhoto"  type="submit">Change Photo</button>
  </form>
  
<?php endif; ?>


  <h3><?= htmlspecialchars($user['user_name']) ?></h3>
  <p class="text-muted">Joined on <?= date("F j, Y", strtotime($user['timestamp'])) ?></p>

    
  <?php if ($viewer_id != $profile_id): ?>
    <div class="followmessage" style="display: flex;
                  align-items: center;
                  justify-content: center;
                  gap: 20px;">
    <form action="follow_unfollow.php" method="POST" class="follow-btn">
      <input type="hidden" name="target_id" value="<?= $profile_id ?>">
      <button type="submit" style="position: relative; bottom: 7px;" name="<?= $isFollowing ? 'unfollow' : 'follow' ?>" class="btn btn-dark">
        <?= $isFollowing ? 'Unfollow' : 'Follow' ?>
      </button>
    </form>
    <?php if($isFollowing) : ?>
    <a type="button" href="message.php?chat_with=<?php echo $profile_id ?>" style="width: 87px; height: 39px;" class="btn btn-dark"> Message
    </a>
    <?php endif; ?>
    </div>
    <?php else: ?>
      <a class="btn mx-2 btn-dark" type="button" data-bs-toggle="modal" data-bs-target="#logoutModal"
      style="border-radius: 7px; color: white;">Logout</a>
    <?php endif; ?>

            <div class="d-flex justify-content-center gap-4 mt-2 text-muted">
        <div>
            <a href="followers_following.php?user_id=<?= $profile_id ?>" style="text-decoration: none; color:rgb(40, 43, 45);">
            <strong style="font-size: 22px;"><?= $followerCount ?></strong> <h4>follower<?= $followerCount != 1 ? 's' : '' ?></h4>
            </a>
        </div>
        <div>
            <a href="followers_following.php?user_id=<?= $profile_id ?>" style="text-decoration: none; color:rgb(40, 43, 45);">
            <strong style="font-size: 22px;"><?= $followingCount ?></strong> <h4>following</h4>
            </a>
        </div>
        </div>

 

<!-- Followers dropdown -->
<div class="collapse mt-2" id="followersCollapse">
  <div class="card card-body">
    <h6>Followers:</h6>
    <ul class="list-unstyled mb-0">
      <?php
        $stmt = $conn->prepare("SELECT u.user_id, u.user_name FROM users u JOIN user_follows f ON u.user_id = f.follower_id WHERE f.followed_id = ?");
        $stmt->bind_param("i", $profile_id);
        $stmt->execute();
        $followersResult = $stmt->get_result();
        if ($followersResult->num_rows > 0) {
          while ($follower = $followersResult->fetch_assoc()) {
            echo '<li><a href="profile.php?user_id=' . $follower['user_id'] . '">' . htmlspecialchars($follower['user_name']) . '</a></li>';
          }
        } else {
          echo '<li class="text-muted">No followers yet.</li>';
        }
      ?>
    </ul>
  </div>
</div>

<!-- Following dropdown -->
<div class="collapse mt-2" id="followingCollapse">
  <div class="card card-body">
    <h6>Following:</h6>
    <ul class="list-unstyled mb-0">
      <?php
        $stmt = $conn->prepare("SELECT u.user_id, u.user_name FROM users u JOIN user_follows f ON u.user_id = f.followed_id WHERE f.follower_id = ?");
        $stmt->bind_param("i", $profile_id);
        $stmt->execute();
        $followingResult = $stmt->get_result();
        if ($followingResult->num_rows > 0) {
          while ($followed = $followingResult->fetch_assoc()) {
            echo '<li><a href="profile.php?user_id=' . $followed['user_id'] . '">' . htmlspecialchars($followed['user_name']) . '</a></li>';
          }
        } else {
          echo '<li class="text-muted">Not following anyone yet.</li>';
        }
      ?>
    </ul>
  </div>
</div>



    <!-- Message Form -->
    <?php if ($viewer_id != $profile_id): ?>
    <div class="message-box text-start">
      <h5>Send a Message</h5>
      <?php if ($isFollowing): ?>
        <form action="message.php" method="POST">
          <input type="hidden" name="chat_with" value="<?php echo $profile_id; ?>">
          <textarea class="form-control" rows="3" name="message" placeholder="Type a message..." required autocomplete="off"></textarea>
          <button class="btn btn-primary mt-2" type="submit">Send</button>
        </form>
      <?php else: ?>
        <p class="text-muted mt-3">You must follow to send a message.</p>
      <?php endif; ?>
      <?php endif; ?>
    </div>
<?php 
include 'footer.php';
?>

</div>


</body>
<script>
    document.getElementById("changePhoto").addEventListener("click", ()=>{
        document.getElementById("fileSelect").style.display = "block";

    })
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</html>
