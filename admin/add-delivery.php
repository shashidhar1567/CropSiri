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
                        <h2 class="mb-0 p-1">Add Delivery Person</h2>
                    </div>
                </header>
                <!-- Breadcrumb-->
                <div class="bg-white">
                    <div class="container-fluid">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0 py-3">
                                <li class="breadcrumb-item"><a class="fw-light" href="index.html">Home</a></li>
                                <li class="breadcrumb-item active fw-light" aria-current="page">Add Delivery Person</li>
                            </ol>
                        </nav>
                    </div>
                </div>
                <!-- Forms Section-->
                <section class="forms">
                    <div class="container-fluid">
                        <div class="row">
                            <!-- Basic Form-->




                            <!-- Horizontal Form-->
                            <div>
                                <div class="card">
                                    <div class="card-header">
                                        <div class="card-close">

                                        </div>
                                        <h3 class="h4 mb-0">Delivery Person Details</h3>
                                    </div>
                                    <div class="card-body">

                                        <form class="form-horizontal" action="../controller/delivery.php" method="post" enctype="multipart/form-data">
                                            <div class="row gy-2 mb-4">
                                                <label class="col-sm-3 form-label" for="inputHorizontalElOne">Name</label>
                                                <div class="col-sm-9">
                                                    <input class="form-control" id="inputHorizontalElOne" type="text" placeholder="Name" name="dname" required>
                                                </div>
                                            </div>
                                            <div class="row gy-2 mb-4">
                                                <label class="col-sm-3 form-label" for="inputHorizontalElTwo">Email</label>
                                                <div class="col-sm-9">
                                                    <input class="form-control" id="inputHorizontalElTwo" type="email" placeholder="Email" name="demail" required>
                                                </div>
                                            </div>
                                            <div class="row gy-2 mb-4">
                                                <label class="col-sm-3 form-label" for="inputHorizontalElTwo">Password</label>
                                                <div class="col-sm-9">
                                                    <input class="form-control" id="inputHorizontalElTwo" type="password" placeholder="Password" name="dpassword" required>
                                                </div>
                                            </div>
                                            <div class="row gy-2 mb-4">
                                                <label class="col-sm-3 form-label" for="inputHorizontalElTwo">Address</label>
                                                <div class="col-sm-9">
                                                    <input class="form-control" id="inputHorizontalElTwo" type="text" placeholder="Address" name="daddress" required>
                                                </div>
                                            </div>
                                            <div class="row gy-2 mb-4">
                                                <label class="col-sm-3 form-label" for="inputHorizontalElTwo">Phone</label>
                                                <div class="col-sm-9">
                                                    <input class="form-control" id="inputHorizontalElTwo" type="tel" placeholder="Phone" name="dphone" pattern="[0-9]{10}" title="must include 10 digits" required>
                                                </div>
                                            </div>
                                            <div class="row gy-2 mb-4">
                                                <label class="col-sm-3 form-label" for="inputHorizontalElTwo">Profile</label>
                                                <div class="col-sm-9">
                                                    <input class="form-control" id="inputHorizontalElTwo" type="file" placeholder="Profile" name="dprofile" required>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-9 ms-auto">
                                                    <input class="btn btn-primary" type="submit" value="Submit" name="submit">
                                                </div>
                                            </div>
                                        </form>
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