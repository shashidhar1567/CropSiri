<?php
include '../config.php';
$admin = new Admin();
if (!isset($_SESSION['a_id'])) {

    echo "<script>alert('You have not logged in.');
  window.location.href='../register/login.php';</script>";
}



?>


<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Crop-Siri</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="robots" content="all,follow">
    <!-- Google fonts - Poppins -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,700">
    <!-- Choices CSS-->
    <link rel="stylesheet" href="vendor/choices.js/public/assets/styles/choices.min.css">
    <!-- theme stylesheet-->
    <link rel="stylesheet" href="css/style.sea.css" id="theme-stylesheet">
    <!-- Custom stylesheet - for your changes-->
    <link rel="stylesheet" href="css/custom.css">
    <!-- Favicon-->
    <link rel="shortcut icon" href="img/favicon.ico">
    <!-- Tweaks for older IEs--><!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script><![endif]-->
    <link rel="stylesheet" href="profile.css">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet" />
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet" />
    <!-- MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.min.css" rel="stylesheet" />
    <!-- MDB -->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.umd.min.js"></script>

</head>

<body>
    <div class="page">
        <!-- Main Navbar-->
        <?php include 'topbar.php'; ?>
        <div class="page-content d-flex align-items-stretch">
            <!-- Side Navbar -->
            <?php include 'sidebar.php'; ?>
            <div class="content-inner w-100">
                <!-- Page Header-->
                <header class="bg-white shadow-sm px-4 py-3 z-index-20">
                    <div class="container-fluid px-0">
                        <h2 class="mb-0 p-1">Purchase Stock</h2>
                    </div>
                </header>
                <!-- Breadcrumb-->
                <div class="bg-white">
                    <div class="container-fluid">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0 py-3">
                                <li class="breadcrumb-item"><a class="fw-light" href="index.php">Home</a></li>
                                <li class="breadcrumb-item active fw-light" aria-current="page">Purchase Stock</li>
                                <li style="margin-left: 700px;">
                                    <select class="form-control" name="c_id" required="" onchange="filter_cat(this.value)">
                                        <option selected disabled>select category</option>
                                        <option value="all">All</option>
                                        <?php
                                        $st = $admin->ret("select * from `category`");
                                        while ($r = $st->fetch(PDO::FETCH_ASSOC)) {
                                        ?>
                                            <option value="<?php echo $r['c_id']; ?>"><?php echo $r['cname']; ?></option>

                                        <?php
                                        }

                                        ?>

                                        <?php ?>
                                    </select>
                                </li>
                            </ol>
                        </nav>
                    </div>
                </div>




                <div class="container mt-5 mb-5" style="margin-left: -20px;">

                    <div class="d-flex justify-content-center row">

                        <div class="col-md-10">
                            <?php
                            if (isset($_GET['id'])) {
                                $id = $_GET['id'];
                                if ($id == 'all') {
                                    $stmt = $admin->ret("select * from `farmer_product` inner join `category` on farmer_product.c_id=category.c_id inner join `sub_category` on farmer_product.sc_id=sub_category.sc_id inner join `farmer` on farmer_product.f_id=farmer.f_id");
                                } else {
                                    $stmt = $admin->ret("select * from `farmer_product` inner join `category` on farmer_product.c_id=category.c_id inner join `sub_category` on farmer_product.sc_id=sub_category.sc_id inner join `farmer` on farmer_product.f_id=farmer.f_id where  farmer_product.c_id='$id'");
                                }
                            } else {
                                $stmt = $admin->ret("select * from `farmer_product` inner join `category` on farmer_product.c_id=category.c_id inner join `sub_category` on farmer_product.sc_id=sub_category.sc_id inner join `farmer` on farmer_product.f_id=farmer.f_id ");
                            }
                            $count = $stmt->rowCount();
                            if ($count == 0) {
                            ?><tr>
                                    <td>


                                        <div class="ms-3">
                                            <p style="color: red;">No records found</p>

                                        </div>

                                    </td>
                                </tr>
                            <?php
                            }

                            $i = 1;
                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            ?>


                                <div class="row p-2 bg-white border rounded">
                                    <div class="col-md-3 mt-1"><img class="img-fluid img-responsive rounded product-image" src="../controller/<?php echo $row['fp_image']; ?>"></div>
                                    <div class="col-md-6 mt-1">
                                        <h5><?php echo $row['sc_name']; ?></h5>
                                        <div class="d-flex flex-row">
                                            <div class="ratings mr-2"></div><span class="badge-warning"><?php echo $row['cname']; ?></span>
                                        </div>

                                        <p class="text-justify text-truncate para mb-0"><?php echo $row['fp_desc']; ?><br><br></p>

                                        <p class="text-primary">Contact:<?php echo $row['fname']; ?><br>
                                            <?php echo $row['femail']; ?><br>
                                            <?php echo $row['fphone']; ?><br>
                                            <?php echo $row['faddress']; ?></p>
                                    </div>
                                    <div class="align-items-center align-content-center col-md-3 border-left mt-1">
                                        <div class="d-flex flex-row align-items-center">
                                            <h4 class="mr-1">Rs/-<?php echo $row['total_price']; ?></h4><span class="strike-text">(<?php echo $row['qty_kg']; ?> Kg)</span>
                                        </div>
                                        <h6 class="text-success">Rs /-<?php echo $row['price_kg']; ?> per kg</h6>
                                        <h6 class="badge rounded-pill badge-danger"><?php echo $row['fp_status']; ?></h6>
                                        <h6 class="badge rounded-pill badge-success"><?php echo $row['fp_date']; ?></h6>

                                        <?php
                                        if ($row['fp_status'] == 'uploaded') {
                                        ?>
                                            <div class="d-flex flex-column mt-4">
                                                
                                            <a class="btn btn-outline-dark btn-sm mt-2" type="button" data-bs-toggle="modal" data-bs-target="#paymentModal<?php echo $row['fp_id']; ?>" style="background-color: #796AEE;color:white;">
    <i class='bx bx-rupee'></i>

    Purchase
</a>

<!-- Payment Modal -->
<div class="modal fade" id="paymentModal<?php echo $row['fp_id']; ?>" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="paymentModalLabel">Payment Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="../controller/purchase-product.php" method="post">
                <!-- Total Amount Display -->
                <h5>Total Amount: <span id="totalAmount">₹<?php echo $row['total_price']; ?></span></h5>

                <!-- Paid To Details -->
                <p><strong>Paid To:</strong> <span id="paidTo">Select a Payment Method</span></p>
                <input type="hidden" name="amt" value="<?php echo $row['total_price']; ?>">
                <input type="hidden" name="fid" value="<?php echo $row['f_id']; ?>">
                <input type="hidden" name="fpid" value="<?php echo $row['fp_id']; ?>">
                <input type="hidden" name="sc_id" value="<?php echo $row['sc_id']; ?>">

                <hr>

                <!-- Payment Options - Radio Buttons -->
                <p>Select your preferred payment method:</p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="mode" id="upiRadio" value="upi" onclick="togglePaymentMode()">
                    <label class="form-check-label" for="upiRadio">UPI Payment</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="mode" id="codRadio" value="cod" onclick="togglePaymentMode()">
                    <label class="form-check-label" for="codRadio">Cash on Delivery (COD)</label>
                </div>

                <!-- UPI Payment Section (Initially Hidden) -->
                <!-- <div id="upiSection" class="mt-3" style="display: none;">
                    <h6>Scan QR Code & Enter Transaction ID</h6>
                    <img src="https://via.placeholder.com/200" alt="UPI QR Code" class="img-fluid mb-2">
                    <p><strong>UPI ID:</strong> <span id="upiId">payment@upi</span></p>
                    <input type="text" id="transactionId" class="form-control mb-2" placeholder="Enter Transaction ID" name="transactionid">
                </div> -->
            </div>
            <div class="modal-footer">
                <button class="btn btn-dark w-100" name="pay">Submit Payment</button>
            </div>


            </form>
        </div>
    </div>
</div>

<!-- JavaScript for Payment Actions -->
<script>
    function togglePaymentMode() {
        let upiSection = document.getElementById("upiSection");
        let paidTo = document.getElementById("paidTo");
        let upiRadio = document.getElementById("upiRadio").checked;
        let codRadio = document.getElementById("codRadio").checked;

        if (upiRadio) {
            upiSection.style.display = "block";
            paidTo.innerText = "UPI ID: payment@upi";
        } else {
            upiSection.style.display = "none";
            paidTo.innerText = "Cash on Delivery";
        }
    }

    
    
</script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
                                            
                                            
                                            <a class="btn btn-outline-danger btn-sm mt-2" type="button" href="../controller/reject-product.php?id=<?php echo $row['fp_id']; ?>">Reject</a></div>

                                        <?php
                                        } else if ($row['fp_status'] == 'purchased') {
                                        ?>
                                            <!-- Button to trigger modal -->
                                            <button class="btn btn-outline-danger btn-sm mt-2" type="button" >
    <i class='bx bx-rupee'></i>

    Purchased
</button>

<!-- Payment Modal -->


<!-- JavaScript for Payment Actions -->


                                        <?php
                                        } ?>


