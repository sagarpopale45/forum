<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
   <link rel="stylesheet" href="welcome_style.css">

  <title>Welcome to weDiscuss</title>
</head>
<body>
  <?php
  // include 'header.php';
  ?>
  <div class="container">


    <div class="form-container">
        <h2>Login</h2>

        <form action="">
            
            <div class="form-group">
                <input type="email" required>
                <label for="">Email</label>
                <i class="fa-solid fa-envelope"></i>
            </div>

            <div class="form-group">
                <input type="password" required>
                <label for="">Password</label>
                <i class="fa-solid fa-lock"></i>
            </div>

            <p><input type="checkbox">Remember Me <a href="#">Forget Password</a></p>

            <input id="btn" type="submit" value="Login">

            <p>Don't have a account? <a href="#">Register</a></p>

        </form>
    </div>


  </div>
</body>
</html>