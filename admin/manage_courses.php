<?php

// Start the PHP session so we can check the logged-in user's role.
session_start();

// Include the database connection.
require_once '../config/database.php';

// ---------------------------------------------------------
// ADMIN ACCESS CHECK
// ---------------------------------------------------------
// Only users with the "admin" role are allowed to access
// this page. Otherwise, redirect them to the login page.
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit();
}

// Variable used to store success/warning messages after
// approving or disabling a course.
$action_msg = '';


// ---------------------------------------------------------
// COURSE ACTIONS
// ---------------------------------------------------------
// Check whether an action and course ID were passed through
// the URL, for example:
// ?action=approve&id=5
if (isset($_GET['action']) && isset($_GET['id'])) {

    // Get the requested action.
    $action = $_GET['action'];

    // Convert the course ID to an integer for safety.
    $id = intval($_GET['id']);

    // -----------------------------------------------------
    // APPROVE COURSE
    // -----------------------------------------------------
    if ($action === 'approve') {

        // Update the selected course status to approved.
        $stmt = mysqli_prepare(
            $conn,
            "UPDATE courses SET status='approved' WHERE id=?"
        );

        // Bind the course ID to the prepared statement.
        mysqli_stmt_bind_param($stmt, 'i', $id);

        // Execute the update query.
        mysqli_stmt_execute($stmt);

        // Display a success message.
        $action_msg = '
            <div class="alert alert-success">
                <i class="fas fa-check-circle mr-2"></i>
                Course approved successfully. Students can now enroll.
            </div>';
    }

    // -----------------------------------------------------
    // DISABLE / REJECT COURSE
    // -----------------------------------------------------
    elseif ($action === 'disable') {

        // Change the course status to rejected.
        $stmt = mysqli_prepare(
            $conn,
            "UPDATE courses SET status='rejected' WHERE id=?"
        );

        // Bind the course ID.
        mysqli_stmt_bind_param($stmt, 'i', $id);

        // Execute the update.
        mysqli_stmt_execute($stmt);

        // Display a warning message.
        $action_msg = '
            <div class="alert alert-warning">
                <i class="fas fa-ban mr-2"></i>
                Course has been disabled.
            </div>';
    }
}


// ---------------------------------------------------------
// COURSE FILTER
// ---------------------------------------------------------
// Define the filter values that are allowed.
// This prevents users from injecting arbitrary SQL
// through the "filter" URL parameter.
$allowed_filters = [
    'all',
    'pending',
    'approved',
    'rejected'
];

// Get the selected filter only if it exists in the whitelist.
// Otherwise, default to "all".
$filter = isset($_GET['filter']) &&
          in_array($_GET['filter'], $allowed_filters)
          ? $_GET['filter']
          : 'all';

// Default: show all courses.
$where = '';

// Add the appropriate WHERE condition based on the filter.
if ($filter === 'pending') {
    $where = "WHERE c.status='pending'";
}

if ($filter === 'approved') {
    $where = "WHERE c.status='approved'";
}

if ($filter === 'rejected') {
    $where = "WHERE c.status='rejected'";
}


// ---------------------------------------------------------
// GET COURSES
// ---------------------------------------------------------
// Retrieve courses together with:
// - Provider organization name
// - Number of enrollments for each course
//
// The subquery counts how many students are enrolled
// in each individual course.
$result = mysqli_query($conn, "
    SELECT
        c.*,
        p.org_name AS provider,

        (
            SELECT COUNT(*)
            FROM enrollments
            WHERE course_id = c.id
        ) AS enroll_count

    FROM courses c

    // Connect each course to its provider.
    JOIN providers p
        ON c.provider_id = p.id

    $where

    // Display courses in ascending ID order.
    ORDER BY c.id ASC
");


// ---------------------------------------------------------
// DASHBOARD STATISTICS
// ---------------------------------------------------------

// Count all courses.
$total_c = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS c FROM courses"
    )
)['c'];


// Count approved/active courses.
$approved_c = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS c
         FROM courses
         WHERE status='approved'"
    )
)['c'];


// Count courses waiting for admin review.
$pending_c = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS c
         FROM courses
         WHERE status='pending'"
    )
)['c'];


// Count all enrollments across all courses.
$enrolls = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS c FROM enrollments"
    )
)['c'];

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <!-- Define character encoding. -->
    <meta charset="UTF-8">

    <!-- Make the page responsive on mobile devices. -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Browser page title. -->
    <title>Manage Courses - EduSkill Admin</title>

    <!-- Bootstrap CSS for layout and responsive design. -->
    <link rel="stylesheet"
          href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <!-- Google Outfit font. -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap"
          rel="stylesheet">

    <!-- Font Awesome icons. -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- Main website stylesheet. -->
    <link rel="stylesheet" href="../css/style.css">

    <!-- Additional dashboard styling. -->
    <link rel="stylesheet" href="../css/pasang.css">

