<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User</title>
</head>
<style>
    body{
    background:#eee;
}

.card{
    border:none;

    position:relative;
    overflow:hidden;
    border-radius:8px;
    cursor:pointer;
}



.card:hover::after{
    transform:scaleY(1);
}


.fonts{
    font-size:18px;
}

.social-list{
    display:flex;
    list-style:none;
    justify-content:center;
    padding:0;
}

.social-list li{
    padding:10px;
    color:#8E24AA;
    font-size:19px;
}


.buttons button:nth-child(1){
       border:1px solid #8E24AA !important;
       color:#8E24AA;
       height:40px;
}
.buttons button:nth-child(2){
       border:1px solid #8E24AA !important;
       color:#8E24AA;
       height:40px;
}

.buttons button:nth-child(1):hover{
       border:1px solid #8E24AA !important;
       color:#fff;
       height:40px;
       background-color:#8E24AA;
}

.buttons button:nth-child(2):hover{
       border:1px solid #8E24AA !important;
       color:#fff;
       height:40px;
       background-color:#8E24AA;
}


.buttons button:nth-child(2){
       border:1px solid #8E24AA !important;
       background-color:#8E24AA;
       color:#fff;
        height:40px;
}
</style>
<body>
<?php 
 include 'header.php';
 include 'sidebar.php';
?>
<?php 
 $user_id = $_SESSION['sno'];
 $sql = "SELECT user_name FROM `users` where user_id = '$user_id'";
 $result = mysqli_query($conn, $sql);
 $row = mysqli_fetch_assoc($result);
 $user_name = $row['user_name'];
 ?>
<div class="container mt-5">
    
    <div class="row d-flex justify-content-center">
        
        <div class="col-md-7">
            
            <div class="card p-3 py-4 d-flex justify-content-start">
                
                <div class="text-center">
                    <img src="https://i.imgur.com/bDLhJiP.jpg" width="100" class="rounded-circle">
                </div>
                
                <div class="text-center mt-3">
                    <h5 class="mb-0"><?php echo $row['user_name'];?></h5>
                    
                    
                     <ul class="">
                        <li><i class=""></i>Sagar Popale</li>
                        <li><i class=""></i>20/04/2024</li>
                        <li><i class=""></i>Cat Lover</li>
                        <li><i class=""></i>Linkedin</li>
                        <li><i class=""></i>Google</li>
                    </ul>
                    
                    <div class="buttons">
                        
                        <button class="btn btn-outline px-4">Follow</button>
                        <button class="btn btn-outline px-4 ms-3">Message</button>
                    </div>
                    
                    
                </div>
                
               
                
                
            </div>
            
        </div>
        
    </div>
    
</div>
</body>
</html>