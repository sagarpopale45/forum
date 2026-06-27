
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
     integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    
    <title>Forum</title>

</head>

<body>

    <?php
  include 'header.php';
  include 'db_connect.php';


  // var_dump($_SESSION['login_alert'], $_SESSION['alert_message']);





  ?>
    <div class="header text-center my-4" style="min-height: 2000px; position: relative;
    top: 100px;">
    <?php
    //alert boxes for signup, login and logout
if (isset($_SESSION['login_alert'])) {
  // echo "Sagar";
    $alertType = $_SESSION['login_alert'];
    // $alertMessage = isset($_SESSION['alert_message']) ? $_SESSION['alert_message'] : '';

    if ($alertType === "success") {
        echo '
        <div class="alert alert-dismissible fade show text-white d-flex align-items-center" role="alert"
           style="background: linear-gradient(135deg,rgb(37, 37, 37),rgb(57, 58, 57)); 
                  border: none; padding: 1rem 1.5rem;
                  height: 70px; width: 100vw; border-radius: 10px; position: relative;
                  bottom: 23px;">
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
                  height: 70px; width: 100vw; border-radius: 10px; position: relative;
                  bottom: 23px;">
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
                  height: 70px; width: 100vw; border-radius: 10px; position: relative;
                  bottom: 23px;">
          <i class="bi bi-patch-check-fill me-3" style="font-size: 1.8rem;"></i>
          <div><strong>Success! </strong>' . htmlspecialchars($_GET['alert']) . '</div>
          <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"
                  style="filter: invert(100%); opacity: 1; position: relative; right: 10px;"></button>
      </div>';
    }
    elseif ($alertType === "contact_success") {
      echo '
         <div class="alert alert-dismissible fade show text-white d-flex align-items-center" role="alert"
           style="background: linear-gradient(135deg,rgb(37, 37, 37),rgb(57, 58, 57)); 
                  border: none; padding: 1rem 1.5rem;
                  height: 70px; width: 100vw; border-radius: 10px; position: relative;
                  bottom: 23px;">
          <i class="bi bi-patch-check-fill me-3" style="font-size: 1.8rem;"></i>
          <div><strong>Success! </strong>' . htmlspecialchars($_GET['alert']) . '</div>
          <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"
                  style="filter: invert(100%); opacity: 1; position: relative; right: 10px;"></button>
      </div>';

    }

    // Clear the alert
    unset($_SESSION['login_alert']);
    // unset($_SESSION['alert_message']);
}

    ?>
        <p class="text-center display-5">Welcome to weDiscuss</p>
        <h6 class="display-6">Categories</h6>

        <div class="row justify-content-md-center mx-5">
            <?php
            $sql= " SELECT * FROM `categories`";
            $result = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($result)){
             echo '<div class="col col-lg-auto my-2 mx-3">
            <div class="card p-2 my-3" style="width: 18rem; height: 450px;">
            <img src="images/img'.$row['_id'].'.jpg" class="card-img-top" width="200px" height="200px">
            <div class="card-body">
            <h5 class="card-title">'.$row['_name'].'</h5>
            <p class="card-text">'.$row['_desc'].'</p>
            <a href="threadList.php?catid='.$row['_id'].'" class="btn btn-primary bottom">Threads</a>
            </div>
            </div>
            </div>';
      }
      ?>
        </div>
        <!-- </div> -->

    </div>


    <?php
    include 'footer.php';
    ?>


</body>
<script>
 setTimeout(() => {
        const alert = document.querySelector('.alert');
        if (alert) {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }
    }, 2000); // Closes alert after 5 seconds


</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


</html>