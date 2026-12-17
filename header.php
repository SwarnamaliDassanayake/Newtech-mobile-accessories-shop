<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" href="resources\icons\newtech.png" />
    <title></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://getbootstrap.com/docs/5.3/assets/css/docs.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>

    <nav class="navbar navbar-expand-md text-md-center">
        <div class="container-fluid headerbackground">
            <!--profile-->
            <a class="navbar-brand mx-md-2 mx-lg-3" href="#">
                <img src="resources\icons\user-profile.svg" width="30px" height="30px" class="rounded-circle" />
                <span class="header col-3 gap-1 text-light p-1 fs-5 text3">Name</span>
            </a>
            <!--/profile-->

            <!--collapase-->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown"
                aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon header col-3 gap-1 text-light p-1 fs-6"></span>
            </button>
            <!--/collapase-->

            <!--link pages-->
            <div class="collapse navbar-collapse mt-1 mb-1 text2 text-md-center offset-md-3 text-6 col-12"
                id="navbarNavDropdown">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <button type="button" class="btn btn-sm" onclick="window.location='home.php'">
                            <i class="bi bi-house-heart"></i>
                            Home
                        </button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="btn btn-sm mx-md-4" onclick="window.location='Watchlist.php'">
                            <i class="bi bi-clipboard2-heart"></i>
                            Watching
                        </button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="btn btn-sm mx-md-2" onclick="window.location='cart.php'">
                            <i class="bi bi-cart4"></i>
                            Cart
                        </button>
                    </li>
                    <li class="nav-item dropdown offset-md-3 offset-lg-7 mt-2 text-end">
                        <a class="nav-link dropdown-toggle text-warning" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            My New Tech
                        </a>
                        <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">My Profile</a></li> 
                        <li><a class="dropdown-item" href="admin_sign.php">Admin</a></li>
                            <li><a class="dropdown-item" href="#">My Sellings</a></li>
                            <li><a class="dropdown-item" href="#">My Products</a></li> 
                            <li><a class="dropdown-item" href="purchase_history.php">Purchase History</a></li>
                            <li><a class="dropdown-item" href="#">Messages</a></li>
                            <li><a class="dropdown-item" href="#">Saved Orders</a></li>
                            <li><a class="dropdown-item" href="watchlist.php">Watchlist</a></li>
                        </ul>
                    </li>
                </ul>
                <!--/link pages-->

            </div>
        </div>
    </nav>

    <script src="bootstrap.bundle.min.js"></script>
</body>

</html>
