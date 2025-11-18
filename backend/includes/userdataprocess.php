<?php
// Include the configuration and helper functions
require_once 'config.php';

// 1. SECURITY CHECK: Ensure only logged-in administrators can access this file
require_login();
require_admin();

// Set default response header to JSON
header('Content-Type: application/json');

// Function to handle the response and exit
function send_response(bool $success, string $message, array $data = []): void
{
    echo json_encode(['success' => $success, 'message' => $message, 'data' => $data]);
    exit();
}

// 2. Determine the action based on the request method and action parameter
// Use the Null Coalescing Operator for concise input checking
$action = sanitize_input($_REQUEST['action'] ?? '');

// --- ACTION HANDLERS ---

/**
 * Fetches all users (excluding password) from the database.
 * @param mysqli $conn
 */
function fetch_users(mysqli $conn): void
{
    // Prepared statement is not strictly necessary for SELECT * FROM users (no user input), 
    // but using prepare is good practice if filtering or sorting were involved.
    $sql = "SELECT id, username, role, created_at FROM users ORDER BY created_at DESC";
    $result = $conn->query($sql);

    if ($result === false) {
        // Log the error for debugging, but send a generic message to the client
        error_log("DB Error fetching users: " . $conn->error);
        send_response(false, 'Database error occurred while fetching users.');
    }

    $users = $result->fetch_all(MYSQLI_ASSOC);
    send_response(true, 'Users fetched successfully.', $users);
}

/**
 * Handles adding a new user or updating an existing user.
 * @param mysqli $conn
 */
function add_or_update_user(mysqli $conn): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        send_response(false, 'Invalid request method for saving user.');
    }

    // Use Null Coalescing Operator for cleaner input retrieval
    $userId = sanitize_input($_POST['user-id'] ?? '');
    $username = sanitize_input($_POST['username'] ?? '');
    $password = $_POST['password'] ?? ''; // Keep raw for hashing/checking
    $role = sanitize_input($_POST['role'] ?? '');

    if (empty($username) || empty($role)) {
        send_response(false, 'Username and Role are required.');
    }

    $is_update = !empty($userId);

    if ($is_update) {
        // --- UPDATE USER ---
        if (!empty($password)) {
            // Update username, role, and password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET username = ?, password = ?, role = ? WHERE id = ?");
            if (!$stmt) {
                error_log("DB Error preparing update (with password): " . $conn->error);
                send_response(false, 'Failed to prepare update statement.');
            }
            $stmt->bind_param("sssi", $username, $hashed_password, $role, $userId);
        } else {
            // Update username and role only
            $stmt = $conn->prepare("UPDATE users SET username = ?, role = ? WHERE id = ?");
            if (!$stmt) {
                error_log("DB Error preparing update (no password): " . $conn->error);
                send_response(false, 'Failed to prepare update statement.');
            }
            $stmt->bind_param("ssi", $username, $role, $userId);
        }

        if ($stmt->execute()) {
            send_response(true, 'User updated successfully.');
        } else {
            error_log("DB Error executing update: " . $stmt->error);
            send_response(false, 'Error updating user: ' . $stmt->error);
        }
        $stmt->close();

    } else {
        // --- ADD NEW USER ---
        if (empty($password)) {
            send_response(false, 'Password is required for new users.');
        }

        // 1. Check if username already exists
        $check_stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        if (!$check_stmt) {
            error_log("DB Error preparing username check: " . $conn->error);
            send_response(false, 'Failed to prepare user check.');
        }
        $check_stmt->bind_param("s", $username);
        $check_stmt->execute();
        $check_stmt->store_result();

        if ($check_stmt->num_rows > 0) {
            $check_stmt->close();
            send_response(false, 'Username already exists.');
        }
        $check_stmt->close();

        // 2. Insert new user
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $created_at = date('Y-m-d H:i:s');
        $stmt = $conn->prepare("INSERT INTO users (username, password, role, created_at) VALUES (?, ?, ?, ?)");

        if (!$stmt) {
            error_log("DB Error preparing insert statement: " . $conn->error);
            send_response(false, 'Failed to prepare insert statement.');
        }

        $stmt->bind_param("ssss", $username, $hashed_password, $role, $created_at);

        if ($stmt->execute()) {
            send_response(true, 'User added successfully.');
        } else {
            error_log("DB Error executing insert: " . $stmt->error);
            send_response(false, 'Error adding user: ' . $stmt->error);
        }
        $stmt->close();
    }
}

/**
 * Handles the deletion of a user record.
 * @param mysqli $conn
 */
function delete_user(mysqli $conn): void
{
    $userId = sanitize_input($_REQUEST['id'] ?? '');

    if (empty($userId)) {
        send_response(false, 'User ID is required for deletion.');
    }

    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");

    if (!$stmt) {
        error_log("DB Error preparing delete statement: " . $conn->error);
        send_response(false, 'Failed to prepare delete statement.');
    }

    $stmt->bind_param("i", $userId); // Assuming ID is an integer

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            send_response(true, 'User deleted successfully.');
        } else {
            send_response(false, 'No user found with the given ID.');
        }
    } else {
        error_log("DB Error executing delete: " . $stmt->error);
        send_response(false, 'Error deleting user: ' . $stmt->error);
    }
    $stmt->close();
}

// 3. Main Action Router
switch ($action) {
    case 'fetch':
        fetch_users($conn);
        break;
    case 'save':
        add_or_update_user($conn);
        break;
    case 'delete':
        delete_user($conn);
        break;
    default:
        // If no valid action is provided
        send_response(false, 'Invalid action specified.');
        break;
}

// Close the database connection
$conn->close();

?>