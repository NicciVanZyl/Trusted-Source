<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Geom:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://kit.fontawesome.com/ff10207f5c.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="../main.css">
</head>

<body class="pageBG">

    <?php
    include '../components/navbar.php';
    include '../components/createPostModal.php';
    RenderModal();
    ?>

    <div class='burgerMenu' id='burgerMenu'>
        <ul class='nav flex-column' id='profileTabs'>
            <li class='nav-item'>
                <a class='nav-link active' data-bs-toggle='tab' href='#profileTab'>Profile</a>
            </li>
            <li class='nav-item'>
                <a class='nav-link' data-bs-toggle='tab' href='#postsTab'>Posts</a>
            </li>
            <li class='nav-item'>
                <a class='nav-link' data-bs-toggle='tab' href='#savedTab'>Saved</a>
            </li>
            <li class='nav-item'>
                <a class='nav-link' data-bs-toggle='tab' href='#adminDash'>Admin Dashboard</a>
            </li>
        </ul>
    </div>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="profileTab">
            <div class="container-fluid profileContainer">
                <div class="row profileImagesContainer">
                    <div class="col-sm-12 d-flex flex-column align-items-center p-0">
                        <div class="imgContainer p-0">
                            <img class="headerImg" src="../assets/placeholder images/1347582.jpeg">
                        </div>
                        <div class="profileIconContainer">
                            <img class="profileIcon" src="../assets/placeholder images/1345122.jpeg">
                        </div>
                    </div>
                </div>
                <div class="row profileButtonsContainer">
                    <div class="d-flex flex-row justify-content-between px-5 mt-4 profileIcons">
                        <?php include '../components/burgerMenu.php' ?>
                        <button type="button" class="editProfileButton">
                            <i class="fa-solid fa-pen"></i>
                        </button>
                    </div>
                </div>
                <div class="row profileInfoContainer d-flex flex-column justify-content-center align-items-center mt-5">
                    <div class="col-md-7 mt-1  profileInfo">
                        <div class="mb-5 d-flex flex-column justify-content-center align-items-center">
                            <h2>Username</h2>
                            <h3>Trust Rank</h3>
                        </div>
                        <p>Bio: bio text bio text bio text bio text bio text bio textbio text bio text bio text bio text bio text bio text bio text bio text bio textbio textbio textbio text bio textbio text bio text bio text bio text bio textbio textbio textbio text bio text </p>
                    </div>
                </div>
                <div class="row achievementsContainer d-flex flex-column justify-content-center align-items-center mt-5">
                    <div class="col-md-10 mt-1  profileInfo">
                        <div class="mb-5 d-flex flex-column justify-content-center align-items-center">
                            <h2>Achievements</h2>
                            <div class="container position-relative mt-5">
                                <div class="slider d-flex align-items-center justify-content-start overflow-hidden position-relative">
                                    <div class="slider-wrap d-flex align-items-center position-absolute">
                                        <div class="slide-card position-relative overflow-hidden shadow-sm mx-2">
                                            <a class="text-decoration-none d-flex flex-column align-items-center">
                                                <div class="achievementImage ">
                                                    <img src="#" alt="slide" width="100%">
                                                </div>
                                                <div class="p-3 d-flex flex-column align-items-center">
                                                    <p class="achievementTitle my-2 fs-5 fw-semibold">Baby Steps</p>
                                                    <p class="achievementBody">Make your first post</p>
                                                    <p class="achievementDate mb-0 mt-3">Date acquired:17/10/2034</p>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <!-- Slider Arrows -->
                                <!-- Left Arrow -->
                                <a class="text-dark" id="previous-arrow">
                                    <div
                                        class="arrow d-flex align-items-center justify-content-center shadow-lg position-absolute bottom-50 start-0">
                                        <i class="fa fa-angle-left" aria-hidden="true"></i>
                                    </div>
                                </a>
                                <!-- Right Arrow -->
                                <a class="text-dark " id="next-arrow">
                                    <div
                                        class="arrow d-flex align-items-center justify-content-center shadow-lg position-absolute bottom-50 end-0">
                                        <i class="fa fa-angle-right" aria-hidden="true"></i>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="postsTab">
            <div class="container-fluid profileContainer">
                <button class="floatingButton " data-bs-toggle="modal" data-bs-target="#createModal"><i class="fa-solid fa-plus fa-lg"></i></button>
                <div class="row profileImagesContainer">
                    <div class="col-sm-12 d-flex flex-column align-items-center p-0">
                        <div class="imgContainer p-0">
                            <h1 class="centeredHeaderText">Your Posts</h1>
                        </div>
                    </div>
                </div>
                <div class="row profileButtonsContainer">
                    <div class="d-flex flex-row justify-content-between px-5 mt-4 profileIcons">
                        <?php include '../components/burgerMenu.php' ?>
                    </div>
                </div>
                <div class="PostCardsContainer row d-flex flex-column align-items-center justify-content-center mb-4">
                    <div class="col-md-8 d-flex flex-column align-items-center justify-content-center">
                        <?php require_once '../components/postCardProfile.php';
                        renderPostCard("profilePost");
                        renderPostCard("profilePost");
                        renderPostCard("profilePost");
                        ?>
                    </div>
                </div>
            </div>
            
        </div>

        <div class="tab-pane fade " id="savedTab">
            <div class="container-fluid profileContainer">
                <div class="row profileImagesContainer">
                    <div class="col-sm-12 d-flex flex-column align-items-center p-0">
                        <div class="imgContainer p-0">                            
                            <h1 class="centeredHeaderText">Your Saves</h1>
                        </div>
                    </div>
                </div>
                <div class="row profileButtonsContainer">
                    <div class="d-flex flex-row justify-content-between px-5 mt-4 profileIcons">
                        <?php include '../components/burgerMenu.php' ?>
                    </div>
                </div>
                <div class="PostCardsContainer row d-flex flex-column align-items-center justify-content-center mb-4">
                    <div class="col-md-8 d-flex flex-column align-items-center justify-content-center">
                        <?php require_once '../components/postCardProfile.php';
                        renderPostCard("profilePost");
                        renderPostCard("profilePost");
                        renderPostCard("profilePost");
                        ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade " id="adminDash">
            <div class="container-fluid profileContainer">
                <div class="row profileImagesContainer">
                    <div class="col-sm-12 d-flex flex-column align-items-center p-0">
                        <div class="imgContainer p-0">                            
                            <h1 class="centeredHeaderText">Admin Dashboard</h1>
                        </div>
                    </div>
                </div>
                <div class="row profileButtonsContainer">
                    <div class="d-flex flex-row justify-content-between px-5 mt-4 profileIcons">
                        <?php include '../components/burgerMenu.php' ?>
                    </div>
                </div>
                <div class="PostCardsContainer row d-flex flex-column align-items-center justify-content-center mb-4">
                    <div class="col-md-8 d-flex flex-column align-items-center justify-content-center">
                         <h2 class="homePageTitles mb-4">Reported Posts</h2>
                        <?php require_once '../components/postCardProfile.php';
                        renderPostCard("profilePost");
                        renderPostCard("profilePost");
                        renderPostCard("profilePost");
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
        <div class="box">
        <div class="wave"></div>
        <div class="wave -two"></div>
        <div class="wave -three"></div>
        <div class="wave -four"></div>
        <div class="wave -five"></div>
        <div class="wave -six"></div>
        <div class="wave -seven"></div>
    </div>

    <script src="../js/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="../script.js"></script>

</body>

</html>