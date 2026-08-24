<?php
require_once '../backend/config.php';
$errorsFlags = [];
//if the report was submitted 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['selectedValuesFlag']) && isset($_POST['report'])) {
    $flagReasonArray = json_decode($_POST['selectedValuesFlag'], false) ?? []; //ghet the values from the JS hidden input. Json decode turns the string back into an array 
    $flagReasons = '';
    $body = $_POST['flagBody'] ?? '';
    $postID = $_POST['postID'] ?? '';

    if (!is_array($flagReasonArray) || empty($flagReasonArray)) {
        $errorsFlags[] = 'Please choose at least one reason.';
    } else {
        // make sure all of the selected reasons only have the reason and nothing else 
        $cleanReasons = array_map(function ($val) {
            return htmlspecialchars(trim($val), ENT_QUOTES, 'UTF-8');
        }, $flagReasonArray);


        $flagReasonsStr = implode(', ', $cleanReasons); //make it a string and not an array 
    }

    if (empty($errorsFlags)) { //if there are no errors upload the flag otherwise set the session variable to display the toast 

        $stmt = $conn->prepare(
            "INSERT INTO flags (flagReason, body, postID)
             VALUES (?, ?, ?)"
        );
        $stmt->bind_param(
            "ssi",
            $flagReasonsStr,
            $body,
            $postID
        );
        $stmt->execute();
        $stmt->close();
        $redirectUrl = $_SERVER['REQUEST_URI'] ?? $_SERVER['HTTP_REFERER'] ?? 'index.php';
        header("Location: " . $redirectUrl);
        exit;
    }else {
        $_SESSION["uplaodErrors"] = $errorsFlags;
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
    <link rel="stylesheet" href="main.css">

</head>

<body>

    <?php function RenderFlagModal($postID)
    {
        global $errorsFlags;
    ?>

        <div class="modal fade" id="flagModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
                <div class="modal-content">
                    <div class="modal-header d-flex justify-content-end align-items-center">
                        <button type="button" class="custom-close-btn" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa-solid fa-xmark fa-lg"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="d-flex justify-content-center">
                            <h1 class="modal-title" id="exampleModalLabel">Report this Post</h1>
                            <p><?php foreach ($errorsFlags as $error) {
                                    echo $error;
                                } ?></p>
                        </div>
                        <form method="post" enctype="multipart/form-data" id="flagForm">

                            <!-- code gotten from xstats on codepen and adapted -->
                            <div class="createInputs">
                                <div class="row msMargins">
                                    <div class="col-lg-4" id="flagMultiSelect">
                                        <div class="multiselect-container">
                                            <div class="multiselect-input-wrapper">
                                                <div class="multiselect-badges"></div>
                                                <input type="text" class="multiselect-search" placeholder="Select the reason for your Report">
                                                <button type="button" class="multiselect-clear" title="Clear all">
                                                    <i class="fa-solid fa-xmark fa-lg"></i>
                                                </button>
                                            </div>
                                            <div class="multiselect-dropdown">
                                                <div class="multiselect-option" data-value="AI Generated">
                                                    <input type="checkbox" class="form-check-input">
                                                    <span>AI Generated</span>
                                                </div>
                                                <div class="multiselect-option" data-value="Offensive">
                                                    <input type="checkbox" class="form-check-input">
                                                    <span>Offensive</span>
                                                </div>
                                                <div class="multiselect-option" data-value="Discriminatory">
                                                    <input type="checkbox" class="form-check-input">
                                                    <span>Discriminatory</span>
                                                </div>
                                                <div class="multiselect-option" data-value="Gore">
                                                    <input type="checkbox" class="form-check-input">
                                                    <span>Gore</span>
                                                </div>
                                                <div class="multiselect-no-results" style="display: none;">
                                                    <span class="text-muted">No results found</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="selectedValuesFlag" id="selectedValuesFlag">
                            <input type="hidden" name="postID" id="postID" value="<?= $postID ?>">

                            <div class="mb-3 createInputs">
                                <p>Please explain why you are reporting this post:</p>
                                <textarea required class="form-control" id="flagBody" name="flagBody" rows="3" placeholder="Please explain why you are reporting this post..."></textarea>
                            </div>


                            <div class="row d-flex justify-content-md-end justify-content-center">
                                <div class="col-lg-3 col-6 pe-5 pb-3">
                                    <button id="flagSubmit" type="submit" value="Report" name="report" class="flagButton">Report</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>

    <script src="../js/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>