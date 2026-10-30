<?php
require_once 'backend/config.php';

$error = '';
// If already logged in, go to homepage
if (isset($_SESSION['userID'])) {
    header("Location: pages/home.php");
    exit();
}

// Handle login form
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $username = trim($_POST['LoginEmail']);
    $password = $_POST['LoginPassword'];

    // Look up user by username
    $stmt = $conn->prepare("SELECT userID, username, password, role FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        // Verify password
        if (password_verify($password, $user['password'])) {
            // Password matches — log them in
            $_SESSION['userID'] = $user['userID'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header("Location: pages/home.php");
            exit();
        } else {
            $error = "Invalid email or password";
        }
    } else {
        $error = "Invalid email or password";
    }
}

$isErrors = false;

// Check if form was submitted and if it was signup
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['signup'])) {
    $username = trim($_POST['signupUsername']);
    $email    = trim($_POST['signupEmail']);
    $password = $_POST['signupPassword'];
    $confirm  = $_POST['signupConfirm'];
    $rank = 'untrusted';
    $role = 'user';

    // Validate inputs
    $confirmError = '';
    $passwordError = "";
    $usernameError = '';
    $emailError = '';
    $postError = '';

    if (empty($username)) {
        $usernameError = "Username is required";
        $isErrors = true;
    }
    if (empty($email)) {
        $emailError = "Email is required";
        $isErrors = true;
    }
    if (strlen($password) < 8) {
        $passwordError = "Password must be at least 8 characters";
        $isErrors = true;
    }
    if ($password !== $confirm) {
        $confirmError = "Passwords do not match";
        $isErrors = true;
    }

    // If no errors, save to database
    if (!($isErrors)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (username, email, password, trustRank, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $username, $email, $hashed, $rank, $role);

        try {
            $stmt->execute();
            $_SESSION['success'] = "Registration successful! Please log in.";
            header("Location: index.php");
            exit();
        } catch (mysqli_sql_exception $e) {
            if (strpos($e->getMessage(), 'Duplicate') !== false) {
                $postError = "Username or email already exists";
            } else {
                $postError = "Registration failed: " . $e->getMessage();
            }
            $isErrors = true;
        }
    }
}

