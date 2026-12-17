<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="resources\icons\newtech.png" />
    <title>| Login</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link href="style.css" rel="stylesheet">
   
</head>

<body class="background">

    <div class="container-fluid d-flex justify-content-start">
        <div class="row">

    

            <!-- Welcome header -->
            <section class="welcome p-2">
                <div class="container-lg text-center">
                    <img src="resources\newtechlogo.png" class="mx-auto d-grid img-fluid p-4 rounded">
                    <h1 class="text1 fs-1">Welcome to New Tech</h1>
                </div>
            </section>
            <!-- /welcome header -->


            <!--login content-->
            <div class="col-8 col-lg-8 justify-content-center offset-2 p-1">
                <div class="row">
                    <span class="col-12 p-1 fs-3 text2">Sign In</span>
                    <div class="p-1">
                        <label class="form-label text-start">Email</label>
                        <input type="text" class="form-control text-start" id="emal" placeholder="example@gmail.com">
                    </div>
                    <div class="p-1">
                        <label class="form-label text-start">Password</label>
                        <input type="password" class="form-control text-start" id="password"
                            placeholder="Type your Password">
                    </div>
                </div>
                <!--/login-->

                <!--check box-->
                <div class="form-check p-2 p-lg-1 offset-1 col-12">

                    <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                    <label class="form-check-label" for="flexCheckDefault">
                        Remember Me
                    </label>
                </div>
                <div class="col-12 text-end text-lg-center">
                    <a href="#" class="link-primary fw-bolder text2">Forgot Password?</a>
                </div>
                <!--/check box-->

                <!-- log in & sign in buttons -->
                <div class="p-3 offset-lg-0 col-12 d-grid">
                    <div class="row gap-4 gap-md-3 gap-lg-1 justify-content-center btn-group-sm">
                        <button type="button" class="btn btn-success col-5 col-lg-12  offset-lg-0"
                            onclick="window.location='home.php'">Log In</button>
                        <button type="button" class="btn btn-primary col-5 col-lg-12"
                            onclick="window.location='register.php'">Join
                            Now</button>

                    </div>
                </div>
                <!-- /log in & sign in buttons -->
            </div>
            <!-- /login content-->

            <!-- footer -->
            <div class="col-12 bg-dark text-center object-fit-sm-contain p-3 p-md-0">
                <p class="text-warning mt-4 mb-4 mt-md-0 mb-md-0 d-grid">&copy; Newtech.com | Developed By &copy; eaglefrist developers
                </p>
            </div>
            <!-- /footer -->
        </div>
    </div>

    <script src="bootstrap.js"></script>
</body>

</html>
