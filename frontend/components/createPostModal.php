<?php
require_once dirname(__DIR__, 2) . '/vendor/autoload.php';

use Cloudinary\Configuration\Configuration;
use Cloudinary\Api\Upload\UploadApi;

Configuration::instance([
    'cloud' => [
        'cloud_name' => 'kxpeig7f',
        'api_key'    => '481829343263535',
        'api_secret' => 'g-VWXcuALEJd4dN5b740iMIpUu4'
    ],
    'url' => [
        'secure' => true
    ]
]);

$messages = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST["submit"])) {
    // Check if files were uploaded
    if (isset($_FILES["filesToUpload"]) && is_array($_FILES["filesToUpload"]["name"])) {

        $totalFiles = count($_FILES["filesToUpload"]["name"]);
        $allowedTypes = ["jpg", "png", "jpeg", "gif", "mp4", "mov"];
        $uploadApi = new UploadApi();

        // Loop through each selected file
        for ($i = 0; $i < $totalFiles; $i++) {
            $fileName = $_FILES["filesToUpload"]["name"][$i];
            $fileTmpPath = $_FILES["filesToUpload"]["tmp_name"][$i];
            $fileError = $_FILES["filesToUpload"]["error"][$i];

            // Skip if no file was selected in this slot or an error occurred
            if ($fileError !== UPLOAD_ERR_OK) {
                $messages[] = "File '{$fileName}' failed to upload to the server.";
                continue;
            }

            $imageFileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            // Validate file format extension
            if (!in_array($imageFileType, $allowedTypes)) {
                $messages[] = "Skipped '{$fileName}': Only JPG, JPEG, PNG, GIF, MP4, and MOV files are allowed.";
                continue;
            }

            // Attempt Cloudinary upload
            try {
                $response = $uploadApi->upload($fileTmpPath);
                $imageUrl = $response['secure_url'];
                $messages[] = "Successfully uploaded '{$fileName}'! <a href='{$imageUrl}' target='_blank'>View Image</a>";
            } catch (Exception $e) {
                $messages[] = "Cloudinary Error on '{$fileName}': " . $e->getMessage();
            }
        }
    } else {
        $messages[] = "Please select valid files to upload.";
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

    <?php function RenderModal()
    { ?>

        <div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
                <div class="modal-content">
                    <div class="modal-header d-flex justify-content-end align-items-center">
                        <button type="button" class="custom-close-btn" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa-solid fa-xmark fa-lg"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="d-flex justify-content-center">
                            <h1 class="modal-title" id="exampleModalLabel">Create a Post</h1>
                        </div>
                        <form method="post" enctype="multipart/form-data">

                            <div class="form-floating createInputs mb-3">
                                <input required type="text" class="form-control " id="CreateTitle" placeholder="Title...">
                                <label for="CreateTitle" class="floatingLabel">Title</label>
                            </div>
                            <div class="mb-3 createInputs">
                                <textarea required class="form-control" id="CreateBody" rows="3" placeholder="What's on your mind..."></textarea>
                            </div>

                            <div class="image-upload createInputs">
                                <label for="filesToUpload">
                                    Upload some images
                                    <i class="fa-solid fa-images fa-lg"></i>
                                </label>
                                <input class="form-control" type="file" name="filesToUpload[]" id="filesToUpload" multiple>
                            </div>
                            <div class="createInputs">
                                <div id="previewContainer" class="row row-cols-2"></div>
                            </div>

                            <!-- code gotten from xstats on codepen and adapted -->
                            <div class="createInputs">
                                <div class="row msMargins">
                                    <div class="col-lg-4" id="modalMultiSelect">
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

                            <div class="row d-flex justify-content-md-end justify-content-center">
                                <div class="col-lg-3 col-6 pe-5 pb-3">
                                    <button id="createSubmit" type="submit" value="Upload Images" name="submit" class="loginButton">Create Post</button>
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