?>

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
            <div class="row loginBackground d-flex justify-content-center align-items-center ">
                <div class="loginContainer col-lg-5 d-flex justify-content-center align-items-center flex-column <?= (!$isErrors) ? 'loginShow' : '' ?>">
                    <h1 class="logoText">Trusted Source</h1>
                    <h1>Login</h1>
                    <form method="POST" action="" class="loginForm d-flex flex-column">
                        <div id="errorHelpBlock" class="form-text loginText" style="text-align: center;">
                            <?php if ($error != '') {
                                echo $error;
                            } ?>
                        </div>
                        <div class="form-floating loginInputs mb-3">
                            <input type="email" class="form-control " id="LoginEmail" name="LoginEmail" placeholder="name@example.com">
                            <label for="LoginEmail" class="floatingLabel">Email address</label>
                        </div>
                        <div class="form-floating loginInputs mb-3">
                            <input type="password" class="form-control " id="LoginPassword" name="LoginPassword" placeholder="password">
                            <label for="LoginPassword" class="floatingLabel">Password</label>
                        </div>
                        <button type="submit" name="login" class="loginButton mt-5 mx-auto">Login</button>
                        <div class="d-flex flex-row justify-content-center">
                            <p class="me-2">Don't have an account?</p>
                            <button id="swapToSignup" class="swapPage ms-2">Sign up</button>
                        </div>
                    </form>
                </div>
                <div class="loginContainer col-lg-5 d-flex justify-content-center align-items-center flex-column <?= $isErrors ? 'loginShow' : '' ?>">
                    <h1 class="logoText">Trusted Source</h1>
                    <h1>Sign up</h1>
                    <form method="POST" action="" enctype="multipart/form-data" class="loginForm d-flex flex-column">
                        <div id="errorHelpBlock" class="form-text loginText" style="text-align: center;">
                            <?php if ($isErrors == true) {
                                if ($confirmError != '') {
                                    echo $confirmError;
                                } else if ($passwordError != '') {
                                    echo $passwordError;
                                } else if ($usernameError != '') {
                                    echo $usernameError;
                                } else if ($emailError != '') {
                                    echo $emailError;
                                } else if ($postError != '') {
                                    echo $postError;
                                }
                            } ?>
                        </div>
                        <div class="form-floating loginInputs mb-3">
                            <input type="email" class="form-control " id="signupEmail" name="signupEmail" placeholder="name@example.com"
                                required>
                            <label for="signupEmail" class="floatingLabel">Email address</label>
                        </div>
                        <div class="form-floating loginInputs mb-3">
                            <input type="text" class="form-control " id="signupUsername" name="signupUsername" placeholder="DoeTheDeer123"
                                required>
                            <label for="signupUsername" class="floatingLabel">Username</label>
                        </div>
                        <div class="form-floating loginInputs mb-3">
                            <input type="password" class="form-control " id="signupPassword" name="signupPassword" placeholder="password"
                                required>
                            <label for="signupPassword" class="floatingLabel">Password</label>
                        </div>
                        <div class="form-floating loginInputs mb-3">
                            <input type="password" class="form-control " id="signupConfirm" name="signupConfirm" placeholder="password"
                                required>
                            <label for="signupConfirm" class="floatingLabel">Confirm your Password</label>
                        </div>
                        <button type="submit" name="signup" class="loginButton mt-4 mx-auto">Sign Up</button>
                        <div class="d-flex flex-row justify-content-center">
                            <p class="me-2">Already have an account?</p>
                            <button id="swapToLogin" class="swapPage ms-2">Log in</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="bgWavesTop" aria-hidden="true">
            <svg class="bgWaveSvg" xmlns="http://www.w3.org/2000/svg" viewBox="0 24 150 28" preserveAspectRatio="none">
                <defs>
                    <path id="bgWavePathTop" d="M-352 44c30 0 58-18 88-18s58 18 88 18 58-18 88-18 58 18 88 18 58-18 88-18 58 18 88 18 58-18 88-18 58 18 88 18v44h-704z" />
                </defs>
                <g class="bgParallaxTop"> <!-- was "bgParallax" -->
                    <use href="#bgWavePathTop" x="0" y="0" fill="rgba(224, 48, 89, 0.86)" />
                    <use href="#bgWavePathTop" x="0" y="3" fill="rgba(59, 202, 188, 0.7)" />
                    <use href="#bgWavePathTop" x="0" y="5" fill="rgba(59, 202, 188, 0.3)" />
                    <use href="#bgWavePathTop" x="0" y="7" fill="rgba(209, 55, 91, 0.49)" />
                </g>
            </svg>
        </div>
        <div class="bgWaves" aria-hidden="true">
            <svg class="bgWaveSvg" xmlns="http://www.w3.org/2000/svg" viewBox="0 24 150 28" preserveAspectRatio="none">
                <defs>
                    <path id="bgWavePath" d="M-352 44c30 0 58-18 88-18s58 18 88 18 58-18 88-18 58 18 88 18 58-18 88-18 58 18 88 18 58-18 88-18 58 18 88 18v44h-704z" />
                </defs>
                <g class="bgParallax">
                    <use href="#bgWavePath" x="0" y="0" fill="rgba(224, 48, 89, 0.86)" />
                    <use href="#bgWavePath" x="0" y="3" fill="rgba(59, 202, 188, 0.7)" />
                    <use href="#bgWavePath" x="0" y="5" fill="rgba(59, 202, 188, 0.3)" />
                    <use href="#bgWavePath" x="0" y="7" fill="rgba(209, 55, 91, 0.49)" />
                </g>
            </svg>
        </div>
    </div>

    <script src="js/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="script.js"></script>
</body>

</html>