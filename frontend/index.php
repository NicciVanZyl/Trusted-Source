<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trusted Source</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geom:ital,wght@0,300..900;1,300..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="main.css">
</head>

<body class="loginPage">
    <div class='box'>
        <div class="container-fluid loginBackground">
            <div class="row loginBackground p-2 d-flex justify-content-center align-items-center ">
                <div class="loginContainer col-lg-5 d-flex justify-content-center align-items-center flex-column loginShow">
                    <h1>Login</h1>
                    <form class="loginForm d-flex flex-column">
                        <div class="form-floating loginInputs mb-3">
                            <input type="email" class="form-control " id="LoginEmail" placeholder="name@example.com">
                            <label for="LoginEmail" class="floatingLabel">Email address</label>
                        </div>
                        <div class="form-floating loginInputs mb-3">
                            <input type="password" class="form-control " id="LoginPassword" placeholder="password">
                            <label for="LoginPassword" class="floatingLabel">Password</label>
                            <div id="passwordHelpBlock" class="form-text loginText">
                                Your password must be 8-20 characters long, contain letters and numbers, and must not contain spaces, special characters, or emoji.
                            </div>
                        </div>
                        <button type="submit" class="loginButton mx-auto">Login</button>
                        <div class="d-flex flex-row justify-content-center">
                            <p class="me-2">Don't have an account?</p>
                            <button id="swapToSignup" class="swapPage ms-2">Sign up</button>
                        </div>
                    </form>
                </div>
                <div class="loginContainer col-lg-5 d-flex justify-content-center align-items-center flex-column ">
                    <h1>Sign up</h1>
                    <form class="loginForm d-flex flex-column">
                        <div class="form-floating loginInputs mb-3">
                            <input type="email" class="form-control " id="LoginEmail" placeholder="name@example.com"
                                required>
                            <label for="LoginEmail" class="floatingLabel">Email address</label>
                        </div>
                        <div class="form-floating loginInputs mb-3">
                            <input type="text" class="form-control " id="signupUsername" placeholder="Jane Doe"
                                required>
                            <label for="signupUsername" class="floatingLabel">Username</label>
                        </div>
                        <div class="form-floating loginInputs mb-3">
                            <input type="password" class="form-control " id="LoginPassword" placeholder="password"
                                required>
                            <label for="LoginPassword" class="floatingLabel">Password</label>
                            <div id="passwordHelpBlock" class="form-text loginText">
                                Your password must be 8-20 characters long, contain letters and numbers, and must not contain spaces, special characters, or emoji.
                            </div>
                        </div>
                        <button type="submit" class="loginButton mx-auto">Sign Up</button>
                        <div class="d-flex flex-row justify-content-center">
                            <p class="me-2">Already have an account?</p>
                            <button id="swapToLogin" class="swapPage ms-2">Log in</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="wave"></div>
        <div class="wave -two"></div>
        <div class="wave -three"></div>
        <div class="wave -four"></div>
        <div class="wave -five"></div>
        <div class="wave -six"></div>
        <div class="wave -seven"></div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="script.js"></script>
</body>

</html>