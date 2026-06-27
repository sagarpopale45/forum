<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sidebart</title>
    
 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        
        #offcanvasScrolling{
            background-color: #212529; 
            color: white;
            max-height: 300px;
            overflow: hidden;
            width: 15vw;
            margin: 92px 0px 0px 0px;
            border-radius: 3% ;
      }
      .offcanvas-body ul li{
        list-style-type: none;
        font-size: 17px;
        margin: 0px 0px 17px 0px;
      }

      .offcanvas-body ul li a{
        color: white;
        text-decoration: none;
      }
    </style>
</head>
<body>    
            <div class="offcanvas offcanvas-end" style="width: 200xp;" data-bs-scroll="true" data-bs-backdrop="false" tabindex="-1"
                id="offcanvasScrolling">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title" id="offcanvasScrollingLabel">Menu</h5>
                    <button type="button" class="btn-close btn-outline-white bg-white" data-bs-dismiss="offcanvas"></button>
                </div>
                <div class="offcanvas-body">
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="">About</a></li>
                        <li><a href="">Categories</a></li>
                        <?php 
                         if(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true){
                             echo  '<li>
                                <a href="partials/_logout.php" type="submit">Logout</a>
                                </li>';
            
                            }
                            else{
                                echo '<li><a href="" data-bs-toggle="modal" data-bs-target="#signupModal">Signup</a></li>
                                 <li><a href="" data-bs-toggle="modal" data-bs-target="#loginModal">Login</a></li>';
                            }
                            ?>
                            <li><a href="">More</a></li>
                    </ul>
                </div>
            </div>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
