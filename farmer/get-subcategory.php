


<?php
include '../config.php';
$admin = new Admin();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $admin->ret("select * from `sub_category` where `c_id`='$id'");
    echo "<option selected disabled>select category</option>";
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

        echo "<option value='" . $row['sc_id'] . "'>" . $row['sc_name'] . "</option>";
    }
}



?>