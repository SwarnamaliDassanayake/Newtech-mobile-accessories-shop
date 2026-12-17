<!DOCTYPE html>
<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">

    <link rel="icon" href="resources\icons\newtech.png" />
    <title>| Manage Users</title>

    <link rel="stylesheet" href="bootstrap.min.css">
    <link rel="stylesheet" href="bootstrap.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">


</head>

<body class="background3">

    <?php include "header2.php"; ?>

    <div class="container-fluid">
        <div class="row">

            <div class="col-12 text-md-center text-start mx-md-1 mb-1">
                <span class="fs-1 text-success text3">Manage All Users</span>
            </div>

            <div class="d-grid mx-auto justify-content-end mt-1 mb-3">
                <button class="btn btn-warning text-center" type="button"
                    onclick="widow.location='add_or_update_products.php'">
                    <i class="bi bi-person-add"></i>&nbsp;Add User</button>
            </div>
            <br />
            <hr />

            <div class="col-12">
                <div class="row">
                    <div class="col-12 d-none d-md-block">
                        <div class="row mx-1">
                            <div class="col-1 bg-light text-black text-center">
                                <label class="form-label fw-bold">#</label>
                            </div>
                            <div class="col-2 bg-light text-black text-center">
                                <label class="form-label fw-bold ">Profile </label>
                            </div>
                            <div class="col-2 bg-light text-black  text-center">
                                <label class="form-label fw-bold ">Name</label>
                            </div>
                            <div class="col-2 bg-light text-blck text-end">
                                <label class="form-label fw-bold text-end">Email</label>
                            </div>
                            <div class="col-2 bg-light text-black text-end">
                                <label class="form-label fw-bold">Mobile</label>
                            </div>
                            <div class="col-3 bg-light text-black  text-center">
                                <label class="form-label fw-bold">Register Date</label>
                            </div>
                            <div class="col-12">
                                <hr />
                            </div>
                        </div>
                    </div>


                    <div class="col-12">
                        <div class="row mx-1">

                            <div class="col-12 col-md-1 bg-warning text-center">
                                <label class="form-label text-black fs-6 py-1 py-md-5">0001</label>
                            </div>
                            <div class="col-12 col-md-2 bg-light">
                                <div class="card my-3 rounded mx-auto d-block"
                                    style="max-width: 200px; max-height: 200px;">
                                    <div class="row g-0">
                                        <div class="col-md-4">
                                            <img src="resources\icons\user-profile.svg"
                                                class="img-fluid rounded-center" />
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-2 text-center bg-info">
                                <label class="form-label text-black fs-5 py-1 py-md-5">User 1</label>
                            </div>
                            <div class="col-12 col-md-3 bg-light text-center ">
                                <label class="form-label text-black fs-6 py-1 py-md-5">user1@gmail.com</label>
                            </div>
                            <div class="col-12 col-md-1 text-center bg-info ">
                                <label class="form-label fs-6 py-1 py-md-5">0765677683</label>
                            </div>
                            <div class="col-12 col-md-2 text-center  bg-light ">
                                <label class="form-label text-black fs-6 py-1 py-md-5">02-01-2023</label>
                            </div>
                            <div class="col-12 col-md-1 bg-info">
                                <div class="row justify-content-center">

                                    <div class="col-3 d-grid py-md-4">
                                        <button class="btn btn-danger fs-6 rounded mt-3">
                                            Block
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <br />

                        <div class="col-12">
                            <div class="row mx-1">

                                <div class="col-12 col-md-1 bg-warning text-center">
                                    <label class="form-label text-black fs-6 py-1 py-md-5">0002</label>
                                </div>
                                <div class="col-12 col-md-2 bg-light">
                                    <div class="card my-3 rounded mx-auto d-block"
                                        style="max-width: 200px; max-height: 200px;">
                                        <div class="row g-0">
                                            <div class="col-md-4">
                                                <img src="resources\icons\user-profile.svg"
                                                    class="img-fluid rounded-center" />
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-2 text-center bg-info">
                                    <label class="form-label text-black fs-5 py-1 py-md-5">User 2</label>
                                </div>
                                <div class="col-12 col-md-3 bg-light text-center ">
                                    <label class="form-label text-black fs-6 py-1 py-md-5">user2@gmail.com</label>
                                </div>
                                <div class="col-12 col-md-1 text-center bg-info ">
                                    <label class="form-label fs-6 py-1 py-md-5">0715679876</label>
                                </div>
                                <div class="col-12 col-md-2 text-center  bg-light ">
                                    <label class="form-label text-black fs-6 py-1 py-md-5">24-12-2022</label>
                                </div>
                                <div class="col-12 col-md-1 bg-info">
                                    <div class="row justify-content-center">

                                        <div class="col-3 d-grid py-md-4">
                                            <button class="btn btn-danger fs-6 rounded mt-3">
                                                Block
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <br />

                        <div class="col-12">
                            <div class="row mx-1">

                                <div class="col-12 col-md-1 bg-warning text-center">
                                    <label class="form-label text-black fs-6 py-1 py-md-5">0003</label>
                                </div>
                                <div class="col-12 col-md-2 bg-light">
                                    <div class="card my-3 rounded mx-auto d-block"
                                        style="max-width: 200px; max-height: 200px;">
                                        <div class="row g-0">
                                            <div class="col-md-4">
                                                <img src="resources\icons\user-profile.svg"
                                                    class="img-fluid rounded-center" />
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-2 text-center bg-info">
                                    <label class="form-label text-black fs-5 py-1 py-md-5">User 3</label>
                                </div>
                                <div class="col-12 col-md-3 bg-light text-center ">
                                    <label class="form-label text-black fs-6 py-1 py-md-5">user3@gmail.com</label>
                                </div>
                                <div class="col-12 col-md-1 text-center bg-info ">
                                    <label class="form-label fs-6 py-1 py-md-5">07689008754</label>
                                </div>
                                <div class="col-12 col-md-2 text-center  bg-light ">
                                    <label class="form-label text-black fs-6 py-1 py-md-5">20-12-2022</label>
                                </div>
                                <div class="col-12 col-md-1 bg-info">
                                    <div class="row justify-content-center">

                                        <div class="col-3 d-grid py-md-4">
                                            <button class="btn btn-danger fs-6 rounded mt-3">
                                                Block
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

            <br />

            <div class="d-grid gap-2 col-6 mx-auto mt-3 mb-2 justify-content-center">
                <nav aria-label="Page navigation example">
                    <ul class="pagination pagination-lg">
                        <li class="page-item">
                            <a class="page-link" href="#" aria-label="Previous">
                                <span aria-hidden="true">&laquo;</span>
                            </a>
                        </li>
                        <li class="page-item"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item"><a class="page-link" href="#">4</a></l>
                        <li class="page-item">
                            <a class="page-link" href="#" aria-label="Next">
                                <span aria-hidden="true">&raquo;</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>


            <hr class="col-12" />

        </div>


    </div>
    </div>

    <?php include "footer.php"; ?>
    <script src="bootstrap.bundle.js"></script>
    

    </body >

</html >
