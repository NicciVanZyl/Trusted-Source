<?php
require_once '../backend/config.php';
require_once '../backend/functions.php';

//get the posts and check what date they were posted on 
$stmt = $conn->prepare(
    "SELECT p.postID, p.archived, DATEDIFF(NOW(), p.createdAt) AS daysDiff, 
     (SELECT COUNT(*) FROM votedfor    v WHERE v.postID = p.postID) AS voteCount,
     (SELECT COUNT(*) FROM comments c  WHERE c.postID  = p.postID) AS commentCount,
     (SELECT COUNT(*) FROM saves s  WHERE s.postID  = p.postID) AS saveCount
     FROM posts p 
     INNER JOIN users   u  ON  p.userID  = u.userID
     WHERE DATEDIFF(NOW(), p.createdAt) >= 7 AND archived = false"
);

$stmt->execute();
$checkArchive = $stmt->get_result();
$stmt->close();

// get all of the posts that can be archived and put them in an array 
$candidates = [];
while ($c = $checkArchive->fetch_assoc()) {
    $candidates[] = $c;
}

if (!empty($candidates)) {
    // Find the post with the most amount of votes 
    $topPost = array_reduce($candidates, function ($carry, $item) {
        if ($carry === null || $item['voteCount'] > $carry['voteCount']) {
            return $item;
        }
        return $carry;
    });

    $topPostID = $topPost['postID'];

    foreach ($candidates as $c) {
        if ($c['postID'] === $topPostID) {
            continue; //don;t archive the top rated post 
        }

        $setValue = true;
        $stmt = $conn->prepare("UPDATE posts SET archived = ? WHERE postID = ?");
        $stmt->bind_param('ii', $setValue, $c['postID']);
        $stmt->execute();
        $stmt->close();
    }
}

//get the post data now that older posts have been archived 
$stmt = $conn->prepare(
    "SELECT p.postID, p.title, p.body, u.username,
     (SELECT COUNT(*) FROM votedfor    v WHERE v.postID = p.postID) AS voteCount,
     (SELECT COUNT(*) FROM comments c  WHERE c.postID  = p.postID) AS commentCount,
     (SELECT COUNT(*) FROM saves s  WHERE s.postID  = p.postID) AS saveCount
     FROM posts p 
     INNER JOIN users   u  ON  p.userID  = u.userID
     ORDER BY p.createdAt DESC"
);

$stmt->execute();
$newest = $stmt->get_result();
$stmt->close();

$stmt = $conn->prepare(
    "SELECT p.postID, p.title, p.body, u.username,
     (SELECT COUNT(*) FROM votedfor    v WHERE v.postID = p.postID) AS voteCount,
     (SELECT COUNT(*) FROM comments c  WHERE c.postID  = p.postID) AS commentCount,
     (SELECT COUNT(*) FROM saves s  WHERE s.postID  = p.postID) AS saveCount
     FROM posts p 
     INNER JOIN users   u  ON  p.userID  = u.userID
     WHERE p.archived = false
     ORDER BY p.createdAt ASC"
);

$stmt->execute();
$archive = $stmt->get_result();
$stmt->close();

$stmt = $conn->prepare(
    "SELECT p.postID, p.title, p.body, u.username,
     (SELECT COUNT(*) FROM votedfor    v WHERE v.postID = p.postID) AS voteCount,
     (SELECT COUNT(*) FROM comments c  WHERE c.postID  = p.postID) AS commentCount,
     (SELECT COUNT(*) FROM saves s  WHERE s.postID  = p.postID) AS saveCount
     FROM posts p 
     INNER JOIN users   u  ON  p.userID  = u.userID
     ORDER BY voteCount DESC"
);

$stmt->execute();
$favourites = $stmt->get_result();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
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
    require_once '../components/postCardProfile.php';
    include '../components/toastMessage.php';
    renderSessionToast();
    RenderModal();
    ?>

    <div class="container-fluid profileContainer">
        <div class="row profileImagesContainer">
            <div class="col-sm-12 d-flex flex-column align-items-center p-0">
                <div class="imgContainer p-0">
                    <h1 class="centeredHeaderText">Welcome to Trusted Source</h1>
                </div>
            </div>
        </div>
        <div class="PostCardsContainer row d-flex flex-column align-items-center justify-content-center">
            <div class="col-md-8 d-flex flex-column align-items-center justify-content-center">
                <h2 class="homePageTitles mb-4">This Week's newest</h2>
                <?php
                for ($i = 0; $i < 2; $i++) {
                    $p = $newest->fetch_assoc();
                    $id = $p['postID'];
                    $title = $p['title'];
                    $body = $p['body'];
                    $snippet = $short_string = mb_substr($body, 0, 40, "UTF-8");
                    $username = $p['username'];
                    $voteCount = $p['voteCount'];
                    $commentCount = $p['commentCount'];
                    $saveCount = $p['saveCount'];
                    renderPostCard("homeCards", $id, $title, $snippet, $username, $voteCount, $saveCount, $commentCount);
                } ?>

                <a href="posts.php" class="pinkButtons mt-4">View More</a>
            </div>
        </div>
        <div class="PostCardsContainer row d-flex flex-column align-items-center justify-content-center">
            <div class="col-md-8 d-flex flex-column align-items-center justify-content-center">
                <h2 class="homePageTitles mb-4">About to be Archived</h2>
                <?php
                for ($i = 0; $i < 2; $i++) {
                    $p = $archive->fetch_assoc();
                    if ($p) {
                        $id = $p['postID'];
                        $title = $p['title'];
                        $body = $p['body'];
                        $snippet = $short_string = mb_substr($body, 0, 40, "UTF-8");
                        $username = $p['username'];
                        $voteCount = $p['voteCount'];
                        $commentCount = $p['commentCount'];
                        $saveCount = $p['saveCount'];
                        renderPostCard("homeCards", $id, $title, $snippet, $username, $voteCount, $saveCount, $commentCount);
                    }
                } ?>
                <a href="posts.php" class="pinkButtons mt-4">View More</a>
            </div>
        </div>
        <div class="PostCardsContainer row d-flex flex-column align-items-center justify-content-center">
            <div class="col-md-8 d-flex flex-column align-items-center justify-content-center">
                <h2 class="homePageTitles mb-4">Community Favourites</h2>
                <?php
                for ($i = 0; $i < 2; $i++) {
                    $p = $favourites->fetch_assoc();
                    $id = $p['postID'];
                    $title = $p['title'];
                    $body = $p['body'];
                    $snippet = $short_string = mb_substr($body, 0, 40, "UTF-8");
                    $username = $p['username'];
                    $voteCount = $p['voteCount'];
                    $commentCount = $p['commentCount'];
                    $saveCount = $p['saveCount'];
                    renderPostCard("homeCards", $id, $title, $snippet, $username, $voteCount, $saveCount, $commentCount);
                } ?>
                <a href="posts.php" class="pinkButtons mt-4">View More</a>
            </div>
        </div>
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

    <script src="../js/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="../script.js"></script>
</body>

</html>