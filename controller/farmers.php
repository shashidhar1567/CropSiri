<?php
include '../config.php';
$admin = new Admin();
if (isset($_POST['submit'])) {
    $fname = $_POST['fname'];
    $femail = $_POST['femail'];
    $fpassword = md5($_POST['fpassword']);
    $faddress = $_POST['faddress'];
    $fphone = $_POST['fphone'];



    $st = $admin->ret("select * from `farmer` where `femail`='$femail'");
    $count = $st->rowCount();

    if ($count == 0) {
        $stmt = $admin->cud("INSERT INTO `farmer`( `fname`, `femail`, `fpassword`, `fphone`, `faddress`, `fstatus`) VALUES ('$fname','$femail','$fpassword','$fphone','$faddress','active')", "inserted");

        echo "<script>alert('Registration Success.');
        window.location.href='../login.php';</script>";
    } else {

        echo "<script>alert('email already exists.');
        window.location.href='../login.php';</script>";
    }
}


if (isset($_GET['id'])) {
    $f_id = $_GET['id'];
    $stmt = $admin->cud("DELETE FROM `farmer` WHERE `f_id`='$f_id'", "deleted");

    echo "<script>alert('Farmers Details deleted successfully.');
    window.location.href='../admin/farmers.php';</script>";
}



if (isset($_POST['edit'])) {
    $fname = $_POST['fname'];
    $femail = $_POST['femail'];
    $faddress = $_POST['faddress'];
    $fphone = $_POST['fphone'];
    $id = $_POST['id'];

    $path = "uploads/" . basename($_FILES['fprofile']['name']);




    if ($path == 'uploads/') {
        $stmt = $admin->cud("UPDATE `farmer` SET `fname`='$fname',`femail`='$femail',`fphone`='$fphone',`faddress`='$faddress' WHERE `f_id`='$id'", "updated");

        echo "<script>alert('Farmers Details updated successfully.');
        window.location.href='../admin/farmers.php';</script>";
    } else {
        move_uploaded_file($_FILES['fprofile']['tmp_name'], $path);
        $stmt = $admin->cud("UPDATE `farmer` SET `fname`='$fname',`femail`='$femail',`fphone`='$fphone',`faddress`='$faddress',`profile`='$path' WHERE `f_id`='$id'", "updated");

        echo "<script>alert('Farmers Details updated successfully.');
        window.location.href='../admin/farmers.php';</script>";
    }
}


if (isset($_POST['update'])) {
    $fname = $_POST['fname'];
    $femail = $_POST['femail'];
    $faddress = $_POST['faddress'];
    $fphone = $_POST['fphone'];
    $id = $_POST['id'];

    $path = "uploads/" . basename($_FILES['fprofile']['name']);




    if ($path == 'uploads/') {
        $stmt = $admin->cud("UPDATE `farmer` SET `fname`='$fname',`femail`='$femail',`fphone`='$fphone',`faddress`='$faddress' WHERE `f_id`='$id'", "updated");

        echo "<script>alert('Profile updated successfully.');
        window.location.href='../farmer/profile.php';</script>";
    } else {
        move_uploaded_file($_FILES['fprofile']['tmp_name'], $path);
        $stmt = $admin->cud("UPDATE `farmer` SET `fname`='$fname',`femail`='$femail',`fphone`='$fphone',`faddress`='$faddress',`profile`='$path' WHERE `f_id`='$id'", "updated");

        echo "<script>alert('Profile updated successfully.');
        window.location.href='../farmer/profile.php';</script>";
    }
}




if (isset($_POST['change_password'])) {
    $old_password = md5($_POST['old_password']);
    $new_password = md5($_POST['new_password']);
    $id = $_POST['id'];
    $stmt = $admin->ret("select * from `farmer` where `f_id`='$id' and `fpassword`='$old_password'");
    $count = $stmt->rowCount();
    if ($count > 0) {
        $st = $admin->cud("update `farmer` set `fpassword`='$new_password' where `f_id`='$id'", "updated");
        echo "<script>alert('Change Password successful.');
        window.location.href='../farmer/change_passoword.php';</script>";
    } else {
        echo "<script>alert('Change Password unsuccessful.');
        window.location.href='../farmer/change_passoword.php';</script>";
    }
}
