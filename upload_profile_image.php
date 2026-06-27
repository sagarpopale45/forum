<?php
session_start();
require 'db_connect.php';

if (isset($_FILES['profile_image']) && isset($_SESSION['sno'])) {
    $userId = $_SESSION['sno'];
    $file = $_FILES['profile_image'];
    
    // Validate file
    $filename = basename($file['name']);
    $targetDir = "uploads/";
    $targetPath = $targetDir . $filename;

    // Optional: Validate image MIME type, size, etc.
    $filename = "uploads/". $filename;

    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        // Save in DB
        $stmt = $conn->prepare("UPDATE users SET profile_image = ? WHERE user_id = ?");
        $stmt->bind_param("si", $filename, $userId);
        if ($stmt->execute()) {
            $_SESSION['upload_success'] = "Profile photo updated successfully.";
        } else {
            $_SESSION['upload_error'] = "Database update failed.";
        }
    } else {
        $_SESSION['upload_error'] = "Failed to upload image.";
    }
} else {
    $_SESSION['upload_error'] = "No file uploaded or not logged in.";
}

header("Location: profile.php?user_id=" . $_SESSION['sno']);
exit();
