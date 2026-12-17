<!doctype html>
<html>

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">

    <link rel="icon" href="resources\icons\newtech.png" />
    <title></title>

    <link rel="stylesheet" href="bootstrap.min.css">
    <link rel="stylesheet" href="bootstrap.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

</head>

<body>

    <nav class="navbar">
        <div class="container-fluid headerbackground2">

            <!--Dashboard Links-->
            <button class="btn btn-outline-success text-dark fs-6 text3" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#staticBackdrop" aria-controls="staticBackdrop"><i class="bi bi-bookmark-heart"></i>
                Admin
            </button>

            <div class="offcanvas offcanvas-start text-light bg-dark" data-bs-backdrop="static" tabindex="-1"
                id="staticBackdrop" aria-labelledby="staticBackdropLabel">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title" id="staticBackdropLabel">
                        <button type="button" class="btn btn-outline-danger text-white" data-bs-dismiss="offcanvas"
                            aria-label="Close">
                            <i class="bi bi-x-lg"></i>
                        </button>
                        <div class="row justify-content-center mt-md-3 mx-4">
                            <img src="resources\ntlogo.png" class="col-12 col-md-2 rounded float-start mx-1 mx-lg-4"
                                style="height:90px; width:160px;">
                            <h5 class="text4 fs-1 text-warning">
                                <img src="resources\icons\dashboard.png"
                                    class="col-12 col-md-2 rounded float-start mx-1 mx-lg-4"
                                    style="height:35px; width:35px;">
                                Dashboard
                            </h5>
                        </div>
                    </h5>
                </div>

                <div class="offcanvas-body fs-4 text2">

                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active text-light" href="manage_users.php">
                                <i class="bi bi-people"></i>&nbsp; Manage Users</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-light" href="manage_products.php">
                                <i class="bi bi-kanban"></i>&nbsp; Manage Products</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-light" href="add_or_update_products.php">
                                <i class="bi bi-bag-plus"></i>&nbsp; Update Products</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-light" href="#">
                                <i class="bi bi-clipboard-data"></i>&nbsp; My Ranking</a>
                        </li>
                    </ul>

                </div>
            </div>
            <!--/Dashboard Links-->

            <!--bottom content-->
            <div class="offset-md-1">
                <img src="resources\ntlogo.png" class="col-12 col-md-2 rounded d-block mx-1 mx-lg-4"
                    style="height:55px; width:100px;">
            </div>

            <ul class="nav justify-content-end">
                <li class="nav-item">
                    <button type="button" class="btn btn-sm position-relative text-light mt-1 mx-2">
                        <i class="bi bi-bell"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            6
                            <span class="visually-hidden">unread messages</span>
                        </span>
                    </button>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-light" href="#"><i class="bi bi-person"></i>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-light" href="home.php"><i class="bi bi-house-up"></i></i>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-light" href="#"><i class="bi bi-gear"></i>
                    </a>
                </li>
            </ul>
            <!--/bottom content-->

        </div>
    </nav>

    <script src="bootstrap.min.js"></script>

</body>

</html>
