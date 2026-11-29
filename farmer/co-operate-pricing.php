<?php
include '../config.php';
$admin = new Admin();
if (!isset($_SESSION['f_id'])) {

    echo "<script>alert('You have not logged in.');
  window.location.href='../register/login.php';</script>";
}

$f_id = $_SESSION['f_id'];


$stmt = $admin->ret("select * from `farmer` where `f_id`='$f_id'");
$row = $stmt->fetch(PDO::FETCH_ASSOC);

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
                        <h2 class="mb-0 p-1">Co-Operate Pricing</h2>
                    </div>
                </header>
                <!-- Breadcrumb-->
                <div class="bg-white">
                    <div class="container-fluid">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0 py-3">
                                <li class="breadcrumb-item"><a class="fw-light" href="index.php">Home</a></li>
                                <li class="breadcrumb-item active fw-light" aria-current="page">Co-Operate Pricing</li>
                            </ol>
                        </nav>
                    </div>
                </div>
                <section class="tables">
                    <div class="container-fluid">
                        <div class="row gy-4" style="margin-top: -80px;">
                            <section>
                                <div class="container-fluid">
                                    <div class="row gy-4">
                                        <!-- Recent Updates-->
                                        <div class="col-lg-4">
                                            <div class="card mb-0">
                                                <div class="card-header position-relative px-4">

                                                    <h3 class="h4 mb-0">Arecanut Pricing </h3>
                                                </div>
                                                <div class="card-body p-0">
                                                    <!-- Item-->
                                                    <?php
                                                    $st = $admin->ret("select * from `sub_category` inner join `category` on sub_category.c_id=category.c_id where category.cname='Arecanut'");
                                                    while ($row = $st->fetch(PDO::FETCH_ASSOC)) {
                                                    ?>
                                                        <div class="p-3 border-bottom border-gray-200">
                                                            <div class="d-flex justify-content-between">
                                                                <div class="d-flex"><a class="flex-shrink-0" href="#"><img class="" src="../controller/<?php echo $row['sc_image']; ?>" alt="person" width="100"></a>
                                                                    <div class="ms-3">
                                                                        <h5>Rs.<?php echo $row['price_kg']; ?> per Kg</h5>
                                                                        <p class="mb-0 text-xs text-gray-600 lh-1"><?php echo $row['sc_name']; ?></p><small class="text-gray-600 fw-light"><?php echo $row['cname']; ?></small>
                                                                    </div>
                                                                </div>
                                                                <div class="text-right"><small class="text-gray-500"><?php echo $row['sc_date']; ?></small></div>
                                                            </div>
                                                        </div>

                                                    <?php
                                                    } ?>

                                                    <!-- Item-->


                                                </div>
                                            </div>
                                        </div>
                                        <!-- Daily Feeds -->
                                        <div class="col-lg-4">
                                            <div class="card mb-0">
                                                <div class="card-header position-relative">

                                                    <h3 class="h4 mb-0">Pepper Pricing</h3>
                                                </div>
                                                <div class="card-body p-0">
                                                    <!-- Item-->
                                                    <?php
                                                    $st = $admin->ret("select * from `sub_category` inner join `category` on sub_category.c_id=category.c_id where category.cname='Pepper'");
                                                    while ($row = $st->fetch(PDO::FETCH_ASSOC)) {
                                                    ?>
                                                        <div class="p-3 border-bottom border-gray-200">
                                                            <div class="d-flex justify-content-between">
                                                                <div class="d-flex"><a class="flex-shrink-0" href="#"><img class="" src="../controller/<?php echo $row['sc_image']; ?>" alt="person" width="100"></a>
                                                                    <div class="ms-3">
                                                                        <h5>Rs.<?php echo $row['price_kg']; ?> per Kg</h5>
                                                                        <p class="mb-0 text-xs text-gray-600 lh-1"><?php echo $row['sc_name']; ?></p><small class="text-gray-600 fw-light"><?php echo $row['cname']; ?></small>
                                                                    </div>
                                                                </div>
                                                                <div class="text-right"><small class="text-gray-500"><?php echo $row['sc_date']; ?></small></div>
                                                            </div>
                                                        </div>

                                                    <?php
                                                    } ?>

                                                    <!-- Item-->


                                                </div>
                                            </div>
                                        </div>
                                        <!-- Recent Activities -->
                                        <div class="col-lg-4">
                                            <div class="card mb-0">
                                                <div class="card-header position-relative">

                                                    <h3 class="h4 mb-0">Coffee Pricing</h3>
                                                </div>
                                                <div class="card-body p-0">


                                                    <?php
                                                    $st = $admin->ret("select * from `sub_category` inner join `category` on sub_category.c_id=category.c_id where category.cname='Coffee'");
                                                    while ($row = $st->fetch(PDO::FETCH_ASSOC)) {
                                                    ?>
                                                        <div class="p-3 border-bottom border-gray-200">
                                                            <div class="d-flex justify-content-between">
                                                                <div class="d-flex"><a class="flex-shrink-0" href="#"><img class="" src="../controller/<?php echo $row['sc_image']; ?>" alt="person" width="100"></a>
                                                                    <div class="ms-3">
                                                                        <h5>Rs.<?php echo $row['price_kg']; ?> per Kg</h5>
                                                                        <p class="mb-0 text-xs text-gray-600 lh-1"><?php echo $row['sc_name']; ?></p><small class="text-gray-600 fw-light"><?php echo $row['cname']; ?></small>
                                                                    </div>
                                                                </div>
                                                                <div class="text-right"><small class="text-gray-500"><?php echo $row['sc_date']; ?></small></div>
                                                            </div>
                                                        </div>

                                                    <?php
                                                    } ?>




                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>


















                            <script>
                                function filter_cat(id) {
                                    window.location.href = "profile.php?id=" + id;

                                }
                            </script>





                        </div>
                    </div>
                </section>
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