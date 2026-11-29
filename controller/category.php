<?php
include '../config.php';
$admin = new Admin();
if (isset($_POST['submit'])) {
    $sc_name = $_POST['sc_name'];
    $c_id = $_POST['c_id'];
    $price = $_POST['price'];




    $path = "uploads/" . basename($_FILES['image']['name']);
    move_uploaded_file($_FILES['image']['tmp_name'], $path);

    $st = $admin->ret("select * from `sub_category` where `sc_name`='$sc_name'");
    $count = $st->rowCount();

    if ($count == 0) {
        $stmt = $admin->cud("INSERT INTO `sub_category`(`sc_name`, `price_kg`, `c_id`, `sc_image`, `sc_status`) VALUES ('$sc_name','$price','$c_id','$path','active')", "inserted");

        echo "<script>alert('Category Details added successfully.');
        window.location.href='../admin/category.php';</script>";
    } else {

        echo "<script>alert('Category already exists.');
        window.location.href='../admin/add-category.php';</script>";
    }
}


if (isset($_GET['id'])) {
    $sc_id = $_GET['id'];
    $stmt = $admin->cud("DELETE FROM `sub_category` WHERE `sc_id`='$sc_id'", "deleted");

    echo "<script>alert('Category Details deleted successfully.');
    window.location.href='../admin/category.php';</script>";
}



if (isset($_POST['edit'])) {
    $sc_name = $_POST['sc_name'];
    $c_id = $_POST['c_id'];
    $price = $_POST['price'];
    $id = $_POST['sc_id'];

    $path = "uploads/" . basename($_FILES['image']['name']);




    if ($path == 'uploads/') {
        $stmt = $admin->cud("UPDATE `sub_category` SET `sc_name`='$sc_name',`c_id`='$c_id',`price_kg`='$price' WHERE `sc_id`='$id'", "updated");

        echo "<script>alert('sub_categorys Details updated successfully.');
        window.location.href='../admin/category.php';</script>";
    } else {
        move_uploaded_file($_FILES['image']['tmp_name'], $path);
        $stmt = $admin->cud("UPDATE `sub_category` SET `sc_name`='$sc_name',`c_id`='$c_id',`price_kg`='$price',`image`='$path' WHERE `sc_id`='$id'", "updated");

        echo "<script>alert('sub_categorys Details updated successfully.');
        window.location.href='../admin/category.php';</script>";
    }
}
