<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" href="resources\icons\purchase_history.png" />
    <title>| New Tech</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rl="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="style.css" />

</head>

<body class="background2">
    <?php include "header.php"; ?>

    <div class="container-fluid">
        <div class="row">
            <div class="container-fluid">
                <div class="row">

                <!--topic-->
                    <div class="col-12 text-md-center text-start mx-md-1 mb-1">
                        <span class="fs-1 text-success text3">Purchased History</span>
                    </div>

                    <div class="d-grid mx-auto justify-content-end mt-1 mb-3">
                        <button class="btn btn-danger text-center" type="button">
                            <i class="bi bi-trash3"></i>&nbsp;Delete All</button>
                    </div>
                    <br />
                <!--/topic-->

                    <hr />

                    <!--products -->
                    <div class="col-12">
                        <div class="row">

                            <div class="col-12 d-none d-md-block">
                                <div class="row ">
                                    <div class="col-1 bg-black text-light text-center">
                                        <label class="form-label fw-bold">#</label>
                                    </div>
                                    <div class="col-3 bg-black text-light text-center">
                                        <label class="form-label fw-bold ">Order Details</label>
                                    </div>
                                    <div class="col-1 bg-black text-light text-end">
                                        <label class="form-label fw-bold">Quantity</label>
                                    </div>
                                    <div class="col-2 bg-black text-light text-center">
                                        <label class="form-label fw-bold">Amount</label>
                                    </div>
                                    <div class="col-2 bg-black text-light text-end">
                                        <label class="form-label fw-bold">Purchased Date</label>
                                    </div>
                                    <div class="col-3 bg-black"></div>
                                    <div class="col-12">
                                        <hr />
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="row">
                                    <div class="col-12 col-md-1 bg-info text-center text-md-start">
                                        <label class="form-label text-black fs-6 py-1 py-md-5">0001</label>
                                    </div>
                                    <div class="col-12 col-md-3 bg-light">
                                        <div class="card mx-0 mx-md-3 my-3" style="max-width: 500px;">
                                            <div class="row g-0">
                                                <div class="col-md-4">
                                                    <img src="resources\products\Lenovo QE03 Neckband Bluetooth Earphone.jpg"
                                                        class="img-fluid rounded-start" />
                                                </div>
                                                <div class="col-md-8">
                                                    <div class="card-body">
                                                        <h5 class="card-title">Lenovo QE03 Neckband
                                                            Bluetooth
                                                            Earphone</h5>
                                                        <p class="card-text"><b>Price : </b>Rs. 5,326.50</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-1 text-center text-md-end bg-info">
                                        <label class="form-label text-black fs-4 py-1 py-md-5">4</label>
                                    </div>
                                    <div class="col-12 col-md-2 bg-light text-center text-md-end">
                                        <label class="form-label text-black fs-5 py-1 py-md-5">Rs. 21,306.00</label>
                                    </div>
                                    <div class="col-12 col-md-2 text-center text-md-end bg-info">
                                        <label class="form-label text-black fs-5 py-1 py-md-5 px-3">16-12-2022</label>
                                    </div>
                                    <div class="col-12 col-md-3 bg-light">
                                        <div class="row">
                                            <div class="col-6 d-grid">
                                                <button
                                                    class="btn btn-dark border border-1 fs-5 rounded mt-5 border-warning">
                                                    <i class="bi bi-info-circle-fill"></i> Feedback
                                                </button>
                                            </div>
                                            <div class="col-6 d-grid">
                                                <button class="btn btn-danger fs-5 rounded mt-5">
                                                    <i class="bi bi-trash3-fill"></i> Delete
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-1 bg-info text-center text-md-start">
                                        <label class="form-label text-black fs-6 py-1 py-md-5">0002</label>
                                    </div>
                                    <div class="col-12 col-md-3 bg-light">
                                        <div class="card mx-0 mx-md-3 my-3" style="max-width: 500px;">
                                            <div class="row g-0">
                                                <div class="col-md-4">
                                                    <img src="resources\products\Dell XPS 13 Laptop.jpeg"
                                                        class="img-fluid rounded-start" />
                                                </div>
                                                <div class="col-md-8">
                                                    <div class="card-body">
                                                        <h5 class="card-title">Dell XPS 13 Laptop</h5>
                                                        <p class="card-text"><b>Price : </b>Rs. 8,10,450.00</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-1 text-center text-md-end bg-info">
                                        <label class="form-label text-black fs-4 py-1 py-md-5">1</label>
                                    </div>
                                    <div class="col-12 col-md-2 bg-light text-center text-md-end">
                                        <label class="form-label text-black fs-5 py-1 py-md-5">Rs. 8,10,450.00</label>
                                    </div>
                                    <div class="col-12 col-md-2 text-center text-md-end bg-info">
                                        <label class="form-label text-black fs-5 py-1 py-md-5 px-3">05-01-2023</label>
                                    </div>
                                    <div class="col-12 col-md-3 bg-light">
                                        <div class="row">
                                            <div class="col-6 d-grid">
                                                <button
                                                    class="btn btn-dark border border-1 fs-5 rounded mt-5 border-warning">
                                                    <i class="bi bi-info-circle-fill"></i> Feedback
                                                </button>
                                            </div>
                                            <div class="col-6 d-grid">
                                                <button class="btn btn-danger fs-5 rounded mt-5">
                                                    <i class="bi bi-trash3-fill"></i> Delete
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--/products-->

                            <hr class="mt-3" />

<!--link to pages-->
                            <div class="d-grid gap-2 col-6 mx-auto mt-3 mb-1 justify-content-center">
                                <nav aria-label="Page navigation example">
                                    <ul class="pagination pagination-lg ">
                                        <li class="page-item">
                                            <a class="page-link" href="#" aria-label="Previous">
                                                <span aria-hidden="true">&laquo;</span>
                                            </a>
                                        </li>
                                        <li class="page-item"><a class="page-link" href="#">1</a></li>
                                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                                        <li class="page-item">
                                            <a class="page-link" href="#" aria-label="Next">
                                                <span aria-hidden="true">&raquo;</span>
                                            </a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                            <!--/link to pages-->
                            <hr/>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include "footer.php"; ?>

    <script src="bootstrap.bundle.js"></script>
    
</body>

</html>
