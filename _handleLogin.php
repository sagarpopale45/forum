<?php
include 'db_connect.php';
include 'script.php';
session_start();
$signupsuccess = "false";

 //checking if url of previous page has any get request
 $referer = $_SERVER['HTTP_REFERER'] ?? 'index.php';

 // Parse the URL to check if it has a query string
 $hasQueryString = false;
 $parsedUrl = parse_url($referer);
 
 if (isset($parsedUrl['query'])) {
     $hasQueryString = true;
 }

        if($_SERVER['REQUEST_METHOD'] == 'POST'){
                $user = $_POST['loginUser'];
                $pass = $_POST['loginPassword'];

                if($user == '' || $pass == ''){
                    $_SESSION['login_alert'] = "error";
                    $showAlert = " Please enter valid information.";

                    if ($hasQueryString) {
                        $redirectTo = $referer . "&alert=$showAlert";
                    } else {
                        $redirectTo = $referer . "?alert=$showAlert";
                    }
                    
                    header("Location: $redirectTo");
                    exit;
                    
                } 
            
                $exist_sql = "SELECT * FROM `users` WHERE user_name = '$user'";
                $result = mysqli_query($conn, $exist_sql);
                $num_Rows = mysqli_num_rows($result);
                if ($num_Rows == 1) {
                    $row = mysqli_fetch_assoc($result);
                    if($pass == $row['user_pass']){
                        // echo 'password verified';
                        // $showAlert = $user.' successfully logged in.';
                    
                        $_SESSION['loggedin'] = true;
                        $_SESSION['sno'] = $row['user_id'];
                        $_SESSION['user'] = $user;
                        $_SESSION['login_alert'] = "success";
                        $showAlert = $user." successfully loged in.";

                         if ($hasQueryString) {
                            $redirectTo = $referer . "&alert=$showAlert";
                        } else {
                            $redirectTo = $referer . "?alert=$showAlert";
                        }
                        
                        header("Location: $redirectTo");
                        exit;

                        }
                        else {
                            $_SESSION['login_alert'] = "error";
                            $showAlert = $user." Passwords not matching, Enter valid password.";

                            if ($hasQueryString) {
                                $redirectTo = $referer . "&alert=$showAlert";
                            } else {
                                $redirectTo = $referer . "?alert=$showAlert";
                            }
                            
                            header("Location: $redirectTo");
                            exit;
                        }    
                }
                else {
                    $_SESSION['login_alert'] = "error";
                    $showAlert = $user." user not exists.";

                     if ($hasQueryString) {
                        $redirectTo = $referer . "&alert=$showAlert";
                    } else {
                        $redirectTo = $referer . "?alert=$showAlert";
                    }
                    
                    header("Location: $redirectTo");
                    exit;  
                        }   

        }
        else{
            $showAlert = " Something went wrong, Try again later.";
                    
            if ($hasQueryString) {
               $redirectTo = $referer . "&alert=$showAlert";
           } else {
               $redirectTo = $referer . "?alert=$showAlert";
           }
           
           header("Location: $redirectTo");
           exit;  
               

        }

?>