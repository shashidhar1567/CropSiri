<?php
include '../config.php';
$admin = new Admin();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $st = $admin->ret("select * from `sub_category` where `sc_id`='$id'");
    $r = $st->fetch(PDO::FETCH_ASSOC);
    echo "<input class='form-control' type='number' placeholder='Price Kg' name='price_kg' value='" . $r['price_kg'] . "'   id='price' required >";
}
