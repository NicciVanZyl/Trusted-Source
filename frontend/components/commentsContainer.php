<?php
$errors = [];
//post replies 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $commentBody = trim($_POST['commentReply'] ?? '');
    $likes = 0;
    $commentID = ($_POST['commentID'] ?? 0);

    if ($commentBody === '') {
        $errors[] = 'Please add content to your reply.';
    }

    if (empty($errors)) {
        $stmt = $conn->prepare(
            "INSERT INTO replies (userID, commentID, body, likes)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param(
            "iisi",
            $_SESSION['userID'],
            $commentID,
            $commentBody,
            $likes
        );
        $stmt->execute();
        $stmt->close();
        $redirectUrl = $_SERVER['REQUEST_URI'] ?? $_SERVER['HTTP_REFERER'] ?? 'index.php';
        header("Location: " . $redirectUrl);
        exit();
    } else {
        $_SESSION["uplaodErrors"] = $errors;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Archive</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geom:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://kit.fontawesome.com/ff10207f5c.js" crossorigin="anonymous"></script>
</head>

<body>

    <?php function renderCommentCards($subComment, $username, $body, $likeTotal, $replyTotal, $commentID, $isArchived)
    {
    ?>
        <div class="row <?php if ($subComment == "subComment") {
                            echo "ms-2";
                        } ?>">
            <div class="col-lg-10">
                <div class="d-flex flex-column <?php if ($subComment == "subComment") {
                                                    echo "mx-lg-4";
                                                } ?> commentCard px-3 py-4 px-md-5 pt-md-4 pb-md-4">
                    <h4><?= $username ?></h4>
                    <p class="bodyPreview"><?= $body ?></p>
                    <div class="cardIcons d-flex gap-4">

                        <?php if ($subComment != "subComment") { ?>
                            <div class=" commentIcon d-flex align-items-center gap-2">
                                <i class="fa-regular fa-comment fa-lg"></i>
                                <p><?= $replyTotal ?></p>
                            </div>
                        <?php } ?>

                        <div class="d-flex flex-row align-items-center detailsLike">
                            <input type="checkbox" <?= ($isArchived) ? 'disabled' : '' ?>
                                class="IconButtonsComment IconButtonsLike"
                                data-id="<?= htmlspecialchars($commentID) ?>"
                                data-type="<?= ($subComment === 'subComment') ? 'subComment' : 'comment' ?>">
                            <p class="commentLike"><?= $likeTotal ?></p>
                        </div>

                        <?php if ($subComment != "subComment" && !$isArchived) { ?>
                            <button class=" replyButton commentIcon d-flex align-items-center gap-2">
                                <i class="fa-regular fa-comment fa-lg"></i>
                                <p>Reply</p>
                            </button>
                        <?php } ?>

                    </div>
                    <?php if ($subComment !== "subComment" && !$isArchived) { ?>
                        <div class="replyBox replyHidden">
                            <form method="post" enctype="multipart/form-data" id="postComment">
                                <div class="my-3 mt-4 createInputsComment">
                                    <textarea required class="form-control commentReply" name="commentReply" rows="3" placeholder="What's on your mind..."></textarea>
                                    <div class="commentReplyButton mt-3 d-flex flex-row justify-content-end gap-4">
                                        <input type="hidden" name="commentID" value="<?= $commentID ?>">
                                        <button class="commentCancel" type="reset">Cancel</button>
                                        <button class="commentPost" type="submit">Post</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    <?php }
    ?>

    <!-- <script src="../script.js"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>