<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$coneksi = mysqli_connect("localhost", "root", "", "perpus_amy");

//Check connection
if (mysqli_connect_errno()) {
    echo "Failed to connect to mysql : " . mysqli_connect_error();
}
?>