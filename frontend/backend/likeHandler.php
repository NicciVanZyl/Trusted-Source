<?php
require_once 'config.php';
require_once 'functions.php';

// Prevent HTML/PHP warnings from corrupting JSON output
ini_set('display_errors', 0);
header('Content-Type: application/json');

if (!is_logged_in()) {
    echo json_encode(['success' => false, 'message' => 'Please log in to perform this action.']);
    exit;
}

$input  = json_decode(file_get_contents('php://input'), true);
$id     = (int)($input['id'] ?? 0);
$type   = trim($input['type'] ?? '');
$action = trim($input['action'] ?? '');

// REMOVED: print_r statements that were corrupting JSON output

// 1. Validate all accepted types in one check
$validTypes = ['vote', 'save', 'comment', 'subComment'];

if ($id <= 0 || !in_array($type, $validTypes, true) || !in_array($action, ['like', 'unlike'], true)) {
    echo json_encode([
        'success' => false,
        'message' => "Invalid parameters."
    ]);

    exit;
}

// 2. Handle Post Actions (vote / save)
if (in_array($type, ['vote', 'save'], true)) {
    $table = ($type === 'vote') ? 'votedfor' : 'saves';

    if ($action === 'like') {
        $stmt = $conn->prepare("INSERT INTO {$table} (postID, userID) VALUES (?, ?)");
    } else {
        $stmt = $conn->prepare("DELETE FROM {$table} WHERE postID = ? AND userID = ?");
    }

    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Failed to prepare statement.']);
        exit;
    }

    $stmt->bind_param("ii", $id, $_SESSION['userID']);
    $success = $stmt->execute();
    $stmt->close();

    echo json_encode(['success' => (bool)$success]);
    exit;
}

// 3. Handle Comment / Reply Actions
if (in_array($type, ['comment', 'subComment'], true)) {
    $table      = ($type === 'comment') ? 'comments' : 'replies';
    $primaryKey = ($type === 'comment') ? 'commentID' : 'replyID';
    $operator   = ($action === 'like') ? '+' : '-';

    $query = "UPDATE {$table} SET likes = GREATEST(0, likes {$operator} 1) WHERE {$primaryKey} = ?";
    $stmt  = $conn->prepare($query);

    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Failed to prepare statement.']);
        exit;
    }

    $stmt->bind_param("i", $id);
    $success = $stmt->execute();
    $stmt->close();

    echo json_encode(['success' => (bool)$success]);
    exit;
}
