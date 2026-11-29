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
                        <h2 class="mb-0 p-1">Stocks</h2>
                    </div>
                </header>
                <!-- Breadcrumb-->
                <div class="bg-white">
                    <div class="container-fluid">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0 py-3">
                                <li class="breadcrumb-item"><a class="fw-light" href="index.php">Home</a></li>
                                <li class="breadcrumb-item active fw-light" aria-current="page">Stocks</li>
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
                        <section style="background-color: #fff;margin-left:-10px;">


<div class="row" style="margin-left: 3px;margin-top:-8px;">
                            <?php
                            if (isset($_GET['id'])) {
                                $id = $_GET['id'];
                                if ($id == 'all') {
                                    $stmt = $admin->ret("select * from `stock` inner join `category` on stock.c_id=category.c_id inner join `sub_category` on stock.sc_id=sub_category.sc_id");
                                } else {
                                    $stmt = $admin->ret("select * from `stock` inner join `category` on stock.c_id=category.c_id inner join `sub_category` on stock.sc_id=sub_category.sc_id where  stock.c_id='$id'");
                                }
                            } else {
                                $stmt = $admin->ret("select * from `stock` inner join `category` on stock.c_id=category.c_id inner join `sub_category` on stock.sc_id=sub_category.sc_id");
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

                           
                                        <div class="col-lg-4 col-md-12 mb-4">
                                            <div class="card">
                                                <div class="bg-image hover-zoom ripple ripple-surface ripple-surface-light" data-mdb-ripple-color="light">
                                                    <img src="../controller/<?php echo $row['sc_image']; ?>" class="w-100" style="width:300px;height:300px;"/>
                                                    <a href="#!">
                                                        <div class="mask">
                                                            <div class="d-flex justify-content-start align-items-end h-100">
                                                                <h5><span class="badge bg-primary ms-2">New</span></h5>
                                                            </div>
                                                        </div>
                                                        <div class="hover-overlay">
                                                            <div class="mask" style="background-color: rgba(251, 251, 251, 0.15);"></div>
                                                        </div>
                                                    </a>
                                                </div>
                                                <div class="card-body">
                                                    <a href="" class="text-reset">
                                                        <h5 class="card-title mb-3"><?php echo $row['sc_name']; ?></h5>
                                                    </a><br>
                                                    <a href="#" class="text-reset">
                                                        <p><?php echo $row['cname']; ?></p>
                                                    </a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                    <h6 class="mb-3 btn btn-danger"><?php echo $row['total_qty']; ?>Kg</h6>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- <div class="col-lg-4 col-md-6 mb-4">
                                            <div class="card">
                                                <div class="bg-image hover-zoom ripple ripple-surface ripple-surface-light" data-mdb-ripple-color="light">
                                                    <img src="https://mdbcdn.b-cdn.net/img/Photos/Horizontal/E-commerce/Products/img%20(4).webp" class="w-100" />
                                                    <a href="#!">
                                                        <div class="mask">
                                                            <div class="d-flex justify-content-start align-items-end h-100">
                                                                <h5><span class="badge bg-success ms-2">Eco</span></h5>
                                                            </div>
                                                        </div>
                                                        <div class="hover-overlay">
                                                            <div class="mask" style="background-color: rgba(251, 251, 251, 0.15);"></div>
                                                        </div>
                                                    </a>
                                                </div>
                                                <div class="card-body">
                                                    <a href="" class="text-reset">
                                                        <h5 class="card-title mb-3">Product name</h5>
                                                    </a>
                                                    <a href="" class="text-reset">
                                                        <p>Category</p>
                                                    </a>
                                                    <h6 class="mb-3">$61.99</h6>
                                                </div>
                                            </div>
                                        </div> -->

                                        <!-- <div class="col-lg-4 col-md-6 mb-4">
                                            <div class="card">
                                                <div class="bg-image hover-zoom ripple" data-mdb-ripple-color="light">
                                                    <img src="https://mdbcdn.b-cdn.net/img/Photos/Horizontal/E-commerce/Products/shoes%20(3).webp" class="w-100" />
                                                    <a href="#!">
                                                        <div class="mask">
                                                            <div class="d-flex justify-content-start align-items-end h-100">
                                                                <h5><span class="badge bg-danger ms-2">-10%</span></h5>
                                                            </div>
                                                        </div>
                                                        <div class="hover-overlay">
                                                            <div class="mask" style="background-color: rgba(251, 251, 251, 0.15);"></div>
                                                        </div>
                                                    </a>
                                                </div>
                                                <div class="card-body">
                                                    <a href="" class="text-reset">
                                                        <h5 class="card-title mb-3">Product name</h5>
                                                    </a>
                                                    <a href="" class="text-reset">
                                                        <p>Category</p>
                                                    </a>
                                                    <h6 class="mb-3">
                                                        <s>$61.99</s><strong class="ms-2 text-danger">$50.99</strong>
                                                    </h6>
                                                </div>
                                            </div>
                                        </div> -->
                               

                            <?php } ?>

                            </div>




</section>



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