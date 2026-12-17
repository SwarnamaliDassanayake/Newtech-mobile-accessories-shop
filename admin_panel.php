<!doctype html>
<html>

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">

    <link rel="icon" href="resources\icons\newtech.png" />
    <title>| Admin Panel</title>

    <link rel="stylesheet" href="bootstrap.min.css">
    <link rel="stylesheet" href="bootstrap.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

</head>

<body class="background3">

    <?php include "header2.php"; ?>


    <!--inner page-->

    <div class="col-10 offset-1 col-md-11 mx-md-5">

        <!--cards-->
        <div class="row">
            <div class="col-lg-3 col-md-6 col-sm-6 mb-1">
                <div class="card">
                    <div class="card-header">
                        <i class="bi bi-bar-chart-line text-warning"></i>
                    </div>
                    <div class="card-body">
                        <p class="text-5"><strong>Visits</strong></p>
                        <h3 class="card-title text-6">50,556</h3>
                    </div>
                    <div class="card-footer">
                        <i class="bi bi-info-circle text-primary"></i>&nbsp;
                        <a href="#">See All Report</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6 mb-1">
                <div class="card">
                    <div class="card-header">
                        <i class="bi bi-cart text-danger"></i>
                    </div>
                    <div class="card-body">
                        <p><strong>Orders</strong></p>
                        <h3 class="card-title">578</h3>
                    </div>
                    <div class="card-footer">
                        <i class="bi bi-tags text-black"></i>&nbsp;
                        <a>Product-wise Sales</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6 mb-1">
                <div class="card">
                    <div class="card-header">
                        <i class="bi bi-coin text-success"></i>
                    </div>
                    <div class="card-body">
                        <p><strong>Revenue</strong></p>
                        <h3 class="card-title">Rs 1,56,987.00</h3>
                    </div>
                    <div class="card-footer">
                        <i class="bi bi-calendar-event text-warning"></i>&nbsp;
                        <a>Weekly Salles</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="card">
                    <div class="card-body mb-3">
                        <i class="bi bi-person-heart text-primary"></i>&nbsp;
                        <p><strong>Followers</strong></p>
                        <h3 class="card-title">+483</h3>
                    </div>
                    <div class="card-footer">
                        <i class="bi bi-clock text-black"></i>&nbsp;
                        <a>Leatest Updated</a>
                    </div>
                </div>
            </div>
        </div>
        <!--/card-->

        <hr />

        <!--tabales-->


        <!--products-->
        <div class="row col-12 mx-1">
            <div class="card col-12 mx-1" style="min-height: 400px">
                <div class="card-header card-header-text">
                    <h4 class="card-title">Goods Sales Report</h4>
                    <p>New Goods Sales on 1st Junnuary,2023</p>
                </div>

                <div class="card-content table-responsive">
                    <table class="table table-hover">
                        <thead class="text-primary">
                            <tr>
                                <th>ID</th>
                                <th>Product</th>
                                <th>Volume</th>
                                <th>Total amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Huawei y7a Smart Phone</td>
                                <td>2 qty</td>
                                <td>Rs 99,120.00</td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Samsung Galaxy Z Flip4</td>
                                <td>5 qty</td>
                                <td>Rs 5,249,995</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>Huawei y7a Tempered Glass</td>
                                <td>20 qty</td>
                                <td>Rs 18,000</td>
                            </tr>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!--/products-->

        <hr />

        <!--recentlist-->
        <div class="card col-12 mx-2" style="min-height: 400px">
            <div class="card-header card-header-text">
                <h4 class="card-title">Activities</h4>
            </div>
            <div>
                <small class="text-muted">5 mins ago</small>
                <p>Added New Product</p>

                <small class="text-muted">25 mins ago</small>
                <p>selling 10 Items</p>

                <small class="text-muted">47 mins ago</small>
                <p>Added New Product</p>

                <small class="text-muted">1 day ago</small>
                <p>Changed Password</p>
            </div>
        </div>
    </div>
    <!--/recentlist-->


    <!--/tabales-->

    <hr class="col-12 text-secondary" />
    <!--/inner page-->

    <?php include "footer.php"; ?>


    <script src="bootstrap.min.js"></script>
    <script src="bootstrap.js"></script>


</body>

</html>
