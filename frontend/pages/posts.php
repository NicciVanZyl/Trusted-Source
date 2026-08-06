<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Posts</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geom:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="../main.css">
</head>

<body class="pageBG">

    <?php
    include '../components/navbar.php';
    include '../components/createPostModal.php';
    RenderModal();
    ?>
    <div class="container-fluid profileContainer">
        <div class="row profileImagesContainer">
            <div class="col-sm-12 d-flex flex-column align-items-center p-0">
                <div class="imgContainer p-0">
                    <h1 class="centeredHeaderText">This Week's Posts</h1>
                </div>
            </div>
        </div>
        <div class="PostCardsContainer row d-flex flex-column align-items-center justify-content-center mb-4">
            <div class="col-md-8 d-flex flex-row align-items-center justify-content-start px-4 filterBody">

                <select class="form-select " id="filterSelect" aria-label="Search by...">
                    <option selected>Search by...</option>
                    <option value="1"><span>one</span></option>
                    <option value="2">Two</option>
                    <option value="3">Three</option>
                </select>
                <div class="createInputs">
                    <div class="row">
                        <div class="">
                            <div class="multiselect-container">
                                <div class="multiselect-input-wrapper">
                                    <div class="multiselect-badges"></div>
                                    <input type="text" class="multiselect-search" placeholder="Select some tags">
                                    <button type="button" class="multiselect-clear" title="Clear all">
                                        <i class="fa-solid fa-xmark fa-lg"></i>
                                    </button>
                                </div>
                                <div class="multiselect-dropdown">
                                    <div class="multiselect-option" data-value="option1">
                                        <input type="checkbox" class="form-check-input">
                                        <span>Technology</span>
                                    </div>
                                    <div class="multiselect-option" data-value="option2">
                                        <input type="checkbox" class="form-check-input">
                                        <span>Art</span>
                                    </div>
                                    <div class="multiselect-option" data-value="option3">
                                        <input type="checkbox" class="form-check-input">
                                        <span>Life Advice</span>
                                    </div>
                                    <div class="multiselect-option" data-value="option4">
                                        <input type="checkbox" class="form-check-input">
                                        <span>Nature</span>
                                    </div>
                                    <div class="multiselect-option" data-value="option5">
                                        <input type="checkbox" class="form-check-input">
                                        <span>Gaming</span>
                                    </div>
                                    <div class="multiselect-no-results" style="display: none;">
                                        <span class="text-muted">No results found</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-8 d-flex flex-column align-items-center justify-content-center">
                <hr>
            </div>
            <div class="col-md-8 d-flex flex-column align-items-center justify-content-center">
                <?php require_once '../components/postCardProfile.php';
                renderPostCard("activeCards");
                renderPostCard("activeCards");
                renderPostCard("activeCards");
                ?>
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