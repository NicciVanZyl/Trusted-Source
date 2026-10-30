<?php
require_once '../backend/config.php';
$filteredPosts = [];
$filtered = false; //has been filtered already 
$selectedSort = '';
$tags = [];
//get the tags from the tags table to populate the multi selects
$tagResult = $conn->query("SELECT * FROM tags");
while ($row = $tagResult->fetch_assoc()) {
    $tags[] = $row;
}
//get the posts that haven't been archived yet 
$stmt = $conn->prepare(
    "SELECT p.postID, p.title, p.body, u.username, p.createdAt,
     (SELECT COUNT(*) FROM votedfor    v WHERE v.postID = p.postID) AS voteCount,
     (SELECT COUNT(*) FROM comments c  WHERE c.postID  = p.postID) AS commentCount,
     (SELECT COUNT(*) FROM saves s  WHERE s.postID  = p.postID) AS saveCount
     FROM posts p 
     INNER JOIN users   u  ON  p.userID  = u.userID
     WHERE archived = false
     ORDER BY p.createdAt DESC"
);
$stmt->execute();
$postResults = $stmt->get_result();
$stmt->close();

$posts = [];
while ($post = $postResults->fetch_assoc()) {
    $post['tags'] = [];
    $posts[$post['postID']] = $post; //basically saying $people['bob']=19 setting an associative array's key and assigning a value
}


if (!empty($posts)) {
    $postIDs = implode(',', array_keys($posts)); //make the array into a string divided by ,

    // Select tags based on the post ID
    $tagStmt = $conn->query(
        "SELECT t.tagID, t.postID 
         FROM taglinks t 
         WHERE postID IN ($postIDs)"
    );

    // Group each tag into its parent post's 'tags' array
    while ($tag = $tagStmt->fetch_assoc()) {
        $posts[$tag['postID']]['tags'][] = $tag;
    }
}

//if the filters have been applied 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['singleSelectPost']) || isset($_POST['selectedPostFilter'])) && isset($_POST['filterSelectGO'])) {
    if (isset($_POST['singleSelectPost'])) {
        $selectedSort = $_POST['singleSelectPost'];
        //get the value of the single select and sort the array
        switch ($selectedSort) {
            case 'none':
                $posts;
                break;
            case 'newest':
                //uasort lets me sort based on a custom function while still preserving the data in the existing array
                uasort($posts, function ($a, $b) {
                    return strtotime($b['createdAt']) <=> strtotime($a['createdAt']);
                });
                break;
            case 'oldest':
                uasort($posts, function ($a, $b) {
                    return strtotime($a['createdAt']) <=> strtotime($b['createdAt']);
                });
                break;
            case 'mostPopular':
                uasort($posts, function ($a, $b) {
                    return ($b['voteCount']) <=> ($a['voteCount']);
                });
                break;
            case 'leastPopular':
                uasort($posts, function ($a, $b) {
                    return ($a['voteCount']) <=> ($b['voteCount']);
                });
                break;
        }
    }
    if (isset($_POST['selectedPostFilter'])) {
        //if tags have been selected 
        $selectedTagsIDs = [];
        $selectedTags = [];
        $selectedTags = json_decode($_POST['selectedPostFilter'], false) ?? []; //get the tags ids from the hidden input and get the integer values to then compare and filter the posts 
        foreach ($selectedTags as $tagValue) {
            $tagID = (int) filter_var($tagValue, FILTER_SANITIZE_NUMBER_INT);
            if ($tagID > 0) {
                $selectedTagsIDs[] = $tagID;
            }
        }
    
        $filtered = true; // has been filtered 


        $filteredPosts = array_filter($posts, function ($post) use ($selectedTagsIDs) {
            $postTagIDs = array_column($post['tags'], 'tagID'); //get the tags ids 
            return empty(array_diff($selectedTagsIDs, $postTagIDs)); //if there is no difference return that value 
        });
    }
}

$selectedTagsIDs = $selectedTagsIDs ?? []; // there are always selected tags even if it's empty 

