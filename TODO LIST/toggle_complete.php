
<?php
session_start();
// Set header to JSON so the JavaScript can easily read the response
header('Content-Type: application/json'); 
include 'db_connect.php';

// --- Input Validation and Security ---
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized access.']);
    exit;
}

$id = $_GET['id'] ?? '';
if (!$id) {
    http_response_code(400);
    echo json_encode(['error' => 'No task ID specified.']);
    exit;
}

$user_id = $_SESSION['user_id'];
$task_id = intval($id); 

// --- 1. Fetch current status (using the correct column name: 'status') ---
$stmt_select = $conn->prepare("SELECT status FROM tasks WHERE id=? AND user_id=?");
if (!$stmt_select) {
    http_response_code(500);
    echo json_encode(['error' => 'Prepare select failed: ' . $conn->error]);
    exit;
}
$stmt_select->bind_param("ii", $task_id, $user_id);
$stmt_select->execute();
$res = $stmt_select->get_result();

if ($res->num_rows === 0) {
    http_response_code(404);
    echo json_encode(['error' => 'Task not found or not owned by user.']);
    $stmt_select->close();
    exit;
}

$row = $res->fetch_assoc();
// Determine the new status: if current status is 'completed', set it to 'pending', otherwise set it to 'completed'.
$new_status = ($row['status'] === 'completed') ? 'pending' : 'completed'; 
$stmt_select->close();

// --- 2. Update the status (using the correct column name: 'status') ---
$stmt_update = $conn->prepare("UPDATE tasks SET status=? WHERE id=? AND user_id=?");
if (!$stmt_update) {
    http_response_code(500);
    echo json_encode(['error' => 'Prepare update failed: ' . $conn->error]);
    exit;
}
// Note: We bind a string ('s') for the status
$stmt_update->bind_param("sii", $new_status, $task_id, $user_id); 

if ($stmt_update->execute()) {
    // SUCCESS: Send HTTP 200 OK
    http_response_code(200);
    echo json_encode(['success' => true, 'new_status' => $new_status]);
} else {
    // FAILURE: Send HTTP 500 Internal Server Error
    http_response_code(500);
    echo json_encode(['error' => 'Database execution failed: ' . $stmt_update->error]);
}

$stmt_update->close();
$conn->close();
?>