</head>

<body class="dashboard-body">

<div class="dashboard-wrap">

    <?php
    // Include the admin sidebar navigation.
    include 'sidebar.php';
    ?>

    <main class="dash-main">

        <!-- -------------------------------------------------
             TOP BAR
             ------------------------------------------------- -->
        <div class="dash-topbar">

            <div>

                <!-- Page heading. -->
                <h4 class="dash-page-title">
                    Manage Courses
                </h4>

                <!-- Short description of the page. -->
                <p class="dash-page-sub">
                    Review and approve courses submitted by training providers
                </p>

            </div>

        </div>


        <div class="dash-content">

            <!-- -------------------------------------------------
                 ACTION MESSAGE
                 -------------------------------------------------
                 Shows messages such as:
                 "Course approved successfully"
                 or
                 "Course has been disabled".
                 ------------------------------------------------- -->
            <?php echo $action_msg; ?>


            <!-- -------------------------------------------------
                 STATISTICS CARDS
                 ------------------------------------------------- -->
            <div class="row mb-4">

                <!-- Total courses -->
                <div class="col-6 col-lg-3 mb-3">

                    <div class="dstat-card">

                        <div class="dstat-icon dstat-icon-blue">
                            <i class="fas fa-book-open"></i>
                        </div>

                        <div class="dstat-info">

                            <h3>
                                <?php echo $total_c; ?>
                            </h3>

                            <p>Total Courses</p>

                        </div>

                    </div>

                </div>


                <!-- Approved courses -->
                <div class="col-6 col-lg-3 mb-3">

                    <div class="dstat-card">

                        <div class="dstat-icon dstat-icon-green">
                            <i class="fas fa-check-circle"></i>
                        </div>

                        <div class="dstat-info">

                            <h3>
                                <?php echo $approved_c; ?>
                            </h3>

                            <p>Active Courses</p>

                        </div>

                    </div>

                </div>


                <!-- Pending courses -->
                <div class="col-6 col-lg-3 mb-3">

                    <div class="dstat-card">

                        <div class="dstat-icon dstat-icon-orange">
                            <i class="fas fa-clock"></i>
                        </div>

                        <div class="dstat-info">

                            <h3>
                                <?php echo $pending_c; ?>
                            </h3>

                            <p>Pending Review</p>

                        </div>

                    </div>

                </div>


                <!-- Total enrollments -->
                <div class="col-6 col-lg-3 mb-3">

                    <div class="dstat-card">

                        <div class="dstat-icon dstat-icon-pink">
                            <i class="fas fa-users"></i>
                        </div>

                        <div class="dstat-info">

                            <h3>
                                <?php echo $enrolls; ?>
                            </h3>

                            <p>Total Enrollments</p>

                        </div>

                    </div>

                </div>

            </div>


            <!-- -------------------------------------------------
                 FILTER TABS
                 ------------------------------------------------- -->
            <div class="filter-tabs mb-4">

                <!-- Show all courses. -->
                <a href="?filter=all"
                   class="ftab <?php echo $filter === 'all' ? 'active' : ''; ?>">
                    All Courses
                </a>


                <!-- Show pending courses. -->
                <a href="?filter=pending"
                   class="ftab <?php echo $filter === 'pending' ? 'active' : ''; ?>">

                    Pending

                    <!-- Display pending count only when greater than 0. -->
                    <?php if ($pending_c > 0): ?>

                        <span class="ftab-count">
                            <?php echo $pending_c; ?>
                        </span>

                    <?php endif; ?>

                </a>


                <!-- Show approved courses. -->
                <a href="?filter=approved"
                   class="ftab <?php echo $filter === 'approved' ? 'active' : ''; ?>">
                    Approved
                </a>


                <!-- Show rejected/disabled courses. -->
                <a href="?filter=rejected"
                   class="ftab <?php echo $filter === 'rejected' ? 'active' : ''; ?>">
                    Disabled
                </a>

            </div>


            <!-- -------------------------------------------------
                 COURSE TABLE
                 ------------------------------------------------- -->
            <div class="dash-card">

                <div class="dash-table-wrap">

                    <table class="table dash-table">

                        <!-- Table headings -->
                        <thead>

                            <tr>

                                <th>#</th>
                                <th>Course Title</th>
                                <th>Provider</th>
                                <th>Category</th>
                                <th>Duration</th>
                                <th>Enrollments</th>
                                <th>Status</th>
                                <th>Action</th>

                            </tr>

                        </thead>


                        <tbody>

                            <?php
                            // Loop through every course returned by the query.
                            while ($c = mysqli_fetch_assoc($result)):
                            ?>

                            <tr>

                                <!-- Course ID -->
                                <td>
                                    <?php echo $c['id']; ?>
                                </td>


                                <!-- Course title and short description -->
                                <td>

                                    <strong>
                                        <?php
                                        // Escape the title to prevent XSS.
                                        echo htmlspecialchars($c['title']);
                                        ?>
                                    </strong>

                                    <?php if (!empty($c['description'])): ?>

                                        <br>

                                        <small class="text-muted">

                                            <?php
                                            // Display only the first 50 characters
                                            // of the description.
                                            echo htmlspecialchars(
                                                substr($c['description'], 0, 50)
                                            );
                                            ?>...

                                        </small>

                                    <?php endif; ?>

                                </td>


                                <!-- Provider name -->
                                <td>
                                    <?php
                                    echo htmlspecialchars($c['provider']);
                                    ?>
                                </td>


                                <!-- Course category -->
                                <td>
                                    <?php
                                    echo htmlspecialchars($c['category']);
                                    ?>
                                </td>


                                <!-- Course duration -->
                                <td>
                                    <?php
                                    echo htmlspecialchars($c['duration']);
                                    ?>
                                </td>


                                <!-- Number of enrollments -->
                                <td>
                                    <?php
                                    echo $c['enroll_count'];
                                    ?>
                                </td>


                                <!-- -------------------------------------------------
                                     COURSE STATUS
                                     ------------------------------------------------- -->
                                <td>

                                    <?php if ($c['status'] === 'approved'): ?>

                                        <!-- Approved courses are shown as Active. -->
                                        <span class="status-approved">
                                            Active
                                        </span>

                                    <?php elseif ($c['status'] === 'pending'): ?>

                                        <!-- Courses waiting for admin review. -->
                                        <span class="status-pending">
                                            Pending
                                        </span>

                                    <?php else: ?>

                                        <!-- Rejected courses are shown as Disabled. -->
                                        <span class="status-rejected">
                                            Disabled
                                        </span>

                                    <?php endif; ?>

                                </td>


                                <!-- -------------------------------------------------
                                     COURSE ACTION BUTTONS
                                     ------------------------------------------------- -->
                                <td>

                                    <?php if ($c['status'] === 'pending'): ?>

                                        <!-- Approve pending course -->
                                        <a href="?action=approve&id=<?php echo $c['id']; ?>&filter=<?php echo $filter; ?>"
                                           class="btn-approve"
                                           onclick="return confirm('Approve this course?')">

                                            <i class="fas fa-check mr-1"></i>
                                            Approve

                                        </a>


                                        <!-- Reject pending course -->
                                        <a href="?action=disable&id=<?php echo $c['id']; ?>&filter=<?php echo $filter; ?>"
                                           class="btn-reject ml-1"
                                           onclick="return confirm('Reject this course?')">

                                            <i class="fas fa-times mr-1"></i>
                                            Reject

                                        </a>


                                    <?php elseif ($c['status'] === 'approved'): ?>

                                        <!-- Disable an active course -->
                                        <a href="?action=disable&id=<?php echo $c['id']; ?>&filter=<?php echo $filter; ?>"
                                           class="btn-reject"
                                           onclick="return confirm('Disable this course?')">

                                            <i class="fas fa-ban mr-1"></i>
                                            Disable

                                        </a>


                                    <?php else: ?>

                                        <!-- Re-enable a disabled course -->
                                        <a href="?action=approve&id=<?php echo $c['id']; ?>&filter=<?php echo $filter; ?>"
                                           class="btn-approve"
                                           onclick="return confirm('Re-enable this course?')">

                                            <i class="fas fa-check mr-1"></i>
                                            Enable

                                        </a>

                                    <?php endif; ?>

                                </td>

                            </tr>

                            <?php endwhile; ?>


                            <!-- -------------------------------------------------
                                 NO COURSES FOUND
                                 ------------------------------------------------- -->
                            <?php if (mysqli_num_rows($result) == 0): ?>

                                <tr>

                                    <td colspan="8"
                                        class="text-center text-muted py-4">

                                        No courses found

                                    </td>

                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </main>

</div>


<!-- ---------------------------------------------------------
     JAVASCRIPT LIBRARIES
     --------------------------------------------------------- -->

<!-- jQuery library -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>

<!-- Bootstrap JavaScript -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
