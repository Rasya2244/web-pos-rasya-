<?php
session_start();

// Cek login
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Redirect jika belum login
function redirectIfNotLoggedIn() {
    if(!isLoggedIn()){
        header("Location: login.php");
        exit();
    }
}
?>