//set the values to the values I can assign in JS when the Multi select is instantiated 
$selectedOptionValues = array_map(function ($id) {
    return "option" . $id;
}, $selectedTagsIDs);
//if it hasn't been filtered make the posts the displayed array 
if (!$filtered) {
    $filteredPosts = $posts;
}
?>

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
    include '../components/toastMessage.php';
    renderSessionToast();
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
            <form method="post" id="postFilter" class="col-md-8 d-flex flex-row align-items-center justify-content-start px-4 filterBody">
                <?php if ($selectedSort) { ?>
                    <select class="form-select w-auto " id="filterSelect" name="singleSelectPost" aria-label="Search by...">
                        <option value="none" <?php echo ($selectedSort === 'none') ? 'selected' : ''; ?>>Search by...</option>
                        <option value="newest" <?php echo ($selectedSort === 'newest') ? 'selected' : ''; ?>>Newest</option>
                        <option value="oldest" <?php echo ($selectedSort === 'oldest') ? 'selected' : ''; ?>>Oldest</option>
                        <option value="mostPopular" <?php echo ($selectedSort === 'mostPopular') ? 'selected' : ''; ?>>Most Popular</option>
                        <option value="leastPopular" <?php echo ($selectedSort === 'leastPopular') ? 'selected' : ''; ?>>Least Popular</option>
                    </select>
                <?php } else { ?>
                    <select class="form-select w-auto " id="filterSelect" name="singleSelectPost" aria-label="Search by...">
                        <option value="none" selected>Search by...</option>
                        <option value="newest">Newest</option>
                        <option value="oldest">Oldest</option>
                        <option value="mostPopular">Most Popular</option>
                        <option value="leastPopular">Least Popular</option>
                    </select>
                <?php } ?>
                <div class="createInputs w-auto ">
                    <div class="row msMargins">
                        <div id="postMS">
                            <div class="multiselect-container">
                                <div class="multiselect-input-wrapper">
                                    <div class="multiselect-badges"></div>
                                    <input type="text" class="multiselect-search" placeholder="Select some tags">
                                    <button type="button" class="multiselect-clear" title="Clear all">
                                        <i class="fa-solid fa-xmark fa-lg"></i>
                                    </button>
                                </div>
                                <div class="multiselect-dropdown">
                                    <?php foreach ($tags as $tag): ?>
                                        <div class="multiselect-option" data-value="option<?php echo $tag['tagID'] ?>">
                                            <input type="checkbox" class="form-check-input">
                                            <span><?php echo $tag['tagName'] ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                    <div class="multiselect-no-results" style="display: none;">
                                        <span class="text-muted">No results found</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <input type="hidden" name="selectedPostFilter" id="selectedPostFilter">
                <button type="submit" name="filterSelectGO" class="flagButton filterButton ms-auto ">Go</button>
            </form>
            <div class="col-md-8 d-flex flex-column align-items-center justify-content-center">
                <hr>
            </div>
            <div class="col-md-8 d-flex flex-column align-items-center justify-content-center">

                <?php require_once '../components/postCardProfile.php';

                if (empty($filteredPosts)) { ?>
                    <div class="PostCardsContainer row d-flex flex-column align-items-center justify-content-center mb-4">
                        <div method="post" id="postFilter" class="d-flex flex-row align-items-center justify-content-start px-5 py-3 filterBody">
                            <h3>No matching posts found.</h3>
                        </div>
                    </div>
                <?php  } else {

                    foreach ($filteredPosts as $p) {
                        $id = $p['postID'];
                        $title = $p['title'];
                        $body = $p['body'];
                        $snippet = $short_string = mb_substr($body, 0, 40, "UTF-8");
                        $username = $p['username'];
                        $voteCount = $p['voteCount'];
                        $commentCount = $p['commentCount'];
                        $saveCount = $p['saveCount'];
                        renderPostCard("profilePost", $id, $title, $snippet, $username, $voteCount, $saveCount, $commentCount);
                    }
                }

                ?>
            </div>
        </div>
    </div>
<div class="bgWaves" aria-hidden="true">
    <svg class="bgWaveSvg" xmlns="http://www.w3.org/2000/svg" viewBox="0 24 150 28" preserveAspectRatio="none">
        <defs>
            <path id="bgWavePath" d="M-352 44c30 0 58-18 88-18s58 18 88 18 58-18 88-18 58 18 88 18 58-18 88-18 58 18 88 18 58-18 88-18 58 18 88 18v44h-704z" />
        </defs>
 <g class="bgParallax">
            <use href="#bgWavePath" x="0" y="0" fill="rgba(59, 202, 190, 0.7)" />
            <use href="#bgWavePath" x="0" y="3" fill="rgba(173, 55, 209, 0.57)" />
            <use href="#bgWavePath" x="0" y="5" fill="rgba(209, 48, 224, 0.86)" />
            <use href="#bgWavePath" x="0" y="7" fill="rgba(64, 224, 208, 0.41)" />
        </g>
    </svg>
</div>

    <script src="../js/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script>
        window.persistedPostFilterValues = <?php echo json_encode($selectedOptionValues); ?>;
    </script>
    <script src="../script.js"></script>
</body>

</html>