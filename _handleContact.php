<?php

include 'db_connect.php';
session_start();
$email = $_POST['email'];
$subject = $_POST['subject'];
$message = $_POST['message'];

$user_id = $_SESSION['sno'];

$sql = "INSERT INTO `contact_users` (`id`, `user_id`, `email`, `subject`, `message`) VALUES (NULL, '$user_id', '$email', '$subject', '$message');";
$result = mysqli_query($conn, $sql);


if($result){
    $showAlert = ' Your Contact Information saved Successfully wait for Responce.';
    $_SESSION['login_alert'] = "contact_success";
    header("Location: index.php?alert=$showAlert");
    exit();
}
else{
    $showAlert = " Something went Wrong, Please Try again later.";
    $_SESSION['login_alert'] = "contact_user";
    header("Location: index.php?alert=$showAlert");
    exit();



}





?>