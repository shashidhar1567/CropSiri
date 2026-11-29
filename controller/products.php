<?php
include '../config.php';
$admin = new Admin();
if (isset($_POST['submit'])) {

    $pname = $_POST['pname'];
    $c_id = $_POST['c_id'];
    $stock_qty = $_POST['stock_qty'];
    $pdesc = $_POST['pdesc'];
    $sc_id = $_POST['sc_id'];
    $price = $_POST['price'];
    $unit = $_POST['unit'];
    $weight = $_POST['weight'];
    $total_qty = 0;

    if ($_POST['unit'] == 'Grams') {
        $total_qty = $weight * $stock_qty / 1000;
    } else {
        $total_qty = $weight * $stock_qty;
    }

    $st = $admin->ret("select * from `stock` where `sc_id`='$sc_id'");
    $row = $st->fetch(PDO::FETCH_ASSOC);
    $qty = $row['total_qty'];
    $new_qty = $qty - $total_qty;
    if ($total_qty < $qty) {
        $path = "uploads/" . basename($_FILES['pimage']['name']);
        move_uploaded_file($_FILES['pimage']['tmp_name'], $path);

        $stmt = $admin->cud("INSERT INTO `product`( `pname`, `pimage`, `pdesc`, `c_id`, `sc_id`, `weight`, `unit`, `stock_qty`, `price`,`pstatus`) VALUES ('$pname','$path','$pdesc','$c_id','$sc_id','$weight','$unit','$stock_qty','$price','available')", "saved");

        $st2 = $admin->cud("update `stock` set `total_qty`='$new_qty' where `sc_id`='$sc_id'", "updated");
        echo "<script>alert('Product Uploaded Successfully.');
        window.location.href='../admin/products.php';</script>";
    } else {
        echo "<script>alert('Product Quantity is out of stock.');
        window.location.href='../admin/add-products.php';</script>";
    }
}

if (isset($_GET['id'])) {
    $p_id = $_GET['id'];
    $sc_id = $_GET['scid'];
    $st = $admin->ret("select * from `product` where `p_id`='$p_id'");

    $row = $st->fetch(PDO::FETCH_ASSOC);
    $qty = $row['stock_qty'];
    $weight = $row['weight'];
    $unit = $row['unit'];

    $st1 = $admin->ret("select * from `stock` where `sc_id`='$sc_id'");
    $row1 = $st1->fetch(PDO::FETCH_ASSOC);


    $stock = $row1['total_qty'];


    if ($unit == 'Kg') {
        $new_qty = ($qty * $weight) + $stock;
    } else {
        $new_qty = ($qty * $weight) / 1000 + $stock;
    }
    $stmt = $admin->cud("update `stock` set `total_qty`='$new_qty'", "deleted");
    $stmt1 = $admin->cud("DELETE FROM `product` WHERE `p_id`='$p_id'", "deleted");

    echo "<script>alert('Your Product deleted successfully.');
    window.location.href='../admin/products.php';</script>";
}
