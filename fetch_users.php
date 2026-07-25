<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || $_SESSION['user_type'] !== 'Admin') {
    http_response_code(403);
    echo json_encode(['error' => 'Forbidden']);
    exit;
}

$pdo = new PDO("sqlite:dmsdb.db");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (isset($_GET['user_id'])) {
    $userId = $_GET['user_id'];

    // Validate user ID
    if (filter_var($userId, FILTER_VALIDATE_INT)) {
        // Fetch the user data for editing
        $stmt = $pdo->prepare("SELECT u.id, u.name, u.email, u.Type, b.City as branch, d.DeptName as dept
                               FROM Users u
                               LEFT JOIN UsersBranch ub ON u.id = ub.user_id
                               LEFT JOIN branch b ON ub.branch = b.BCode
                               LEFT JOIN UsersDept ud ON u.id = ud.user_id
                               LEFT JOIN Departments d ON ud.dept = d.DeptCode
                               WHERE u.id = :user_id");

        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Return only the fields needed by the edit form; never expose passwords.
        if ($user) {
            echo json_encode($user);
        } else {
            echo json_encode(null); // In case the user doesn't exist
        }
    } else {
        echo json_encode(null); // Invalid user_id
    }
}
?>
