<?php
ob_start();
require_once '../backend/config.php';
require_once '../backend/functions.php';
//get the id from the url
$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
  header('Location: ../index.php');
  exit;
}
$imgDisplayString = ''; //for image displays later
//get the post data
$stmt = $conn->prepare(
  "SELECT p.postID, p.title, p.body, u.username, p.archived,
     (SELECT COUNT(*) FROM votedfor    v WHERE v.postID = p.postID) AS voteCount
     FROM posts p 
     INNER JOIN users   u  ON  p.userID  = u.userID
     WHERE postID = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();
$stmt->close();
//get the images and comments for the post 
$stmt = $conn->prepare(
  "SELECT img.imageURL FROM postimages img WHERE postID = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$postImages = $stmt->get_result();
$stmt->close();


$stmt = $conn->prepare(
  "SELECT c.commentID, c.body, u.username, c.likes 
     FROM comments c 
     INNER JOIN users u ON c.userID = u.userID 
     WHERE postID = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$commentsResult = $stmt->get_result();
$stmt->close();

$comments = [];
while ($comment = $commentsResult->fetch_assoc()) {
  $comment['replies'] = []; //add a key value of replies to the comments array and make the value of that key an array 
  $comments[$comment['commentID']] = $comment; //set the key of the comments to the id of the comment
}


if (!empty($comments)) {
  $commentIDs = implode(',', array_keys($comments)); //make the ids a string 

  // Select replies based on the comment ids 
  $replyStmt = $conn->query(
    "SELECT r.replyID, r.commentID, r.body, u.username, r.likes 
         FROM replies r 
         INNER JOIN users u ON r.userID = u.userID 
         WHERE commentID IN ($commentIDs)"
  );

  // add the data to the arrays based on the comment id keys 
  while ($reply = $replyStmt->fetch_assoc()) {
    $comments[$reply['commentID']]['replies'][] = $reply;
  }
}

//if the user has voted for or saved the post make sure it gets displayed later 
$voted = false;
$saved = false;
if (is_logged_in()) {
  $lStmt = $conn->prepare("SELECT 1 FROM votedfor WHERE userID = ? AND postID = ?");
  $lStmt->bind_param("ii", $_SESSION['userID'], $id);
  $lStmt->execute();
  $lStmt->store_result();
  $voted = $lStmt->num_rows > 0;
  $lStmt->close();

  $sStmt = $conn->prepare("SELECT 1 FROM saves WHERE userID = ? AND postID = ?");
  $sStmt->bind_param("ii", $_SESSION['userID'], $id);
  $sStmt->execute();
  $sStmt->store_result();
  $saved = $sStmt->num_rows > 0;
  $sStmt->close();
}

$errors = [];
//when the user posts a comment valiudate the data and reload the page
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['postComment'])) {
  $commentBody = trim($_POST['commentBody'] ?? '');
  $likes = 0;

  if ($commentBody === '') {
    $errors[] = 'Please add content to your comment.';
  }

  if (empty($errors)) {
    $stmt = $conn->prepare(
      "INSERT INTO comments (userID, postID, body, likes)
             VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param(
      "iisi",
      $_SESSION['userID'],
      $id,
      $commentBody,
      $likes
    );
    $stmt->execute();
    $stmt->close();
    $redirectUrl = $_SERVER['REQUEST_URI'] ?? $_SERVER['HTTP_REFERER'] ?? 'index.php';
    header("Location: " . $redirectUrl);
    exit();
  } else {
    $_SESSION['uploadErrors'] = $errors;//for toast message display when needed 
    $redirectUrl = $_SERVER['REQUEST_URI'] ?? $_SERVER['HTTP_REFERER'] ?? 'index.php';
    header("Location: " . $redirectUrl);
  }
}

$isArchived = $post['archived']; //check if the post is archived to chnage the display 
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
  include '../components/flagModal.php';
  include '../components/commentsContainer.php';
  require_once '../components/toastMessage.php';
  renderSessionToast();
  RenderModal();
  RenderFlagModal($id);
  ?>

  <div class="container-fluid">
    <div class="row ms-3 me-3 mt-5">
      <div class=" col-12 d-flex flex-column postDetails">
        <h1 class="postDetailsTitle mb-3"><?php echo htmlspecialchars($post['title']) ?></h1>
        <h2 class="postDetailsPoster mb-5"><?php echo htmlspecialchars($post['username']) ?></h2>

        <?php
        if (($postImages->num_rows > 0)) {

        ?>

          <div class="imageContainer mb-5">
            <div id="postDetailsCarousel" class="carousel slide">
              <div class="carousel-indicators">
                <?php
                $counter = 0;
                while ($img = $postImages->fetch_assoc()):
                  $url = $img['imageURL'];
                  if ($counter == 0) {
                    $isActive = 'active';
                  } else {
                    $isActive = '';
                  }
                  $imgDisplayString .= " <div class='carousel-item $isActive'>
                    <img src='$url' class='d-block w-100' alt='...'>
                  </div>";
                ?>
                  <button type="button" data-bs-target="#postDetailsCarousel" data-bs-slide-to="<?= $counter ?>" class="<?= $isActive ?>"></button>
                <?php $counter++;
                endwhile; ?>
              </div>
              <div class="carousel-inner">
                <?php
                echo $imgDisplayString;
                ?>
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
        <?php } ?>
        <p class="postBody "> <?php echo htmlspecialchars($post['body']) ?></p>
      </div>
    </div>
    <div class="row ms-3">
      <div class="col d-flex">
        <div class="d-flex flex-row align-items-center detailsLike">
          <input id="postLike" type="checkbox" class="IconButtons IconButtonsLike" data-id="<?= htmlspecialchars($id) ?>" data-type="vote" <?= ($voted) ? 'checked' : '' ?> <?= ($isArchived) ? 'disabled' : '' ?>>
          <p id="likeTotal"><?php echo htmlspecialchars($post['voteCount']) ?></p>
        </div>
        <div class="d-flex flex-row mx-1 align-items-center">
          <input id="postSave" type="checkbox" class="IconButtons IconButtonsSave" data-id="<?= htmlspecialchars($id) ?>" data-type="save" <?= ($saved) ? 'checked' : '' ?>>
        </div>
        <div class="d-flex flex-row mx-1 align-items-center">
          <button type="button" data-bs-toggle="modal" data-bs-target="#flagModal" class="IconButtons IconButtonsFlag" <?= ($isArchived) ? 'disabled' : '' ?>></button>
        </div>
      </div>
    </div>

    <div class="row ms-lg-3 my-4">
      <div class="col-lg-11">
        <h3 class="mb-4">Comments</h3>

        <div class="commentBox mb-4">
          <?php if ($isArchived) {
            echo "<p>This post is archived. No comments can be added.</p>";
          } else { ?>
            <p>Write a comment</p>
            <form method="post" enctype="multipart/form-data" id="postComment">
              <div class=" my-3 mt-4 createInputsComment">
                <textarea required class="form-control createComment" name="commentBody" rows="3" placeholder="What's on your mind..."></textarea>
                <div class="commentReplyButton mt-3 d-flex flex-row justify-content-end gap-4">
                  <button class="createCommentCancel" type="reset">Cancel</button>
                  <button class="createCommentPost" name="postComment" type="submit">Post</button>
                </div>
              </div>
            </form>
          <?php } ?>
        </div>
        <?php

        foreach ($comments as $comment) {
          renderCommentCards("", $comment['username'], $comment['body'], $comment['likes'], count($comment['replies']), $comment['commentID'], $isArchived);
          foreach ($comment['replies'] as $reply) {
            renderCommentCards("subComment", $reply['username'], $reply['body'], $reply['likes'], 0, $reply['replyID'], $isArchived);
          }
        }
        ?>
      </div>
    </div>
  </div>

  <script src="../js/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  <script src="../script.js"></script>
</body>

</html>