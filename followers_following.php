<?php
session_start();
require 'db_connect.php';

$profile_id = intval($_GET['user_id'] ?? 0);

$stmt = $conn->prepare("SELECT user_name FROM users WHERE user_id = ?");
$stmt->bind_param("i", $profile_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
if (!$user) {
  die("User not found.");
}

// Count both
$countStmt = $conn->prepare("
  SELECT
    (SELECT COUNT(*) FROM user_follows WHERE followed_id = ?) AS follower_count,
    (SELECT COUNT(*) FROM user_follows WHERE follower_id = ?) AS following_count
");
$countStmt->bind_param("ii", $profile_id, $profile_id);
$countStmt->execute();
$counts = $countStmt->get_result()->fetch_assoc();
$followerCount = $counts['follower_count'];
$followingCount = $counts['following_count'];

// Fetch followers and following lists
$folStmt = $conn->prepare("
  SELECT u.user_id, u.user_name, u.timestamp
  FROM users u
  JOIN user_follows f ON u.user_id = f.follower_id
  WHERE f.followed_id = ?
");
$folStmt->bind_param("i", $profile_id);
$folStmt->execute();
$followers = $folStmt->get_result();

$ingStmt = $conn->prepare("
  SELECT u.user_id, u.user_name, u.timestamp
  FROM users u
  JOIN user_follows f ON u.user_id = f.followed_id
  WHERE f.follower_id = ?
");
$ingStmt->bind_param("i", $profile_id);
$ingStmt->execute();
$following = $ingStmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($user['user_name']) ?> • Followers & Following</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <?php include 'header.php'; ?>
  <div class="main-container" style="position: relative; top: 100px; height: 1100px;">


<h3 style="text-align: center;
        width: 300px;
        position: relative;
        left: 550px;">
        <a href="profile.php?user_id=<?php echo $profile_id; ?>" style="text-decoration: none; color: var(--bs-heading-color);"><?= htmlspecialchars($user['user_name']) ?></a></h3>
  <div class="container mt-5" style="display: flex; padding: 0px 250px;">
<!-- Followers Column -->
<!-- <div class="row mt-4"> -->
<div class="col mt-1"> <!-- Scrollable box -->
<h3 class="mx-3" style="line-height: 1; margin: 0;">Followers</h3>


  <!-- <div class="col" style="max-height: 400px; overflow-y: auto;"> Scrollable box -->
    <?php if ($followers->num_rows > 0): ?>
      <?php while ($f = $followers->fetch_assoc()): ?>
        <?php
          $user_id = $f['user_id'];

          // Fetch full user data
          $user_data_sql = "SELECT * FROM users WHERE user_id = $user_id";
          $user_data_result = mysqli_query($conn, $user_data_sql);
          $current_user = mysqli_fetch_assoc($user_data_result);

          $profile_photo = !empty($current_user['profile_image'])
            ? htmlspecialchars($current_user['profile_image']) 
            : 'images/user_img2.png';
        ?>

        <div class="d-flex align-items-center darker my-2" style="padding: 10px; border-bottom: 1px solid #ddd; width: 400px;">
          <img src="<?= $profile_photo ?>" class="rounded-circle" width="45" height="45" alt="User Image">

          <div class="ms-3">
            <a href="profile.php?user_id=<?= $f['user_id'] ?>" 
               style="font-weight: 600; text-decoration: none; color: #000;">
              <?= htmlspecialchars($f['user_name']) ?>
            </a>
            <div class="text-muted" style="font-size: 12px;">Joined: <?= date('M d, Y', strtotime($f['timestamp'])) ?></div>
          
        </div>
      </div>

      <?php endwhile; ?>
    <?php else: ?>
      <div class="text-muted my-2" style="width: 120px; position: relative;
           left: 15px;">No followers yet.</div>
    <?php endif; ?>
  <!-- </div> -->
</div>

      <!-- Following Column -->
      <div class="col"> <!-- Scrollable box -->
  <h3 class="mx-3">Following</h3>

  <!-- <div class="col" style="max-height: 400px; overflow-y: auto;"> Scrollable box -->
    <?php if ($following->num_rows > 0): ?>
      <?php while ($f = $following->fetch_assoc()): ?>
        <?php
          $user_id = $f['user_id'];
          $user_data_sql = "SELECT * FROM users WHERE user_id = $user_id";
          $user_data_result = mysqli_query($conn, $user_data_sql);
          $current_user = mysqli_fetch_assoc($user_data_result);

          $profile_photo = !empty($current_user['profile_image'])
            ? htmlspecialchars($current_user['profile_image']) 
            : 'images/user_img2.png';
        ?>

        <div class="d-flex align-items-center darker my-2" style="padding: 10px; border-bottom: 1px solid #ddd; width: 400px;">
          <img src="<?= $profile_photo ?>" class="rounded-circle" width="45" height="45" alt="User Image">

          <div class="ms-3">
            <a href="profile.php?user_id=<?= $f['user_id'] ?>" 
               style="font-weight: 600; text-decoration: none; color: #000;">
              <?= htmlspecialchars($f['user_name']) ?>
            </a>
            <div class="text-muted" style="font-size: 12px;">Joined: <?= date('M d, Y', strtotime($f['timestamp'])) ?></div>
          </div>
        </div>

      <?php endwhile; ?>
    <?php else: ?>
      <div class="text-muted mx-3">Not following anyone.</div>
    <?php endif; ?>
 
</div>

  </div>
  <a href="profile.php?user_id=<?= $profile_id ?>" class="btn btn-dark mt-4" style="text-align: center;
        position: relative;
        left: 650px;">
       Back to Profile
  </a>
  </div>
  <?php include 'footer.php'; ?>

</body>
</html>
