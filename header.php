<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />


    
    <title>header</title>

    <style>



        /* ul li a{
            border-radius: 20px;
            /* width: 80px; */
        

        /* } */

    /* ul li a:hover {
        border-radius: 20px;
        color:rgb(255, 255, 255);
        background-color:rgb(24, 21, 21); */

    /* } */ 

    .collapse {
        display: flex;
        justify-content: start;
    }

    #btn:hover{
        border-radius: 20px;
        color: white;
        background-color: #212529;
    }
    #btn{
        border-radius: 20px;
    }

    .user-icon {
        border: 2px solid #6c757d;
        border-radius: 50%;
        padding: 0%;
    }

    .dropdown p {
        width: auto;
    }

    .dropdown a {
        margin-left: 10px;
        width: auto;
    }

    /* #btn-search:hover{
         background-color: white;
         color: #212529;
    } */
    #btn-search{
        background-color: #212529;
        color: white;
    }
    .dropdown-menu a:hover {
        text-decoration: underline;
    }
    #notifDropdown::after,
    #notifDropdown::before,
    #notifDropdown .dot,
    #notifDropdown .indicator,
    #notifDropdown .badge {
        display: none !important;
    }


    </style>
</head>

<body>
 <?php      
 session_start();
            
  include 'db_connect.php';
  include '_logout.php';
  include 'comment_delete.php';
  include 'thread_delete.php';
  include 'delete_chat.php';
  include 'login.php';
  include 'signup.php';

  echo 
    '<div class="nav-container">
        <nav class="navbar navbar-expand-lg" style="
    height: 100px; 
    position: fixed;
    top: 0;
    width: 100%;
    z-index: 999;
    background-color: white;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
