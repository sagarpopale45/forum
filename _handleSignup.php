<?php
include 'db_connect.php';
include 'script.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['signupUser'];
    $pass = $_POST['signupPassword'];
    $c_pass = $_POST['signupcPassword'];

    //checking if url of previous page has any get request
    $referer = $_SERVER['HTTP_REFERER'] ?? 'index.php';

    // Parse the URL to check if it has a query string
    $hasQueryString = false;
    $parsedUrl = parse_url($referer);
    
    if (isset($parsedUrl['query'])) {
        $hasQueryString = true;
    }
    

    // signup logic starts from here 
    if ($pass == $c_pass) {
        $exist_sql = "SELECT * FROM `users` WHERE user_name = '$user'";
        $result = mysqli_query($conn, $exist_sql);
        // echo var_dump($result);
        $num_Rows = mysqli_num_rows($result);
        // echo $num_Rows;

        if ($num_Rows > 0) {
            $showAlert = 'User already exists.';
            $_SESSION['login_alert'] = 'error';

            if ($hasQueryString) {
                $redirectTo = $referer . "&alert=$showAlert";
            } else {
                $redirectTo = $referer . "?alert=$showAlert";
            }
            
            header("Location: $redirectTo");
            exit;

        } else if ($user == '' || $pass == '' || $c_pass == '') {
            $showAlert = 'Please enter valid information.';
            $_SESSION['login_alert'] = "error";
          if ($hasQueryString) {
                $redirectTo = $referer . "&alert=$showAlert";
            } else {
                $redirectTo = $referer . "?alert=$showAlert";
            }

            header("Location: $redirectTo");
            exit;
        } else {

            $sql = "INSERT INTO `users` (`user_name`, `user_pass`, `timestamp`) VALUES ('$user', '$pass', current_timestamp())";
            $result = mysqli_query($conn, $sql);


            if ($result) {


                $sql = "SELECT user_id FROM `users` WHERE user_name = '$user'";
                $result = mysqli_query($conn, $sql);
                $row = mysqli_fetch_assoc($result);
                //  echo $row['user_id'];

                $_SESSION['loggedin'] = true;
                $_SESSION['user'] = $user;
                $_SESSION['sno'] = $row['user_id'];



                if ($result) {
                    $_SESSION['login_alert'] = "success";
                    $showAlert = $user . ' successfully sign in.';
                    if ($hasQueryString) {
                        $redirectTo = $referer . "&alert=$showAlert";
                    } else {
                        $redirectTo = $referer . "?alert=$showAlert";
                    }
                    
                    header("Location: $redirectTo");
                    exit;

                } else {
                    $_SESSION['login_alert'] = 'error';
                    $showAlert = 'Something went wrong. You not signuped.';

                   if ($hasQueryString) {
                        $redirectTo = $referer . "&alert=$showAlert";
                    } else {
                        $redirectTo = $referer . "?alert=$showAlert";
                    }

                    header("Location: $redirectTo");
                    exit;
                }
            } else {
                $_SESSION['login_alert'] = 'error';
                $showAlert = 'Something went wrong. You not signuped.';

                if ($hasQueryString) {
                    $redirectTo = $referer . "&alert=$showAlert";
                } else {
                    $redirectTo = $referer . "?alert=$showAlert";
                }
                
                header("Location: $redirectTo");
                exit;
            }
        }
    } else {
        $_SESSION['login_alert'] =  "error";
        $showAlert = ' Passwords not matching, Enter valid password.';
        if ($hasQueryString) {
            $redirectTo = $referer . "&alert=$showAlert";
        } else {
            $redirectTo = $referer . "?alert=$showAlert";
        }
        
        header("Location: $redirectTo");
        exit;
    }
}
