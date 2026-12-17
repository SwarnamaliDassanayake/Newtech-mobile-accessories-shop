<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" href="resources\icons\newtech.png" class="icon" />
    <title>| Register</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link href="style.css" rel="stylesheet">
   
</head>

<body class="background">

    <div class="container-fluid d-flex justify-content-center">
        <div class="row">

            <!-- Welcome -->
            <section class="welcome">
                <div class="text-center container-lg">
                    <img src="resources\newtechlogo.png" class="mx-auto d-grid img-fluid p-4">
                    <h1 class="text1">Welcome to New Tech</h1>
                </div>
            </section>
            <!-- /Welcome -->


            <!-- registration -->
            <div class="p-2">
                <div class="row">
                    <div class="offset-1 offset-lg-1 justify-content-lg-center p-2">
                        <div class="row ">
                            <div class="col-10">
                                <div class="row">
                                    <span class="col-12 p-1 fs-3 text2">Create New Account</span>

                                    <!--name & mail-->
                                    <div class="p-1 col-6">
                                        <span class="form-label text-start p-1">Frist Name</span>
                                        <input type="text" class="form-control text-start" placeholder="Frist Name" aria-label="First name">
                                    </div>
                                    <div class="p-1 col-6">
                                        <span for="exampleFormControlInput1" class="form-label text-start p-1">Last Name</span>
                                        <input type="text" class="form-control text-start" placeholder="Last Name" aria-label="Last name">
                                    </div>
                                    <div class="p-1">
                                        <span class="form-label text-start p-1">Email</span>
                                        <input type="text" class="form-control text-start" id="exampleFormControlInput1" placeholder="example@gmail.com">
                                    </div>
                                    <!--/name & mail-->

                                    <!--country & mobile-->
                                    <div class="col-12">
                                        <div class="row">
                                            <div class="p-1 col-6 col-lg-2">
                                                <span class="form-label text-start p-1">Country</span>
                                                <select class="form-select" aria-label="Default select example">
                                                    <option selected>-select-</option>
                                                    <option value="1">China</option>
                                                    <option value="2">Japan</option>
                                                    <option value="3">United Kingdom</option>
                                                    <option value="4">India</option>
                                                    <option value="5">Australia</option>
                                                </select>
                                            </div>
                                            <div class="p-1 col-6 col-lg-3">
                                                <span class="form-label text-start p-1">Mobile</span>
                                                <input type="text" class="form-control text-start"
                                                    placeholder="Mobile Number">
                                            </div>
                                        </div>
                                    </div>
                                    <!--/country & mobile-->

                                    <!--address-->
                                    <div class="p-1 col-6">
                                        <span for="inputAddress" class="form-label text-start p-1">Address</span>
                                        <input type="text" class="form-control text-start" id="inputAddress"
                                            placeholder="Apartment / floor">
                                    </div>
                                    <div class="p-1 col-6">
                                        <span for="inputAddress" class="form-label text-start p-1">Street</span>
                                        <input type="text" class="form-control text-start" id="inputAddress2"
                                            placeholder="Input Street">
                                    </div>
                                    <div class="col-12">
                                        <div class="row">
                                            <div class="p-1 col-4">
                                                <span for="inputcity" class="form-label text-start p-1">City
                                                </span>
                                                <select type="text" class="form-select text-start" id="inputcity">
                                                    <option selected>-select-</option>
                                                    <option value="1">Gall</option>
                                                    <option value="2">Colombo</option>
                                                    <option value="3">Matale</option>
                                                    <option value="4">Jaffna</option>
                                                    <option value="4">Kandy</option>
                                                </select>
                                            </div>
                                            <div class="p-1 col-4">
                                                <span for="inputstate" class="form-label text-start p-1">State
                                                </span>
                                                <input type="text" class="form-control" placeholder="State"
                                                    aria-label="State">
                                            </div>
                                            <div class="p-1 col-4">
                                                <span for="inputstate" class="form-label text-start p-1">Zipcode
                                                </span>
                                                <input type="text" class="form-control" placeholder="Zip"
                                                    aria-label="Zip">
                                            </div>
                                        </div>

                                    </div>
                                    <!--/address-->

                                    <!--Confirm password-->
                                    <div class="p-1 col-6 col-lg-3">
                                        <span for="inputpassword2" class="form-label text-start p-1">Password
                                        </span>
                                        <input type="password" class="form-control" id="inputPassword2"
                                            placeholder="Password">
                                    </div>
                                    <div class="col-3 p-3">
                                        <button type="submit" class="btn btn-warning mb-3 mt-3 p-1">Confirm</button>
                                    </div>
                                </div>
                                <!--/Confirm password-->

                                <!-- log in & sign in buttons -->
                                <div class="p-2 offset-lg-0 col-12 d-grid ">
                                    <div class="row gap-1 gap-md-4 justify-content-center btn-group-sm">
                                        <button type="submit" class="btn btn-primary col-md-5" data-bs-toggle="modal"
                                            data-bs-target="#exampleModal">Register</button>

                                        <!-- Modal -->
                                        <div class="modal fade" id="exampleModal" tabindex="-1"
                                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content bg-dark">
                                                    <div class="text-start p-2">
                                                        <h1 class="modal-title fs-3 text-warning text2" id="exampleModalLabel">Hello!</h1>
                                                    </div>
                                                    <div class="modal-body fs-4 text-light text2">
                                                        You are now New Tech user. Click "Log In" button.
                                                    </div>
                                                    <div class="offset-8 ">
                                                        <button type="button" class="btn btn-outline-success p-1 mb-3 btn-sm"
                                                            data-bs-dismiss="modal">Understood</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!--/modal--> 
                                        
                                        <button type="button" class="btn btn-success col-md-5 offset-lg-0"
                                            onclick="window.location='login.php'">Log In</button>
                                    </div>
                                </div>
                                <!-- /log in & sign in buttons -->

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--/registration-->

            <!-- footer -->
            <div class="col-12 bg-dark text-center object-fit-sm-contain">
                <p class="text-warning mt-2 mb-2 d-grid">&copy; Newtech.com | Developed By &copy; eaglefrist developers
                </p>
            </div>
            <!-- /footer -->

        </div>
    </div>

    <script src="bootstrap.js"></script>
</body>

</html>
