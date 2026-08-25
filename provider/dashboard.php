<?php
session_start();
require_once '../config/database.php';

/*
 * Commit Message:
 * "Add provider dashboard with course and enrollment statistics"
 */

// Check if the logged-in user is a training provider
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'provider') {
    header('Location: ../auth/login.php');
    exit();
}

// Get provider information from session
$provider_id   = $_SESSION['user_id'];
$provider_name = $_SESSION['user_name'] ?? 'Provider';

// --------------------------------------------------
// Get Provider Dashboard Statistics
// --------------------------------------------------

// Count total courses created by this provider
$total_courses = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) as c
         FROM courses
         WHERE provider_id=$provider_id"
    )
)['c'];

// Count total enrollments across the provider's courses
$total_enrollments = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) as c
         FROM enrollments e
         JOIN courses c ON e.course_id=c.id
         WHERE c.provider_id=$provider_id"
    )
)['c'];

// Count pending enrollments
$pending_enrollments = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) as c
         FROM enrollments e
         JOIN courses c ON e.course_id=c.id
         WHERE c.provider_id=$provider_id
         AND e.status='pending'"
    )
)['c'];

// Count approved enrollments
$approved_enrollments = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) as c
         FROM enrollments e
         JOIN courses c ON e.course_id=c.id
         WHERE c.provider_id=$provider_id
         AND e.status='approved'"
    )
)['c'];

// --------------------------------------------------
// Get Provider Courses
// --------------------------------------------------

// Get the latest five courses created by the provider
// and count the number of enrollments for each course
$courses_result = mysqli_query(
    $conn,
    "SELECT c.*,
            (
                SELECT COUNT(*)
                FROM enrollments
                WHERE course_id=c.id
            ) as enroll_count
     FROM courses c
     WHERE c.provider_id=$provider_id
     ORDER BY c.created_at DESC
     LIMIT 5"
);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Provider Dashboard - EduSkill</title>

    <!-- Bootstrap CSS -->
    <link
        rel="stylesheet"
        href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"
    >

    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <!-- Font Awesome -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
    >

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/pasang.css">
    <link rel="stylesheet" href="../css/archana.css">
</head>

<body class="dashboard-body">