">
            <a class="border border-dark rounded-pill px-2 navbar-brand mx-4" href="#">weDiscuss</a>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item active">
                        <a class="btn btn-light mx-3 border" id="btn" style="width: 80px;" type="button" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-light mx-3 border" id="btn" style="width: 80px;" type="button" href="#">About</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="btn btn-light mx-3 border" id="btn" style="width: 100px;" type="button" href="#" id="navbarDropdown" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            Categories
                        </a>
                        <div class="dropdown-menu py-0" aria-labelledby="#navbarDropdown">
                            <p class="fs-5 mx-2 border-bottom py-2 my-1">Top Categories</p>';

                            $sql = "SELECT _id, _name FROM `categories` limit 5";
                            $result = mysqli_query($conn, $sql);
                            while ($row = mysqli_fetch_assoc($result)) {
                            echo '<a class="dropdown-item"
                                href="threadList.php?catid='.$row['_id'].'">'.$row['_name'].'</a>';
                            }


                            echo '<b><a class="dropdown-item" href="#">More</a></b>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-light mx-3 border" id="btn" style="width: 90px;" type="button" href="contactus.php">Contact</a>
                    </li>
                </ul>
            </div>

            <form class="form-inline d-flex" action="searchResult.php" method="GET">
                <input class="border rounded-pill form-control" type="search" name="search" placeholder="search" aria-label="Search">
                <button class="btn btn-light mx-3 border" id="btn-search" type="submit">search</button>
            </form>';

            
            
      if(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true){
        $user_name = $_SESSION['user'];
        // $sql = "SELECT user_name FROM `users` where user_id = '$user_id'";
        $sql = "SELECT user_name FROM `users` where user_name = '$user_name'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        $user_name = $row['user_name'];
        echo ' <a class="btn mx-2 fw-normal btn-light border" id="btn" style="width: 80px;" type="button" href="messageList.php">Users</a>';

        //sql for auto delete notifications which loggedinuser seen 
        $notifSqlDelete = "DELETE FROM `notifications` WHERE is_read = 1";
        mysqli_query($conn, $notifSqlDelete);
        
        $currentUserId = $_SESSION['sno']; // Logged in user

        $sql = "SELECT n.*, u.user_name 
                FROM notifications n
                JOIN users u ON u.user_id = n.from_user_id
                WHERE n.user_id = ? AND n.is_read = 0
                ORDER BY n.created_at DESC";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $currentUserId);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $notifications = $result->fetch_all(MYSQLI_ASSOC);
        
?>

<!-- Sample notification dropdown -->
<li class="nav-item dropdown"  style="list-style: none;">
    <a class="nav-link dropdown-toggle" href="#" id="notifDropdown" role="button" data-bs-toggle="dropdown">
    <i class="fa-regular fa-bell" style="color: black; font-size: 30px;"></i>  <!-- 3x size -->
   <span  style="position: absolute;
    bottom: 18px;
    font-weight: 700;
    left: 33px;
    color: brown;">
    <?php if(count($notifications) > 0){
        echo count($notifications);
        }
        ?>
    </span>
            
    </a>
    
    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notifDropdown" style="height: 370px;
                                            width: 300px;
                                            overflow-y: scroll;">
    <h5 class="text-center mb-0 mt-2">Notifications</h5>
        <?php if (empty($notifications)): ?>
            <li><span class="dropdown-item-text">No new messages</span></li>
        <?php else: ?>

            <!-- function to calculating tme -->
            <?php 
            
            function secondsToMinutes($seconds) {
                return floor($seconds / 60);
            }
                
                function timeAgo($datetime) {
                    
                    date_default_timezone_set('Asia/Kolkata'); // Set your timezone
                    
                    
                    // Convert to UNIX timestamps
                    $messageTimestamp = strtotime($datetime);
                    $currentTimestamp = time();
                    
                    // Calculate difference in seconds
                    $diffInSeconds = $currentTimestamp - $messageTimestamp;
                    
                    // Convert to minutes, hours, days
                    $diffInMinutes = floor($diffInSeconds / 60);
                    $diffInHours = floor($diffInSeconds / 3600);
                    $diffInDays = floor($diffInSeconds / 86400);

                    if($diffInDays){
                        return $diffInDays ." days ago";
                    }

                    if($diffInHours){
                        return $diffInHours ." hours ago";
                    }

                    if($diffInMinutes){
                        return $diffInMinutes ." minutes ago";
                    }
                    else {
                        return $diffInSeconds ." seconds ago";
                    }
                    
                }
                
                
                ?>

            <?php 
            
            foreach ($notifications as $notif) {
                switch ($notif['type']) {

                    //case 1
                    case 'thread-like':
                        echo '<li style="transition: background-color 0.5s ease;
                                        display: flex;
                                        align-items: flex-start;
                                        gap: 5px;
                                        height: 50px;
                                        justify-content: center;
                                        padding-top: 5px;" class="shadow-sm mt-2 bg-light">
                                        
                                        
                                        <div class="fw-semibold text-primary mb-1 text-center">
                                          <a class="text-decoration-none text-dark mx-0" href="profile.php?user_id='.$notif['from_user_id'].'">'.htmlspecialchars($notif['user_name']) .'</a>  
                                        </div>
                                        <a class="dropdown-item mx-0 p-0 rounded d-flex flex-column text-primary text-decoration-none" style="width: auto; font-weight: 500;"
                                        href="openNotifications.php?notif='.$notif['id'].'&catid='.$notif['go_page_id'].'">
                                        liked your thread
                                        </a>
                                        <img src="images/liked.png" width="20px" style="margin-top: 2px;"/>

                        
                         
                         </li>
                         <small class="text-muted" style="position: relative;
                                                    left: 165px;
                                                    font-size: 11px;
                                                    bottom: 30px;">

                             '. timeAgo($notif['created_at']) .'
                         </small>
                     ';
                        break;
                        
                     //case 2   
                    case 'message':
                        echo '<li style="transition: background-color 0.5s ease;
                                        display: flex;
                                        align-items: flex-start;
                                        gap: 5px;
                                        height: 50px;
                                        justify-content: center;
                                        padding-top: 5px;" class="shadow-sm mt-2 bg-light">

                        <img src="images/chat.png" width="20px" style="margin-top: 2px;"/>

                        <a class="dropdown-item mx-0 p-0 rounded d-flex flex-column text-primary text-decoration-none" style="width: auto; font-weight: 500;"
                        href="openNotifications.php?from='. $notif['from_user_id'] .'&notif='.$notif['id'].'">
                        New chat from 
                        </a>

                         <div class="fw-semibold text-primary mb-1 text-center">
                           <a class="text-decoration-none text-dark mx-0" href="profile.php?user_id='.$notif['from_user_id'].'">'.htmlspecialchars($notif['user_name']) .'</a>  
                         </div>
                         
                         
                         </li>
                         <small class="text-muted" style="position: relative;
                                                    left: 160px;
                                                    font-size: 11px;
                                                    bottom: 30px;">

                             '. timeAgo($notif['created_at']) .'
                         </small>
                     ';
                        break;

                                //case 3
                    case 'comment-like':
                        echo '<li style="transition: background-color 0.5s ease;
                                        display: flex;
                                        align-items: flex-start;
                                        gap: 5px;
                                        height: 50px;
                                        justify-content: center;
                                        padding-top: 5px;" class="shadow-sm mt-2 bg-light">
                                        <div class="fw-semibold text-primary mb-1 text-center">
                                          <a class="text-decoration-none text-dark mx-0" href="profile.php?user_id='.$notif['from_user_id'].'">'.htmlspecialchars($notif['user_name']) .'</a>  
                                        </div>
                                        
                                        <a class="dropdown-item mx-0 p-0 rounded d-flex flex-column text-primary text-decoration-none" style="width: auto; font-weight: 500;"
                                        href="openNotifications.php?notif='.$notif['id'].'&threadid='.$notif['reference_id'].'&queid='.$notif['go_page_id'].'">
                                        
                                        liked your comment
                                        
                                        </a>
                                        <img src="images/liked.png" width="20px" style="margin-top: 2px;"/>

                        
                         
                         </li>
                         <small class="text-muted" style="position: relative;
                                                    left: 165px;
                                                    font-size: 11px;
                                                    bottom: 30px;">

                             '. timeAgo($notif['created_at']) .'
                         </small>
                     ';
                        break;
                                //case 4
                    case 'follow':
                        echo '<li style="transition: background-color 0.5s ease;
                                        display: flex;
                                        align-items: flex-start;
                                        gap: 5px;
                                        height: 50px;
                                        justify-content: center;
                                        padding-top: 5px;" class="shadow-sm mt-2 bg-light">
                                        <div class="fw-semibold text-primary mb-1 text-center">
                                          <a class="text-decoration-none text-dark mx-0" href="profile.php?user_id='.$notif['from_user_id'].'">'.htmlspecialchars($notif['user_name']) .'</a>  
                                        </div>
                                        
                                        <a class="dropdown-item mx-0 p-0 rounded d-flex flex-column text-primary text-decoration-none" style="width: auto; font-weight: 500;"
                                        href="openNotifications.php?notif='.$notif['id'].'&profileid='.$notif['go_page_id'].'">
                                        
                                        started following you 
                                        
                                        </a>
                                        <img src="images/follow.png" width="20px" style="margin-top: 2px;"/>

                        
                         
                         </li>
                         <small class="text-muted" style="position: relative;
                                                    left: 165px;
                                                    font-size: 11px;
                                                    bottom: 30px;">

                             '. timeAgo($notif['created_at']) .'
                         </small>
                     ';
                        break;

                        // case 5
                        case 'search-thread-like':
                            echo '<li style="transition: background-color 0.5s ease;
                                            display: flex;
                                            align-items: flex-start;
                                            gap: 5px;
                                            height: 50px;
                                            justify-content: center;
                                            padding-top: 5px;" class="shadow-sm mt-2 bg-light">
                                            
                                            
                                            <div class="fw-semibold text-primary mb-1 text-center">
                                              <a class="text-decoration-none text-dark mx-0" href="profile.php?user_id='.$notif['from_user_id'].'">'.htmlspecialchars($notif['user_name']) .'</a>  
                                            </div>
                                            <a class="dropdown-item mx-0 p-0 rounded d-flex flex-column text-primary text-decoration-none" style="width: auto; font-weight: 500;"
                                            href="openNotifications.php?notif='.$notif['id'].'&search='.$notif['go_page_id'].'">
                                            liked your thread
                                            </a>
                                            <img src="images/liked.png" width="20px" style="margin-top: 2px;"/>
    
                            
                             
                             </li>
                             <small class="text-muted" style="position: relative;
                                                        left: 165px;
                                                        font-size: 11px;
                                                        bottom: 30px;">
    
                                 '. timeAgo($notif['created_at']) .'
                             </small>
                         ';
                            break;

                        //    case 6
                            case 'search-comment-like':
                                echo '<li style="transition: background-color 0.5s ease;
                                                display: flex;
                                                align-items: flex-start;
                                                gap: 5px;
                                                height: 50px;
                                                justify-content: center;
                                                padding-top: 5px;" class="shadow-sm mt-2 bg-light">
                                                <div class="fw-semibold text-primary mb-1 text-center">
                                                  <a class="text-decoration-none text-dark mx-0" href="profile.php?user_id='.$notif['from_user_id'].'">'.htmlspecialchars($notif['user_name']) .'</a>  
                                                </div>
                                                
                                                <a class="dropdown-item mx-0 p-0 rounded d-flex flex-column text-primary text-decoration-none" style="width: auto; font-weight: 500;"
                                                href="openNotifications.php?notif='.$notif['id'].'&search='.$notif['go_page_id'].'">
                                                
                                                liked your comment
                                                
                                                </a>
                                                <img src="images/liked.png" width="20px" style="margin-top: 2px;"/>
        
                                
                                 
                                 </li>
                                 <small class="text-muted" style="position: relative;
                                                            left: 165px;
                                                            font-size: 11px;
                                                            bottom: 30px;">
        
                                     '. timeAgo($notif['created_at']) .'
                                 </small>
                             ';
                                break;

                                
                        //    case 7
                            case 'thread-replay':
                                echo '<li style="transition: background-color 0.5s ease;
                                                display: flex;
                                                align-items: flex-start;
                                                gap: 5px;
                                                height: 50px;
                                                justify-content: center;
                                                padding-top: 5px;" class="shadow-sm mt-2 bg-light">
                                                <div class="fw-semibold text-primary mb-1 text-center">
                                                  <a class="text-decoration-none text-dark mx-0" href="profile.php?user_id='.$notif['from_user_id'].'">'.htmlspecialchars($notif['user_name']) .'</a>  
                                                </div>
                                                
                                                <a class="dropdown-item mx-0 p-0 rounded d-flex flex-column text-primary text-decoration-none" style="width: auto; font-weight: 500;"
                                                href="openNotifications.php?notif='.$notif['id'].'&threadid='.$notif['reference_id'].'&quetioner='.$notif['go_page_id'].'">
                                                
                                                Replay your thread 
                                                
                                                </a>
                                                <img src="images/replay.png" width="20px" style="margin-top: 2px;"/>
        
                                
                                 
                                 </li>
                                 <small class="text-muted" style="position: relative;
                                                            left: 165px;
                                                            font-size: 11px;
                                                            bottom: 30px;">
        
                                     '. timeAgo($notif['created_at']) .'
                                 </small>
                             ';
                                break;

                    // default case 
                    default:
                    echo '<li style="transition: background-color 0.5s ease;
                    display: flex;
                    align-items: flex-start;
                    gap: 5px;
                    height: 50px;
                    justify-content: center;
                    padding-top: 5px;" class="shadow-sm mt-2 bg-light">
                    
                    
                    <div class="fw-semibold text-primary mb-1 text-center">
                      <a class="text-decoration-none text-dark mx-0" href="profile.php?user_id='.$notif['from_user_id'].'">'.htmlspecialchars($notif['user_name']) .'</a>  
                    </div>
                    <a class="dropdown-item mx-0 p-0 rounded d-flex flex-column text-primary text-decoration-none" style="width: auto; font-weight: 500;"
                    href="openNotifications.php?notif='.$notif['id'].'&catid='.$notif['go_page_id'].'">
                    Unknown Notification
                    </a>
                    <img src="images/liked.png" width="20px" style="margin-top: 2px;"/>

    
     
                    </li>
                    <small class="text-muted" style="position: relative;
                                                left: 165px;
                                                font-size: 11px;
                                                bottom: 30px;">

                        '. timeAgo($notif['created_at']) .'
                    </small>
                ';
                    break;
                }
            
              
               

            }
            
            
            ?>
        <?php endif; ?>



        
       
    </ul>
</li>



        <?php
                $user_id = $_SESSION['sno'];
                   // Get current user’s profile image correctly
                  $user_data_sql = "SELECT * FROM users WHERE user_id = '$user_id'";
                  $user_data_result = mysqli_query($conn, $user_data_sql);
                  $current_user = mysqli_fetch_assoc($user_data_result);
                  // echo $current_user['profile_image'];

                  $profile_photo = !empty($current_user['profile_image']) 
                      ? '' . htmlspecialchars($current_user['profile_image']) 
                      : 'images/user_img2.png';


                    // echo '<img src=""  class="rounded-circle" width="45" height="50">';
                    
                 
       echo '<a href="profile.php?user_id='.$_SESSION['sno'].'"><img type="button" class="mx-4" src="' . $profile_photo . '" style=" border-radius: 50%;" height="55px"
          width="55px" ></img></a>';
            }
            else {
        echo '<button class="btn btn-light mx-3 border" id="btn" style="width: 80px;" type="button" data-bs-toggle="modal" data-bs-target="#signupModal">Signup</button>
        
        <a class="btn btn-light mx-3 border" id="btn" style="width: 90px;" type="button" href="messageList.php">Message</a>';
      }
     
    echo '</div>
    </nav>
    </div>';
    ?>
</body>


<!-- Bootstrap 5 JS (with Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>





</html>