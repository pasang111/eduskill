// Start the session so we can access the logged-in user's session data
session_start();

// Load the database connection
require_once '../config/database.php';

// Only allow users with the admin role to access this page
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit();
}

$action_msg = ''; // Stores success/error messages after approve/reject actions

// Check if an enrollment action and enrollment ID were provided
if (isset($_GET['action']) && isset($_GET['id'])) {

    // Get the requested action and enrollment ID
    $action = $_GET['action'];
    $id     = intval($_GET['id']);

    // Approve the selected enrollment
    if ($action === 'approve') {

        // Update the enrollment status to approved
        $stmt = mysqli_prepare(
            $conn,
            "UPDATE enrollments SET status='approved' WHERE id=?"
        );

        // Bind the enrollment ID to the prepared statement
        mysqli_stmt_bind_param($stmt, 'i', $id);

        // Execute the update query
        mysqli_stmt_execute($stmt);

        // Display a success message to the admin
        $action_msg = '<div class="alert alert-success">
            <i class="fas fa-check-circle mr-2"></i>
            Enrollment approved. Student can now access the course.
        </div>';

    // Reject the selected enrollment
    } elseif ($action === 'reject') {

        // Update the enrollment status to rejected
        $stmt = mysqli_prepare(
            $conn,
            "UPDATE enrollments SET status='rejected' WHERE id=?"
        );

        // Bind the enrollment ID to the prepared statement
        mysqli_stmt_bind_param($stmt, 'i', $id);

        // Execute the update query
        mysqli_stmt_execute($stmt);

        // Display a rejection message to the admin
        $action_msg = '<div class="alert alert-danger">
            <i class="fas fa-times-circle mr-2"></i>
            Enrollment rejected.
        </div>';
    }
}

// Allowed enrollment status filters
$allowed_filters = ['all', 'pending', 'approved', 'rejected'];

// Get the selected filter, or use "all" if the filter is invalid
$filter = isset($_GET['filter']) && in_array($_GET['filter'], $allowed_filters)
    ? $_GET['filter']
    : 'all';

// Create the SQL WHERE condition based on the selected filter
$where = $filter !== 'all'
    ? "WHERE e.status='$filter'"
    : '';

// Retrieve enrollment information together with student,
// course, and provider details
$result = mysqli_query($conn, "
    SELECT e.id, e.status, e.enrolled_at,
           s.name as student, s.email as student_email,
           c.title as course, c.duration,
           p.org_name as provider
    FROM enrollments e
    JOIN students s ON e.student_id = s.id
    JOIN courses c ON e.course_id = c.id
    JOIN providers p ON c.provider_id = p.id
    $where
    ORDER BY e.id ASC
");

// Count the total number of enrollments
$total_e = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as c FROM enrollments")
)['c'];

// Count approved enrollments
$approved_e = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as c FROM enrollments WHERE status='approved'")
)['c'];

// Count pending enrollments
$pending_e = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as c FROM enrollments WHERE status='pending'")
)['c'];

// Count rejected enrollments
$rejected_e = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as c FROM enrollments WHERE status='rejected'")
)['c'];
