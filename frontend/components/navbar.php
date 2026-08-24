<?php
require_once __DIR__ . '/../backend/config.php';
require_once __DIR__ . '/../backend/functions.php';

if (!isset($_SESSION['userID'])) {
    $profile = '../assets/placeholder images/blankProfile.png';
} else {
    $stmt = $conn->prepare("SELECT profileImage FROM users WHERE userID = ?");
    $stmt->bind_param("i", $_SESSION['userID']);
    $stmt->execute();
    $userNav = $stmt->get_result()->fetch_assoc();
    $profile = $userNav['profileImage'];
}

if ($profile == null) {
    $profile = '../assets/placeholder images/blankProfile.png';
}

$current_page = basename($_SERVER['SCRIPT_NAME']);
?>

<nav class="navbar">
    <div class="nav-logo mx-3">
        <a href="../index.php">TS</a>
    </div>
    <ul class="nav-links justify-content-between align-items-center" id="navLinks">
        <li>
            <a href="../pages/home.php" class="<?php echo ($current_page == 'home.php') ? 'active' : ''; ?>">Home</a>
        </li>
        <li>
            <a href="../pages/posts.php" class="<?php echo ($current_page == 'posts.php') ? 'active' : ''; ?>">Posts</a>
        </li>
        <li>
            <a href="../pages/archive.php" class="<?php echo ($current_page == 'archive.php') ? 'active' : ''; ?>">Archive</a>
        </li>
        <div class="d-flex ms-lg-auto flex-column flex-lg-row gap-4 align-items-center">
            <li>
                <a data-bs-toggle="modal" data-bs-target="#createModal">Create a Post</a>
            </li>
            <li>
                <a href="profile.php" class="<?php echo ($current_page == 'profile.php') ? 'active' : ''; ?> navImg"><img class="profileImageNav" src="<?php echo htmlspecialchars($profile) ?>"></a>
            </li>
        </div>
    </ul>
    <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
        <span class="bar"></span>
        <span class="bar"></span>
        <span class="bar"></span>
    </button>
</nav>