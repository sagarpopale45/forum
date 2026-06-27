<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <!-- <style>
      {
        background-color: black;
      }
    </style> -->

    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php 
include 'header.php';
?>

  <?php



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
  <div class="container" style="height: 1000px;
    position: relative;
    top: 145px">

<?php
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {
echo 
'<div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h1 class="card-title text-center mb-2">Contact Us</h1>
                    <p class="text-center mb-4">If you have questions, suggestions, or need support, please use the form below.</p>

                    <form action="_handleContact.php" method="POST" class="needs-validation" novalidate>

                        <div class="mb-3">
                            <label for="email" class="form-label">Your Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                            <div class="invalid-feedback">Please enter a valid email address.</div>
                        </div>

                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject</label>
                            <input type="text" class="form-control" id="subject" name="subject" required>
                            <div class="invalid-feedback">Please enter a subject.</div>
                        </div>

                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
                            <div class="invalid-feedback">Please enter your message.</div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-dark btn-lg">Send Message</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
';
}

else{
  echo '
  <div class="card shadow-sm border-0 rounded-4 mx-auto" style="max-width: 900px;">
    <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-center p-4">
      <h4 class="mb-3 mb-md-0 text-dark">Signup to Contact Us</h4>
      <button class="btn btn-outline-dark px-3 py-2" type="button" data-bs-toggle="modal" data-bs-target="#signupModal">
        Signup
      </button>
    </div>
  </div>

';
}

include 'footer.php';
?>
</div>

</body>
<!-- Bootstrap JS & Form Validation Script -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Bootstrap 5 form validation
(() => {
  'use strict';
  const forms = document.querySelectorAll('.needs-validation');
  Array.from(forms).forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
      }
      form.classList.add('was-validated');
    }, false);
  });
})();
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

</html>
