<?php
include '../config.php';
$admin = new Admin();





if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);
    $address = $_POST['address'];
    $phone = $_POST['phone'];


    $st = $admin->ret("select * from `user` where `uemail`='$email'");
    $count = $st->rowCount();

    if ($count == 0) {
        $stmt = $admin->cud("INSERT INTO `user`( `uname`, `uemail`, `upassword`, `uphone`, `uaddress`,`ustatus`) VALUES ('$name','$email','$password','$phone','$address','active')", "inserted");

        echo "<script>alert('users registered successfully.');
        window.location.href='../register/login.php';</script>";
    } else {

        echo "<script>alert('email already exists.');
        window.location.href='../register/user-register.php';</script>";
    }
}


if (isset($_POST['login'])) {
  
    $role = $_POST['role'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);


    if ($role == 'admin') {

        $stmt = $admin->ret("select * from `admin` where `aemail`='$email' and `apassword`='$password'");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $count = $stmt->rowCount();
        if ($count == 0) {

            echo "<script>alert('Invalid email or password');
            window.location.href='../register/login.php';</script>";
        } else {
            $_SESSION['a_id'] = $row['a_id'];

            echo "<script>alert('Login Success');
            window.location.href='../admin/index.php';</script>";
        }
    } else if ($role == 'farmer') {

        echo $password;
        echo $email;

        $stmt = $admin->ret("select * from `farmer` where `femail`='$email' and `fpassword`='$password'");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $count = $stmt->rowCount();
        if ($count == 0) {

            echo "<script>alert('Invalid email or password');
            window.location.href='../login.php';</script>";
        } else {
            $_SESSION['f_id'] = $row['f_id'];

            echo "<script>alert('Login Success');
            window.location.href='../farmer/index.php';</script>";
        }
    }
}
