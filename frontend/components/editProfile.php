<?php
require_once dirname(__DIR__, 2) . '/vendor/autoload.php';
require_once '../backend/config.php';

use Cloudinary\Configuration\Configuration;
use Cloudinary\Api\Upload\UploadApi;
use Dotenv\Dotenv;

// Initialize Dotenv 
$dotenv = Dotenv::createImmutable(dirname(__DIR__, 2));
$dotenv->load();

// Fetch credentials securely
Configuration::instance([
    'cloud' => [
        'cloud_name' => $_ENV['CLOUDINARY_CLOUD_NAME'],
        'api_key'    => $_ENV['CLOUDINARY_API_KEY'],
        'api_secret' => $_ENV['CLOUDINARY_API_SECRET']
    ],
    'url' => [
        'secure' => true
    ]
]);

$errorsEdit = [];
//if the edit was submitted 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST["edit"])) {
    $userId = $_SESSION['userID'] ?? null; //make sure the user is logged in 

    if (!$userId) {
        $errorsEdit[] = "Unauthorized access.";
    } else {
        // get the user's password to verify it before the other data is changed 
        $stmt = $conn->prepare("SELECT password FROM users WHERE userID = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $userEdit = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        $oldPassword = $_POST['passwordOld'] ?? '';

        if (!$userEdit || !password_verify($oldPassword, $userEdit['password'])) {
            $errorsEdit[] = "Invalid current password."; //if the password isn;t valid don't save the data 
        } else {
            //otherwise get the data that's needed to make the changes to the database  
            $fields = [];
            $params = [];
            $types  = '';

            // get the inputs from the form 
            $username = trim($_POST['usernameEdit'] ?? '');
            $email    = trim($_POST['emailEdit'] ?? '');
            $bio      = trim($_POST['bioEdit'] ?? '');
            $newPass  = $_POST['passwordEdit'] ?? '';

            //if there are inputs add the data needed for the update into the string and arrays 
            if ($username !== '') {
                $fields[] = "username = ?";
                $params[] = $username;
                $types .= "s";
            }
            if ($email !== '') {
                $fields[] = "email = ?";
                $params[] = $email;
                $types .= "s";
            }
            if ($bio !== '') {
                $fields[] = "bio = ?";
                $params[] = $bio;
                $types .= "s";
            }
            //validate the password and hash it
            if ($newPass !== '') {
                if (strlen($newPass) >= 8) {
                    $fields[] = "password = ?";
                    $params[] = password_hash($newPass, PASSWORD_DEFAULT);
                    $types .= "s";
                } else {
                    $errorsEdit[] = "New password must be at least 8 characters.";
                }
            }

            // upload the image files if there are image files 
            $uploadImage = function ($fileKey) use (&$errorsEdit) {
                if (isset($_FILES[$fileKey]) && $_FILES[$fileKey]['error'] === UPLOAD_ERR_OK) {
                    $allowedTypes = ["jpg", "jpeg", "png"];
                    $fileName     = $_FILES[$fileKey]['name'];
                    $fileTmpPath  = $_FILES[$fileKey]['tmp_name'];
                    $ext          = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                    if (!in_array($ext, $allowedTypes)) {
                        $errorsEdit[] = "Invalid format for {$fileKey}. Only JPG, JPEG, and PNG allowed.";
                        return null;
                    }

                    try {
                        $uploadApi = new UploadApi();
                        $response  = $uploadApi->upload($fileTmpPath);
                        return $response['secure_url'];
                    } catch (Exception $e) {
                        $errorsEdit[] = "Upload failed for {$fileKey}: " . $e->getMessage();
                    }
                }
                return null;
            };

            // call the function to upload the image and get the url from cloadinary 
            if ($bannerUrl = $uploadImage('banner')) {
                $fields[] = "bannerImage = ?";
                $params[] = $bannerUrl;
                $types .= "s";
            }
            if ($profileUrl = $uploadImage('profile')) {
                $fields[] = "profileImage = ?";
                $params[] = $profileUrl;
                $types .= "s";
            }

            // if there are no error run the SQL 
            if (empty($errorsEdit) && !empty($fields)) {
                $sql = "UPDATE users SET " . implode(", ", $fields) . " WHERE userID = ?"; //implode makes the array a string seperated by a , because i set it to a ,
                $params[] = $userId;
                $types .= "i";

                $stmt = $conn->prepare($sql);
                $stmt->bind_param($types, ...$params);
                $stmt->execute();
                $stmt->close();

                $redirectUrl = $_SERVER['REQUEST_URI'] ?? $_SERVER['HTTP_REFERER'] ?? 'index.php';
                header("Location: " . $redirectUrl);
                exit();
            }
        }
    }
    $_SESSION["uplaodErrors"] = $errorsEdit; //set the errors for toast display 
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="main.css">
</head>

<body>

    <?php function RenderEditModal($trustRank, $username, $email)
    {
        global $errorsEdit;
    ?>
        <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
                <div class="modal-content">
                    <div class="modal-header d-flex justify-content-end align-items-center">
                        <button type="button" class="custom-close-btn" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa-solid fa-xmark fa-lg"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="d-flex flex-column align-items-center">
                            <h1 class="modal-title" id="exampleModalLabel">Edit your Profile</h1>
                            <?php if (!empty($errorsEdit)): ?>
                                <div class="w-100 mt-2">
                                    <?php foreach ($errorsEdit as $error): ?>
                                        <p class="mb-0"><?= htmlspecialchars($error) ?></p>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <form method="post" enctype="multipart/form-data" id="editForm">
                            <div class="form-floating createInputs mb-3">
                                <input type="text" class="form-control" id="usernameEdit" name="usernameEdit" value="<?= htmlspecialchars($username) ?>">
                                <label for="usernameEdit" class="floatingLabel">Username</label>
                            </div>
                            <div class="form-floating createInputs mb-3">
                                <input type="email" class="form-control" id="emailEdit" name="emailEdit" value="<?= htmlspecialchars($email) ?>">
                                <label for="emailEdit" class="floatingLabel">Email</label>
                            </div>
                            <div class="form-floating createInputs mb-3">
                                <h6 class="">Reset Password</h6>
                            </div>
                            <div class="form-floating createInputs mb-3">
                                <input type="password" class="form-control" id="passwordOld" name="passwordOld">
                                <label for="passwordOld" class="floatingLabel">Current Password (Required to Save Changes)</label>
                            </div>
                            <div class="form-floating createInputs mb-3">
                                <input type="password" class="form-control" id="passwordEdit" name="passwordEdit">
                                <label for="passwordEdit" class="floatingLabel">New Password (Leave blank to keep current)</label>
                            </div>

                            <?php if (in_array($trustRank, ["Fully Trusted", "Trusted", "Mostly Reliable"])): ?>
                                <div class="form-floating createInputs mb-3">
                                    <h6 class="">Bio</h6>
                                </div>
                                <div class="mb-3 createInputs">
                                    <textarea class="form-control" id="bioEdit" name="bioEdit" rows="3" placeholder="What's on your mind..."></textarea>
                                </div>
                                <div class="image-upload createInputs mb-3">
                                    <label for="banner">Upload Banner Image <i class="fa-solid fa-images fa-lg"></i></label>
                                    <input class="form-control" type="file" name="banner" id="banner">
                                </div>
                                <div class="image-upload createInputs mb-3">
                                    <label for="profile">Upload Profile Image <i class="fa-solid fa-images fa-lg"></i></label>
                                    <input class="form-control" type="file" name="profile" id="profile">
                                </div>
                            <?php else: ?>
                                <div class="createInputs">
                                    <p class="">You need a higher trust rank for further customization.</p>
                                </div>
                            <?php endif; ?>

                            <div class="row d-flex justify-content-md-end justify-content-center">
                                <div class="col-lg-3 col-6 pe-5 pb-3">
                                    <button id="editSubmit" type="submit" name="edit" class="flagButton">Save Changes</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>

    <script src="../js/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>