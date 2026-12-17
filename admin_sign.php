<!doctype html>
<html>

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">

    <link rel="icon" href="resources\icons\newtech.png" />
    <title>| Admin Sign</title>

    <link rel="stylesheet" href="bootstrap.min.css">
    <link rel="stylesheet" href="bootstrap.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

</head>


<body>
    <!--sign in-->
    <div class="container-fluid vh-100 d-flex justify-content-center bg-light" id="fullviwe">
        <div class="row align-content-center">

            <div>
                <div class="row">

                    <div class="col-lg-5 offset-lg-4 bg-black p-5 rounded">
                        <div class="row g-2 ">
                            <div class="col-12">
                                <p class="text-light text2 fs-3">Sign In</p>
                                <span class="text-danger"></span>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold text-light">Email</label>
                                <input type="email" class="form-control" />
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold text-light">Password</label>
                                <input type="password" class="form-control" />
                            </div>
                            <div class="col-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox">
                                    <label class="form-check-label fw-bold text-light">Remember Me</label>
                                </div>
                            </div>
                            <div class="col-6 text-end">
                                <a href="#" class="link-primary text2">Forgot Password?</a>
                            </div>
                            <div class="col-12  d-grid">
                                <button type="button" class="btn btn-success"
                                    onclick="window.location='admin_panel.php'">Sign In</button></br>
                                <button class="btn btn-danger text-dark fw-bold"
                                    onclick="window.location='home.php'">Back</button>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--/sign in-->

    <script src="bootstrap.min.js"></script>
    <script src="bootstrap.js"></script>
    
</body>

</html>