<div class="dashboard-wrap">

    <!-- ==========================================
         SIDEBAR
    =========================================== -->
    <aside class="dash-sidebar provider-sidebar">

        <!-- Brand / Logo -->
        <div class="dsb-brand">
            <a href="../index.php">

                <img
                    src="../images/logo.png"
                    alt="Logo"
                    style="
                        width:32px;
                        height:32px;
                        border-radius:8px;
                        object-fit:cover;
                    "
                >

                <span class="dsb-brand-text">
                    EDU<span class="dsb-brand-accent">SKILL</span>
                </span>

            </a>
        </div>

        <!-- Provider Role -->
        <div class="dsb-role-badge provider-role-badge">
            <i class="fas fa-building mr-2"></i>
            Training Provider
        </div>

        <!-- Navigation -->
        <nav class="dsb-nav">

            <!-- Dashboard -->
            <a
                href="dashboard.php"
                class="dsb-link active"
            >
                <i class="fas fa-th-large"></i>
                Dashboard
            </a>

            <!-- Add Course -->
            <a
                href="add_course.php"
                class="dsb-link"
            >
                <i class="fas fa-plus-circle"></i>
                Add Course
            </a>

            <!-- Manage Courses -->
            <a
                href="edit_course.php"
                class="dsb-link"
            >
                <i class="fas fa-edit"></i>
                Manage Courses
            </a>

            <!-- Enrolled Students -->
            <a
                href="course_students.php"
                class="dsb-link"
            >
                <i class="fas fa-users"></i>
                Enrolled Students

                <?php if ($pending_enrollments > 0): ?>

                    <span class="dsb-badge">
                        <?php echo $pending_enrollments; ?>
                    </span>

                <?php endif; ?>

            </a>

            <!-- Analytics -->
            <a
                href="analytics.php"
                class="dsb-link"
            >
                <i class="fas fa-chart-bar"></i>
                Analytics
            </a>

        </nav>

        <!-- Sidebar Bottom -->
        <div class="dsb-bottom">

            <!-- Provider User Information -->
            <div class="dsb-user-info">

                <div class="dsb-avatar provider-avatar">
                    <?php
                    echo strtoupper(
                        substr($provider_name, 0, 1)
                    );
                    ?>
                </div>

                <div>
                    <strong>
                        <?php
                        echo htmlspecialchars($provider_name);
                        ?>
                    </strong>

                    <span>
                        Provider
                    </span>
                </div>

            </div>

            <!-- Logout -->
            <a
                href="../auth/logout.php"
                class="dsb-logout"
            >
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </a>

        </div>

    </aside>


    <!-- ==========================================
         MAIN CONTENT
    =========================================== -->
    <main class="dash-main">

        <!-- Top Bar -->
        <div class="dash-topbar">

            <div>

                <h4 class="dash-page-title">
                    Provider Dashboard
                </h4>

                <p class="dash-page-sub">
                    Welcome back,
                    <?php
                    echo htmlspecialchars($provider_name);
                    ?>!
                </p>

            </div>

            <!-- Add New Course Button -->
            <div class="dash-topbar-right">

                <a
                    href="add_course.php"
                    class="btn-dash-primary btn-dash-green"
                >
                    <i class="fas fa-plus mr-1"></i>
                    Add New Course
                </a>

            </div>

        </div>


        <!-- Dashboard Content -->
        <div class="dash-content">

            <!-- ==========================================
                 STATISTICS CARDS
            =========================================== -->
            <div class="row mb-4">

                <!-- Total Courses -->
                <div class="col-6 col-lg-3 mb-3">

                    <div class="dstat-card">

                        <div
                            class="dstat-icon"
                            style="
                                background:#dcfce7;
                                color:#15803d;
                            "
                        >
                            <i class="fas fa-book-open"></i>
                        </div>

                        <div class="dstat-info">

                            <h3>
                                <?php
                                echo $total_courses;
                                ?>
                            </h3>

                            <p>
                                My Courses
                            </p>

                        </div>

                    </div>

                </div>


                <!-- Total Enrollments -->
                <div class="col-6 col-lg-3 mb-3">

                    <div class="dstat-card">

                        <div
                            class="dstat-icon"
                            style="
                                background:#dbeafe;
                                color:#1d4ed8;
                            "
                        >
                            <i class="fas fa-users"></i>
                        </div>

                        <div class="dstat-info">

                            <h3>
                                <?php
                                echo $total_enrollments;
                                ?>
                            </h3>

                            <p>
                                Total Enrollments
                            </p>

                        </div>

                    </div>

                </div>


                <!-- Pending Enrollments -->
                <div class="col-6 col-lg-3 mb-3">

                    <div class="dstat-card">

                        <div
                            class="dstat-icon"
                            style="
                                background:#ffedd5;
                                color:#c2410c;
                            "
                        >
                            <i class="fas fa-clock"></i>
                        </div>

                        <div class="dstat-info">

                            <h3>
                                <?php
                                echo $pending_enrollments;
                                ?>
                            </h3>

                            <p>
                                Pending
                            </p>

                        </div>

                    </div>

                </div>


                <!-- Approved Enrollments -->
                <div class="col-6 col-lg-3 mb-3">

                    <div class="dstat-card">

                        <div
                            class="dstat-icon"
                            style="
                                background:#dcfce7;
                                color:#15803d;
                            "
                        >
                            <i class="fas fa-check-circle"></i>
                        </div>

                        <div class="dstat-info">

                            <h3>
                                <?php
                                echo $approved_enrollments;
                                ?>
                            </h3>

                            <p>
                                Approved
                            </p>

                        </div>

                    </div>

                </div>

            </div>


            <!-- ==========================================
                 MY COURSES
            =========================================== -->
            <div class="dash-card">

                <!-- Card Header -->
                <div class="dash-card-head">

                    <h5>
                        My Courses
                    </h5>

                    <a
                        href="add_course.php"
                        class="dash-card-link"
                    >
                        + Add Course
                    </a>

                </div>


                <!-- Courses Table -->
                <div class="dash-table-wrap">

                    <table class="table dash-table">

                        <thead>

                            <tr>
                                <th>#</th>
                                <th>Course Title</th>
                                <th>Category</th>
                                <th>Duration</th>
                                <th>Enrollments</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php while ($c = mysqli_fetch_assoc($courses_result)): ?>

                                <tr>

                                    <!-- Course ID -->
                                    <td>
                                        <?php
                                        echo $c['id'];
                                        ?>
                                    </td>


                                    <!-- Course Title -->
                                    <td>

                                        <strong>
                                            <?php
                                            echo htmlspecialchars(
                                                $c['title']
                                            );
                                            ?>
                                        </strong>

                                    </td>


                                    <!-- Category -->
                                    <td>
                                        <?php
                                        echo htmlspecialchars(
                                            $c['category']
                                        );
                                        ?>
                                    </td>


                                    <!-- Duration -->
                                    <td>
                                        <?php
                                        echo htmlspecialchars(
                                            $c['duration']
                                        );
                                        ?>
                                    </td>


                                    <!-- Enrollment Count -->
                                    <td>
                                        <?php
                                        echo $c['enroll_count'];
                                        ?>
                                    </td>


                                    <!-- Course Status -->
                                    <td>

                                        <?php if ($c['status'] == 'approved'): ?>

                                            <span class="status-approved">
                                                Active
                                            </span>

                                        <?php elseif ($c['status'] == 'pending'): ?>

                                            <span class="status-pending">
                                                Pending
                                            </span>

                                        <?php else: ?>

                                            <span class="status-rejected">
                                                Rejected
                                            </span>

                                        <?php endif; ?>

                                    </td>


                                    <!-- Course Actions -->
                                    <td>

                                        <!-- Edit Course -->
                                        <a
                                            href="add_course.php?edit=<?php echo $c['id']; ?>"
                                            class="btn-course-edit"
                                        >
                                            <i class="fas fa-edit mr-1"></i>
                                            Edit
                                        </a>


                                        <!-- Delete Course -->
                                        <a
                                            href="delete_course.php?id=<?php echo $c['id']; ?>"
                                            class="btn-course-delete ml-1"
                                            onclick="return confirmDelete(<?php echo $c['id']; ?>)"
                                        >
                                            <i class="fas fa-trash mr-1"></i>
                                            Delete
                                        </a>

                                    </td>

                                </tr>

                            <?php endwhile; ?>


                            <!-- No Courses Message -->
                            <?php if (mysqli_num_rows($courses_result) == 0): ?>

                                <tr>

                                    <td
                                        colspan="7"
                                        class="text-center text-muted py-4"
                                    >
                                        No courses yet.

                                        <a href="add_course.php">
                                            Add your first course
                                        </a>.
                                    </td>

                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>
        <!-- End dash-content -->

    </main>

</div>


<!-- ==========================================
     JAVASCRIPT
=========================================== -->

<!-- jQuery -->
<script
    src="https://code.jquery.com/jquery-3.5.1.slim.min.js"
></script>

<!-- Bootstrap JS -->
<script
    src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"
></script>

<!-- Custom JavaScript -->
<script src="../js/archana.js"></script>

</body>
</html>
