<?php
// LOGIKA KAMU - UNTUK PROTECT SESSION

function startSession()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}


function requireLogin()
{
    startSession();

    if (!isset($_SESSION['username'])) {
        header("Location: login.php");
        exit;
    }
}

function currentUser()
{
    startSession();
    return isset($_SESSION['username']) ? $_SESSION['username'] : null;
}


function logoutUser()
{
    startSession();
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}

?>