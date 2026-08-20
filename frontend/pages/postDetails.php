<?php
require_once 'config/db.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
  header('Location: ../index.php');
  exit;
}



?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Post Details</title>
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
  include '../components/commentsContainer.php';
  RenderModal();
  ?>

  <div class="container-fluid">
    <div class="row ms-3 me-3 mt-5">
      <div class=" col-12 d-flex flex-column postDetails">
        <h1 class="postDetailsTitle mb-3">Post Title</h1>
        <h2 class="postDetailsPoster mb-5">Poster Name</h2>
        <div class="imageContainer mb-5">
          <div id="postDetailsCarousel" class="carousel slide">
            <div class="carousel-indicators">
              <button type="button" data-bs-target="#postDetailsCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
              <button type="button" data-bs-target="#postDetailsCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
              <button type="button" data-bs-target="#postDetailsCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner">
              <div class="carousel-item active">
                <img src="../assets/placeholder images/1345122.jpeg" class="d-block w-100" alt="...">
              </div>
              <div class="carousel-item">
                <img src="../assets/placeholder images/1347582.jpeg" class="d-block w-100" alt="...">
              </div>
              <div class="carousel-item">
                <img src="../assets/placeholder images/image.png" class="d-block w-100" alt="...">
              </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#postDetailsCarousel" data-bs-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#postDetailsCarousel" data-bs-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
            </button>
          </div>
        </div>
        <p class="postBody ">Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text v Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text Post body text</p>
      </div>
    </div>
    <div class="row ms-3">
      <div class="col d-flex">
        <div class="d-flex flex-row align-items-center detailsLike">
          <input type="checkbox" class="IconButtons IconButtonsLike">
          <p id="likeTotal">21</p>
        </div>
        <div class="d-flex flex-row mx-1 align-items-center">
          <input type="checkbox" class="IconButtons IconButtonsSave">
        </div>
        <div class="d-flex flex-row mx-1 align-items-center">
          <input type="checkbox" class="IconButtons IconButtonsFlag">
        </div>
      </div>
    </div>

    <div class="row ms-lg-3 my-4">
      <div class="col-lg-11">
        <h3 class="mb-4">Comments</h3>

        <div class="commentBox mb-4">
          <p>Write a comment</p>
          <form action="">
            <div class=" my-3 mt-4 createInputsComment">
              <textarea required class="form-control createComment" id="" rows="3" placeholder="What's on your mind..."></textarea>
              <div class="commentReplyButton mt-3 d-flex flex-row justify-content-end gap-4">
                <button class="createCommentCancel" type="reset">Cancel</button>
                <button class="createCommentPost" type="submit">Post</button>
              </div>
            </div>
          </form>
        </div>

        <?php
        renderCommentCards("");
        renderCommentCards("subComment");
        renderCommentCards("");
        renderCommentCards("");
        ?>
      </div>
    </div>
  </div>

  <script src="../js/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  <script src="../script.js"></script>
</body>

</html>