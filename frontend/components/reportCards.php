<?php
ob_start();
require_once '../backend/config.php';
//if the report was dismissed 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['dismiss'])) {
    $flagID = $_POST['flagID'] ?? 0;
    //delete the flag 
    $stmt = $conn->prepare("DELETE FROM flags WHERE flagID = ?");
    $stmt->bind_param('i', $flagID);
    $stmt->execute();
    $stmt->close();
    header("Location: " . ($_SERVER['REQUEST_URI'] ?? 'index.php'));
    exit;
} else if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove'])) { //otherwise if the post was removed 
    $flagID = $_POST['flagID'] ?? 0;
    $postID = $_POST['postID'] ?? 0;

    //remove all of the posts child table entries 
    $stmt = $conn->prepare("DELETE FROM flags WHERE flagID = ?");
    $stmt->bind_param('i', $flagID);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare("DELETE FROM flags WHERE postID = ?");
    $stmt->bind_param('i', $postID);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare("DELETE FROM votedfor WHERE postID = ?");
    $stmt->bind_param('i', $postID);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare("DELETE FROM saves WHERE postID = ?");
    $stmt->bind_param('i', $postID);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare("DELETE FROM taglinks WHERE postID = ?");
    $stmt->bind_param('i', $postID);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare("SELECT c.commentID FROM comments c WHERE postID = ?");
    $stmt->bind_param('i', $postID);
    $stmt->execute();
    $comments = $stmt->get_result();
    $stmt->close();

    while ($c = $comments->fetch_assoc()) {
        $stmt = $conn->prepare("DELETE FROM replies WHERE commentID = ?");
        $stmt->bind_param('i', $c['commentID']);
        $stmt->execute();
        $stmt->close();
    }

    $stmt = $conn->prepare("DELETE FROM comments WHERE postID = ?");
    $stmt->bind_param('i', $postID);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare("DELETE FROM postimages WHERE postID = ?");
    $stmt->bind_param('i', $postID);
    $stmt->execute();
    $stmt->close();
    //and then delete the post 
    $stmt = $conn->prepare("DELETE FROM posts WHERE postID = ?");
    $stmt->bind_param('i', $postID);
    $stmt->execute();
    $stmt->close();
    header("Location: " . ($_SERVER['REQUEST_URI'] ?? 'index.php'));
    exit;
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

    <?php function renderReportCards($colourClass, $id, $title, $body, $username, $voteCount, $saveCount, $commentCount, $reasons, $flagBody, $flagID)
    {
    ?>
        <div class="postCard px-3 py-4 px-md-5 pt-md-4 pb-md-4">
            <h4>Report Reasons: <?= htmlspecialchars($reasons) ?></h4>
            <p class="reportReason"><?php echo $flagBody ?></p>
            <form action="" method="POST" class="mb-3">
                <div class="d-flex flex-row justify-content-between gap-4">
                    <button type="submit" name="dismiss" class="flagButton adminButtons secondaryButton">Dismiss Report</button>
                    <button type="submit" name="remove" class="flagButton adminButtons">Remove Post</button>
                </div>
                <input type="hidden" name="postID" value="<?= htmlspecialchars($id) ?>">
                <input type="hidden" name="flagID" value="<?= htmlspecialchars($flagID) ?>">
            </form>
            <h4>View Post</h4>
            <a href="../pages/postDetails.php?id=<?= $id ?>" class="d-flex flex-column <?php echo htmlspecialchars($colourClass) ?> postCard px-3 py-4 px-md-5 pt-md-4 pb-md-4">
                <h2> <?php echo htmlspecialchars($title) ?></h2>
                <h4> <?php echo htmlspecialchars($username) ?></h4>
                <p class="bodyPreview"><?php echo htmlspecialchars($body) ?></p>
                <div class="cardIcons d-flex gap-4">
                    <div class=" commentIcon d-flex align-items-center gap-2">
                        <i class="fa-regular fa-comment fa-lg"></i>
                        <p><?php echo htmlspecialchars($commentCount) ?></p>
                    </div>
                    <div class="heartIcon d-flex align-items-center gap-2">
                        <i class="fa-regular fa-heart fa-lg"></i>
                        <p><?php echo htmlspecialchars($voteCount) ?></p>
                    </div>
                    <div class="bookmarkIcon d-flex align-items-center gap-2">
                        <i class="fa-regular fa-bookmark fa-lg"></i>
                        <p><?php echo htmlspecialchars($saveCount) ?></p>
                    </div>
                </div>

            </a>

        </div>
    <?php }
    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <!-- <script src="../script.js"></script> -->
</body>

</html>