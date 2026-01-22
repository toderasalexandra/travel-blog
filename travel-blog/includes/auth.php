<?php session_start();


function requireLogin(){
    if(!isset($_SESSION['user'])) {
        header('Location: /travel-blog/public/login.php');
        exit;
    }
}
function requireRole($role) {
    requireLogin();

    if($_SESSION['user']['role'] !== $role) {
        die('Access denied');
    }
}

function isAdmin() {
    return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
    
}




    ?>