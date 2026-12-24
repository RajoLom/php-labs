<?php
session_start();

if (isset($_SESSION["last_activity"]) && time() - $_SESSION["last_activity"] > 300) {
    session_unset();
    session_destroy();
    session_start();
}

$_SESSION["last_activity"] = time();
