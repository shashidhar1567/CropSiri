<?php
include '../config.php';
$admin = new Admin();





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

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet" />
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
                        <h2 class="mb-0 p-1">Feedback</h2>
                    </div>
                </header>
                <!-- Breadcrumb-->
                <div class="bg-white">
                    <div class="container-fluid">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0 py-3">
                                <li class="breadcrumb-item"><a class="fw-light" href="index.php">Home</a></li>
                                <li class="breadcrumb-item active fw-light" aria-current="page">Feedback</li>
                            </ol>
                        </nav>
                    </div>
                </div>
                <section class="tables">
                    <div class="container-fluid">
                        <div class="row gy-4">








                            <div>
                                <div class="card mb-0">
                                    <div class="card-header">
                                        <div class="card-close">


                                        </div>
                                        <h3 class="h4 mb-0">Feedback Table</h3>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table mb-0 table-striped table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                  
                                                        <th>User</th>
                                                        <th>Feedback</th>
                                                        <th>Ratings</th>
                                                        <th>Date</th>
                                           
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $stmt = $admin->ret("select * from `feedback` inner join `farmer_product` on feedback.fp_id=farmer_product.fp_id inner join `farmer` on feedback.f_id=farmer.f_id");
                                                    $i = 0;
                                                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                                    ?>

                                                        <tr>
                                                            <th><?php echo $i = $i + 1; ?></th>
                                                            <!-- <td><?php echo $row['order_no']; ?><br> <?php echo $row['odate']; ?></td> -->
                                                            <td>
                                                                <div style="display: flex;flex-direction:column;align-items:flex-start;">

                                                                    <img src="img/user.png" width="50" height="50" style="border-size:2px;border-radius:20px;border-color:beige">

                                                                    <h6 class="mb-0 text-sm "><?php echo $row['fname']; ?></h6>
                                                                </div>
                                                            </td>
                                                            <td>

                                                                <?php echo $row['feed']; ?>

                                                            </td>

                                                                 <td>

                                                                <?php if($row['rating']==1){
                                                                    echo "⭐️";

                                                                }else if($row['rating']==2){
                                                                    echo "⭐️⭐️";

                                                                }else if($row['rating']==3){
                                                                    echo "⭐️⭐️⭐️";
                                                                    
                                                                }else if($row['rating']==4){
                                                                    echo "⭐️⭐️⭐️⭐️";
                                                                    
                                                                }else if($row['rating']==5){
                                                                    echo "⭐️⭐️⭐️⭐️⭐️";
                                                                    
                                                                } ?>

                                                            </td>
                                                            <td>

                                                                <h6 class="mb-0 text-sm "><?php echo $row['fdate']; ?></h6><br>



                                                            </td>

                                                           
                                                    </tr>
                                                    <?php } ?>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>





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