<div>
    <p class="text-warning">Payment Mode:<?php echo $row['mode']; ?></p>
</div>


                                    </div>
                                </div>

                            <?php } ?>



                            <script>
                                function filter_cat(id) {
                                    window.location.href = "purchase_stock.php?id=" + id;

                                }
                            </script>



                        </div>
                    </div>
                </div>
                <!-- Page Footer-->
                <?php include 'footer.php'; ?>
            </div>
        </div>
    </div>
    <!-- JavaScript files-->
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/chart.js/Chart.min.js"></script>
    <script src="vendor/just-validate/js/just-validate.min.js"></script>
    <script src="vendor/choices.js/public/assets/scripts/choices.min.js"></script>
    <!-- Main File-->
    <script src="js/front.js"></script>
    <script>
        // ------------------------------------------------------- //
        //   Inject SVG Sprite - 
        //   see more here 
        //   https://css-tricks.com/ajaxing-svg-sprite/
        // ------------------------------------------------------ //
        function injectSvgSprite(path) {

            var ajax = new XMLHttpRequest();
            ajax.open("GET", path, true);
            ajax.send();
            ajax.onload = function(e) {
                var div = document.createElement("div");
                div.className = 'd-none';
                div.innerHTML = ajax.responseText;
                document.body.insertBefore(div, document.body.childNodes[0]);
            }
        }
        // this is set to BootstrapTemple website as you cannot 
        // inject local SVG sprite (using only 'icons/orion-svg-sprite.svg' path)
        // while using file:// protocol
        // pls don't forget to change to your domain :)
        injectSvgSprite('https://bootstraptemple.com/files/icons/orion-svg-sprite.svg');
    </script>
    <!-- FontAwesome CSS - loading as last, so it doesn't block rendering-->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.1/css/all.css" integrity="sha384-fnmOCqbTlWIlj8LyTjo7mOUStjsKC4pOpQbqyi7RrhN7udi9RwhKkMHpvLbHG9Sr" crossorigin="anonymous">
</body>

</html>