<?php
include '../config.php';
$admin = new Admin();

if (isset($_GET['r'])) {
    $role = $_GET['r'];
    if ($role == 'admin') {
        session_destroy();
        unset($_SESSION['a_id']);

        echo "<script>alert('logout success');
        window.location.href='../index.php';</script>";
    } else if ($role == 'farmer') {
        session_destroy();
        unset($_SESSION['f_id']);

        echo "<script>alert('logout success');
        window.location.href='../index.php';</script>";
    } else if ($role == 'delivery') {
        session_destroy();
        unset($_SESSION['d_id']);

        echo "<script>alert('logout success');
        window.location.href='../index.php';</script>";
    } else {
        session_destroy();
        unset($_SESSION['u_id']);

        echo "<script>alert('logout success');
        window.location.href='../index.php';</script>";
    }
}
