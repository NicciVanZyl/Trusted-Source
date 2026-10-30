<?php
ob_start();
require_once '../backend/config.php';
require_once '../backend/functions.php';

// Check if user is logged in
if (!isset($_SESSION['userID'])) {
    header("Location: ../index.php");
    exit();
}

// Get user data
$stmt = $conn->prepare("SELECT * FROM users WHERE userID = ?");
$stmt->bind_param("i", $_SESSION['userID']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

//get user achievements
$stmt = $conn->prepare(
    "SELECT aa.recievedAT,  a.name, a.flavourText, a.image,aa.achievementID
    FROM aquiredachievements aa 
     INNER JOIN achievements   a  ON  a.achievementID  = aa.achievementID
      WHERE userID = ?"
);
$stmt->bind_param("i", $_SESSION['userID']);
$stmt->execute();
$userAchievements = $stmt->get_result();
$userChecks = $userAchievements;
$stmt->close();

$recievedIDs = []; //check what has been received

while ($u = $userChecks->fetch_assoc()) {
    $recievedIDs[] = $u['achievementID'];
} //add id's depending on what user already has

$stmt = $conn->prepare(
    "SELECT p.postID, p.title, p.body, u.username,
     (SELECT COUNT(*) FROM votedfor    v WHERE v.postID = p.postID) AS voteCount,
     (SELECT COUNT(*) FROM comments c  WHERE c.postID  = p.postID) AS commentCount,
     (SELECT COUNT(*) FROM saves s  WHERE s.postID  = p.postID) AS saveCount
     FROM posts p 
     INNER JOIN users   u  ON  p.userID  = u.userID
     WHERE p.userID = ?"
);
$stmt->bind_param("i", $_SESSION['userID']);
$stmt->execute();
$posts = $stmt->get_result(); //get their posts and the amount
$postAmount = $posts->num_rows;
$stmt->close();

//get user saves
$stmt = $conn->prepare(
    "SELECT p.postID, p.title, p.body, u.username,
     (SELECT COUNT(*) FROM votedfor    v WHERE v.postID = p.postID) AS voteCount,
     (SELECT COUNT(*) FROM comments c  WHERE c.postID  = p.postID) AS commentCount,
     (SELECT COUNT(*) FROM saves s  WHERE s.postID  = p.postID) AS saveCount
     FROM saves s 
     INNER JOIN users   u  ON  s.userID  = u.userID
     INNER JOIN posts   p  ON  p.postID  = s.postID
     WHERE s.userID = ?"
);
$stmt->bind_param("i", $_SESSION['userID']);
$stmt->execute();
$saves = $stmt->get_result();
$stmt->close();

//if the user is an admin get the reports
if (is_moderator()) {
    $stmt = $conn->prepare(
        "SELECT f.postID, f.body AS flagBody, f.flagReason, f.flagID, u.username, p.title, p.body, p.postID,
     (SELECT COUNT(*) FROM votedfor    v WHERE v.postID = p.postID) AS voteCount,
     (SELECT COUNT(*) FROM comments c  WHERE c.postID  = p.postID) AS commentCount,
     (SELECT COUNT(*) FROM saves s  WHERE s.postID  = p.postID) AS saveCount
     FROM flags f 
     INNER JOIN posts   p  ON  p.postID  = f.postID
     INNER JOIN users   u  ON  p.userID  = u.userID
     "
    );
    $stmt->execute();
    $reports = $stmt->get_result();
    $stmt->close();
}

//get their total votes, saves and comments for achievements 
$stmt = $conn->prepare(
    "SELECT COUNT(*) AS voteTotal FROM votedfor v WHERE v.userID = ?"
);
$stmt->bind_param("i", $_SESSION['userID']);
$stmt->execute();
$voteAmount = $stmt->get_result()->fetch_assoc();
$stmt->close();

$stmt = $conn->prepare(
    "SELECT COUNT(*) AS saveTotal FROM saves s WHERE s.userID = ?"
);
$stmt->bind_param("i", $_SESSION['userID']);
$stmt->execute();
$saveAmount = $stmt->get_result()->fetch_assoc();
$stmt->close();

$stmt = $conn->prepare(
    "SELECT COUNT(*) AS commentTotal FROM comments c WHERE c.userID = ?"
);
$stmt->bind_param("i", $_SESSION['userID']);
$stmt->execute();
$commentAmount = $stmt->get_result()->fetch_assoc();
$stmt->close();


$date = date('Y-m-d H:i:s');

//get user's achievements and assign them if they haven't been assigned yet 
if ($postAmount >= 1 && $postAmount < 10) {
    $aID = 1;
    if (!in_array($aID, $recievedIDs, true)) {
        $stmt = $conn->prepare("INSERT INTO aquiredachievements (userID,achievementID,recievedAT) VALUES (?,?,?)");
        $stmt->bind_param("iis", $_SESSION['userID'], $aID, $date);
        $stmt->execute();
        $stmt->close();
    }
}
if ($postAmount >= 10) {
    $aID = 10;
    if (!in_array($aID, $recievedIDs, true)) {
        $stmt = $conn->prepare("INSERT INTO aquiredachievements (userID,achievementID,recievedAT) VALUES (?,?,?)");
        $stmt->bind_param("iis", $_SESSION['userID'], $aID, $date);
        $stmt->execute();
        $stmt->close();
    }
}
if ($voteAmount['voteTotal'] >= 1) {
    $aID = 6;
    if (!in_array($aID, $recievedIDs, true)) {
        $stmt = $conn->prepare("INSERT INTO aquiredachievements (userID,achievementID,recievedAT) VALUES (?,?,?)");
        $stmt->bind_param("iis", $_SESSION['userID'], $aID, $date);
        $stmt->execute();
        $stmt->close();
    }
}
if ($voteAmount['voteTotal'] >= 10) {
    $aID = 11;
    if (!in_array($aID, $recievedIDs, true)) {
        $stmt = $conn->prepare("INSERT INTO aquiredachievements (userID,achievementID,recievedAT) VALUES (?,?,?)");
        $stmt->bind_param("iis", $_SESSION['userID'], $aID, $date);
        $stmt->execute();
        $stmt->close();
    }
}
if ($saveAmount['saveTotal'] >= 1) {
    $aID = 8;
    if (!in_array($aID, $recievedIDs, true)) {
        $stmt = $conn->prepare("INSERT INTO aquiredachievements (userID,achievementID,recievedAT) VALUES (?,?,?)");
        $stmt->bind_param("iis", $_SESSION['userID'], $aID, $date);
        $stmt->execute();
        $stmt->close();
    }
}
if ($commentAmount['commentTotal'] >= 1) {
    $aID = 9;
    if (!in_array($aID, $recievedIDs, true)) {
        $stmt = $conn->prepare("INSERT INTO aquiredachievements (userID,achievementID,recievedAT) VALUES (?,?,?)");
        $stmt->bind_param("iis", $_SESSION['userID'], $aID, $date);
        $stmt->execute();
        $stmt->close();
    }
}
$stmt = $conn->prepare(
    "SELECT aa.recievedAT,  a.name, a.flavourText, a.image,aa.achievementID
    FROM aquiredachievements aa 
     INNER JOIN achievements   a  ON  a.achievementID  = aa.achievementID
      WHERE userID = ?"
);
$stmt->bind_param("i", $_SESSION['userID']);
$stmt->execute();
$userAchievements = $stmt->get_result();
$totalAchievements = $userAchievements->num_rows;
$stmt->close();

//set rank based on amount of achievements 
$currentRank = $user['trustRank'];
$rank = '';

if ($totalAchievements <= 1) {
    $rank = 'Untrusted';
} else if ($totalAchievements >= 2 && $totalAchievements < 4) {
    $rank = 'Slightly Credible';
} else if ($totalAchievements >= 4 && $totalAchievements < 6) {
    $rank = 'Mostly Reliable';
} else if ($totalAchievements >= 6 && $totalAchievements < 7) {
    $rank = 'Trusted';
} else if ($totalAchievements >= 7) {
    $rank = 'Fully Trusted';
}

if ($currentRank != "Fully Trusted") {
    $stmt = $conn->prepare(
        "UPDATE users
        SET trustRank = ? 
        WHERE userID = ?"
    );
    $stmt->bind_param("si", $rank, $_SESSION['userID']);
    $stmt->execute();
    $stmt->close();
}
?>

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
    <link rel="stylesheet" href="/Trusted-Source/frontend/main.css">

</head>

<body class="pageBG">

    <?php
    include '../components/navbar.php';
    include '../components/createPostModal.php';
    include '../components/postCardProfile.php';
    include '../components/reportCards.php';
    include '../components/editProfile.php';
    include '../components/toastMessage.php';
    renderSessionToast();
    RenderEditModal($user['trustRank'], $user['username'], $user['email']);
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
            <?php
            if (is_moderator()) {
            ?>
                <li class='nav-item'>
                    <a class='nav-link' data-bs-toggle='tab' href='#adminDash'>Admin Dashboard</a>
                </li>
            <?php } ?>
        </ul>
        <ul class='nav flex-column' style="list-style: none; margin-left:0">
            <li class='nav-item'>
                <a class='nav-link' href='../backend/logout.php'>Log Out</a>
            </li>
        </ul>
    </div>

    <div class="tab-content">
        <div class="tab-pane fade  show active" id="profileTab">
            <div class="container-fluid profileContainer">
                <div class="row profileImagesContainer">
                    <div class="col-sm-12 d-flex flex-column align-items-center p-0">
                        <?php if ($user['trustRank'] == 'Untrusted' || $user['trustRank'] == 'Slightly Credible' || $user['bannerImage'] == null) { ?>
                            <div class="imgContainer bannerWaves p-0">
                                <svg class="bannerWaveSvg" xmlns="http://www.w3.org/2000/svg" viewBox="0 24 150 28" preserveAspectRatio="none">
                                    <defs>
                                        <path id="bannerWavePath" d="M-352 44c30 0 58-18 88-18s58 18 88 18 58-18 88-18 58 18 88 18 58-18 88-18 58 18 88 18 58-18 88-18 58 18 88 18v44h-704z" />
                                    </defs>

                                    <g class="bgParallax">
                                        <use href="#bannerWavePath" x="0" y="0" fill="rgba(59, 202, 188, 0.7)" />
                                        <use href="#bannerWavePath" x="0" y="3" fill="rgba(209, 55, 91, 0.49)" />
                                        <use href="#bannerWavePath" x="0" y="5" fill="rgba(224, 48, 89, 0.86)" />
                                        <use href="#bannerWavePath" x="0" y="7" fill="rgba(64, 224, 208, 0.57)" />
                                    </g>
                                </svg>
                            </div>
                        <?php } else { ?>
                            <div class="imgContainer p-0">
                                <img class="headerImg" src="<?php echo htmlspecialchars($user['bannerImage']) ?>">
                            </div>
                        <?php } ?>
                        <?php if ($user['trustRank'] == 'Untrusted' || $user['trustRank'] == 'Slightly Credible' || $user['profileImage'] == null) { ?>
                            <div class="profileIconContainer">

                            </div>
                        <?php } else { ?>
                            <div class="profileIconContainer">
                                <img class="profileIcon" src="<?php echo htmlspecialchars($user['profileImage']) ?>">
                            </div>
                        <?php } ?>

                    </div>
                </div>
                <div class="row profileButtonsContainer">
                    <div class="d-flex flex-row justify-content-between px-5 mt-4 profileIcons">
                        <?php include '../components/burgerMenu.php' ?>
                        <button type="button" class="editProfileButton" data-bs-toggle="modal" data-bs-target="#editModal">
                            <i class="fa-solid fa-pen"></i>
                        </button>
                    </div>
                </div>
                <div class="row profileInfoContainer d-flex flex-column justify-content-center align-items-center mt-5">
                    <div class="col-md-7 mt-1  profileInfo">
                        <div class="mb-5 d-flex flex-column justify-content-center align-items-center">
                            <h2> <?php echo htmlspecialchars($user['username']) ?></h2>
                            <h3> <?php echo htmlspecialchars($user['trustRank']) ?></h3>
                        </div>
                        <p class="bioTitle">Bio</p>
                        <p class="bioText"> <?= ($user['bio']) ? $user['bio'] : 'Bio not unlocked yet' ?></p>
                    </div>
                </div>
                <div class="row achievementsContainer d-flex flex-column justify-content-center align-items-center mt-5">
                    <div class="col-md-10 mt-1  profileInfo">
                        <div class="mb-5 d-flex flex-column justify-content-center align-items-center">
                            <h2>Achievements</h2>
                            <?php
                            if ($totalAchievements == 0) { ?>
                                <div class="PostCardsContainer row d-flex flex-column align-items-center justify-content-center mb-4">
                                    <div method="post" id="postFilter" class="d-flex flex-row align-items-center justify-content-start px-5 py-3 filterBody">
                                        <h5>No Achievements Unlocked.</h5>
                                    </div>
                                </div>
                            <?php } else { ?>
                                <div class="container position-relative mt-5">
                                    <div class="slider d-flex align-items-center justify-content-start overflow-hidden position-relative">
                                        <div class="slider-wrap d-flex align-items-center position-absolute">

                                            <?php
                                            while ($a = $userAchievements->fetch_assoc()):
                                                $name = $a['name'];
                                                $text = $a['flavourText'];
                                                $date = $a['recievedAT'];
                                                $image = $a['image'];

                                            ?>

                                                <div class="slide-card position-relative overflow-hidden shadow-sm mx-2">
                                                    <a class="text-decoration-none d-flex flex-column align-items-center">
                                                        <div class="achievementImage ">
                                                            <img src="<?php echo $image ?>" alt="slide" width="100%">
                                                        </div>
                                                        <div class="p-3 d-flex flex-column align-items-center">
                                                            <p class="achievementTitle my-2 fs-5 fw-semibold"><?php echo $name ?></p>
                                                            <p class="achievementBody"><?php echo $text ?></p>
                                                            <p class="achievementDate mb-0 mt-3">Date acquired:<?php echo $date ?></p>
                                                        </div>
                                                    </a>
                                                </div>
                                            <?php endwhile; ?>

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
                            <?php } ?>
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
                        <?php
                        if ($postAmount == 0) { ?>
                            <div class="PostCardsContainer row d-flex flex-column align-items-center justify-content-center mb-4">
                                <div method="post" id="postFilter" class="d-flex flex-row align-items-center justify-content-start px-5 py-3 filterBody">
                                    <h3>No Posts Found</h3>
                                </div>
                            </div>
                            <?php } else {
                            while ($p = $posts->fetch_assoc()):
                                $id = $p['postID'];
                                $title = $p['title'];
                                $body = $p['body'];
                                $snippet = $short_string = mb_substr($body, 0, 40, "UTF-8");
                                $username = $p['username'];
                                $voteCount = $p['voteCount'];
                                $commentCount = $p['commentCount'];
                                $saveCount = $p['saveCount'];
                                renderPostCard("profilePost", $id, $title, $snippet, $username, $voteCount, $saveCount, $commentCount);
                            ?>
                        <?php endwhile;
                        } ?>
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
                        <?php
                        if ($saveAmount['saveTotal'] == 0) { ?>
                            <div class="PostCardsContainer row d-flex flex-column align-items-center justify-content-center mb-4">
                                <div method="post" id="postFilter" class="d-flex flex-row align-items-center justify-content-start px-5 py-3 filterBody">
                                    <h3>No Posts Found</h3>
                                </div>
                            </div>
                            <?php } else {
                            while ($p = $saves->fetch_assoc()):
                                $id = $p['postID'];
                                $title = $p['title'];
                                $body = $p['body'];
                                $snippet = $short_string = mb_substr($body, 0, 40, "UTF-8");
                                $username = $p['username'];
                                $voteCount = $p['voteCount'];
                                $commentCount = $p['commentCount'];
                                $saveCount = $p['saveCount'];
                                renderPostCard("profilePost", $id, $title, $snippet, $username, $voteCount, $saveCount, $commentCount);
                            ?>
                        <?php endwhile;
                        } ?>
                    </div>
                </div>
            </div>
        </div>
        <?php if (is_moderator()) { ?>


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
                            <?php
                            if ($reports->num_rows == 0) { ?>
                                <div class="d-flex flex-row align-items-center justify-content-start px-5 py-3 filterBody">
                                    <h3>No Reports.</h3>
                                </div>
                                <?php } else {
                                while ($r = $reports->fetch_assoc()):
                                    $id = $r['postID'];
                                    $flagID = $r['flagID'];
                                    $reasons = $r['flagReason'];
                                    $flagBody = $r['flagBody'];
                                    $title = $r['title'];
                                    $body = $r['body'];
                                    $snippet = $short_string = mb_substr($body, 0, 40, "UTF-8");
                                    $username = $r['username'];
                                    $voteCount = $r['voteCount'];
                                    $commentCount = $r['commentCount'];
                                    $saveCount = $r['saveCount'];
                                    renderReportCards("profilePost", $id, $title, $snippet, $username, $voteCount, $saveCount, $commentCount, $reasons, $flagBody, $flagID);
                                ?>
                            <?php endwhile;
                            } ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
    <div class="bgWaves" aria-hidden="true">
        <svg class="bgWaveSvg" xmlns="http://www.w3.org/2000/svg" viewBox="0 24 150 28" preserveAspectRatio="none">
            <defs>
                <path id="bgWavePath" d="M-352 44c30 0 58-18 88-18s58 18 88 18 58-18 88-18 58 18 88 18 58-18 88-18 58 18 88 18 58-18 88-18 58 18 88 18v44h-704z" />
            </defs>
            <g class="bgParallax">
                <use href="#bgWavePath" x="0" y="0" fill="rgba(59, 202, 188, 0.7)" />
                <use href="#bgWavePath" x="0" y="3" fill="rgba(209, 55, 91, 0.49)" />
                <use href="#bgWavePath" x="0" y="5" fill="rgba(224, 48, 89, 0.86)" />
                <use href="#bgWavePath" x="0" y="7" fill="rgba(64, 224, 208, 0.57)" />
            </g>
        </svg>
    </div>

    <script src="../js/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="../script.js"></script>

</body>

</html>