<?php

// Start the PHP session so we can access logged-in provider information.
session_start();

// Include the database connection file.
require_once '../config/database.php';

// Check whether the logged-in user is a provider.
// If not, redirect them to the login page.
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'provider') {
    header('Location: ../auth/login.php');
    exit();
}

// Get the provider's ID and name from the session.
$provider_id   = $_SESSION['user_id'];
$provider_name = $_SESSION['user_name'] ?? 'Provider';

// Get all students enrolled in courses belonging to this provider.
// The query joins enrollments, students, and courses tables
// to display student and course information.
$result = mysqli_query($conn, "
    SELECT e.id, e.status, e.enrolled_at,
           s.name as student, s.email as student_email,
           c.title as course
    FROM enrollments e
    JOIN students s ON e.student_id = s.id
    JOIN courses c ON e.course_id = c.id
    WHERE c.provider_id = $provider_id
    ORDER BY e.enrolled_at DESC
");

// Count the total number of enrollments for this provider's courses.
$total = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as c
    FROM enrollments e
    JOIN courses c ON e.course_id = c.id
    WHERE c.provider_id = $provider_id
"))['c'];

// Count the number of approved enrollments.
$approved = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as c
    FROM enrollments e
    JOIN courses c ON e.course_id = c.id
    WHERE c.provider_id = $provider_id
    AND e.status='approved'
"))['c'];

// Count the number of pending enrollments.
$pending = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as c
    FROM enrollments e
    JOIN courses c ON e.course_id = c.id
    WHERE c.provider_id = $provider_id
    AND e.status='pending'
"))['c'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <!-- Make the page responsive on mobile devices. -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Enrolled Students - EduSkill Provider</title>

    <!-- Bootstrap CSS for layout and components. -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <!-- Google Fonts used by the dashboard. -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome icons. -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- Custom CSS files. -->
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/pasang.css">
    <link rel="stylesheet" href="../css/archana.css">
</head>

<body class="dashboard-body">

<div class="dashboard-wrap">

    <!-- =========================
         SIDEBAR
         ========================= -->
    <aside class="dash-sidebar provider-sidebar">

        <!-- Website/logo section. -->
        <div class="dsb-brand">
            <a href="../index.php">
                <img src="../images/logo.png"
                     alt="Logo"
                     style="width:32px;height:32px;border-radius:8px;object-fit:cover;">

                <span class="dsb-brand-text">
                    EDU<span class="dsb-brand-accent">SKILL</span>
                </span>
            </a>
        </div>

        <!-- Shows the current user role. -->
        <div class="dsb-role-badge provider-role-badge">
            <i class="fas fa-building mr-2"></i>
            Training Provider
        </div>

        <!-- Provider navigation menu. -->
        <nav class="dsb-nav">

            <!-- Dashboard link. -->
            <a href="dashboard.php" class="dsb-link">
                <i class="fas fa-th-large"></i>
                Dashboard
            </a>

            <!-- Add course link. -->
            <a href="add_course.php" class="dsb-link">
                <i class="fas fa-plus-circle"></i>
                Add Course
            </a>

            <!-- Manage courses link. -->
            <a href="edit_course.php" class="dsb-link">
                <i class="fas fa-edit"></i>
                Manage Courses
            </a>

            <!-- Current page is marked as active. -->
            <a href="course_students.php" class="dsb-link active">
                <i class="fas fa-users"></i>
                Enrolled Students
            </a>

            <!-- Analytics page link. -->
            <a href="analytics.php" class="dsb-link">
                <i class="fas fa-chart-bar"></i>
                Analytics
            </a>

        </nav>

        <!-- =========================
             SIDEBAR BOTTOM
             ========================= -->
        <div class="dsb-bottom">

            <!-- Display the provider's first initial and name. -->
            <div class="dsb-user-info">

                <div class="dsb-avatar provider-avatar">
                    <?php echo strtoupper(substr($provider_name, 0, 1)); ?>
                </div>

                <div>
                    <strong>
                        <?php echo htmlspecialchars($provider_name); ?>
                    </strong>

                    <span>Provider</span>
                </div>

            </div>

            <!-- Logout link. -->
            <a href="../auth/logout.php" class="dsb-logout">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </a>

        </div>

    </aside>

    <!-- =========================
         MAIN CONTENT
         ========================= -->
    <main class="dash-main">

        <!-- Top section of the dashboard. -->
        <div class="dash-topbar">

            <div>

                <!-- Page title. -->
                <h4 class="dash-page-title">
                    Enrolled Students
                </h4>

                <!-- Short description of the page. -->
                <p class="dash-page-sub">
                    View students enrolled in your courses
                </p>

            </div>

        </div>

        <!-- Main dashboard content. -->
        <div class="dash-content">

            <!-- =========================
                 STATISTICS CARDS
                 ========================= -->
            <div class="row mb-4">

                <!-- Total students card. -->
                <div class="col-6 col-lg-4 mb-3">

                    <div class="dstat-card">

                        <div class="dstat-icon"
                             style="background:#dbeafe;color:#1d4ed8;">
                            <i class="fas fa-users"></i>
                        </div>

                        <div class="dstat-info">

                            <!-- Display total number of enrollments. -->
                            <h3>
                                <?php echo $total; ?>
                            </h3>

                            <p>Total Students</p>

                        </div>

                    </div>

                </div>

                <!-- Approved students card. -->
                <div class="col-6 col-lg-4 mb-3">

                    <div class="dstat-card">

                        <div class="dstat-icon"
                             style="background:#dcfce7;color:#15803d;">
                            <i class="fas fa-check-circle"></i>
                        </div>

                        <div class="dstat-info">

                            <!-- Display number of approved enrollments. -->
                            <h3>
                                <?php echo $approved; ?>
                            </h3>

                            <p>Approved</p>

                        </div>

                    </div>

                </div>

                <!-- Pending students card. -->
                <div class="col-6 col-lg-4 mb-3">

                    <div class="dstat-card">

                        <div class="dstat-icon"
                             style="background:#ffedd5;color:#c2410c;">
                            <i class="fas fa-clock"></i>
                        </div>

                        <div class="dstat-info">

                            <!-- Display number of pending enrollments. -->
                            <h3>
                                <?php echo $pending; ?>
                            </h3>

                            <p>Pending</p>

                        </div>

                    </div>

                </div>

            </div>

            <!-- =========================
                 STUDENTS TABLE
                 ========================= -->
            <div class="dash-card">

                <div class="dash-table-wrap">

                    <table class="table dash-table">

                        <!-- Table headings. -->
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Student</th>
                                <th>Email</th>
                                <th>Course</th>
                                <th>Enrolled On</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            <!--
                                Loop through each enrollment returned
                                from the database query.
                            -->
                            <?php while($e = mysqli_fetch_assoc($result)): ?>

                            <tr>

                                <!-- Enrollment ID. -->
                                <td>
                                    <?php echo $e['id']; ?>
                                </td>

                                <!-- Student name. -->
                                <td>
                                    <strong>
                                        <?php echo htmlspecialchars($e['student']); ?>
                                    </strong>
                                </td>

                                <!-- Student email. -->
                                <td>
                                    <?php echo htmlspecialchars($e['student_email']); ?>
                                </td>

                                <!-- Course title. -->
                                <td>
                                    <?php echo htmlspecialchars($e['course']); ?>
                                </td>

                                <!-- Format the enrollment date as DD Mon YYYY. -->
                                <td>
                                    <?php echo date('d M Y', strtotime($e['enrolled_at'])); ?>
                                </td>

                                <!-- Display the enrollment status. -->
                                <td>

                                    <?php if($e['status'] == 'approved'): ?>

                                        <!-- Approved status. -->
                                        <span class="status-approved">
                                            <i class="fas fa-check-circle mr-1"></i>
                                            Approved
                                        </span>

                                    <?php elseif($e['status'] == 'pending'): ?>

                                        <!-- Pending status. -->
                                        <span class="status-pending">
                                            <i class="fas fa-clock mr-1"></i>
                                            Pending
                                        </span>

                                    <?php else: ?>

                                        <!-- Rejected or other status. -->
                                        <span class="status-rejected">
                                            <i class="fas fa-times-circle mr-1"></i>
                                            Rejected
                                        </span>

                                    <?php endif; ?>

                                </td>

                            </tr>

                            <?php endwhile; ?>

                            <!--
                                If there are no enrolled students,
                                display a message instead of an empty table.
                            -->
                            <?php if(mysqli_num_rows($result) == 0): ?>

                                <tr>
                                    <td colspan="6"
                                        class="text-center text-muted py-4">
                                        No students enrolled yet.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>
        <!-- End of dash-content -->

    </main>

</div>

<!-- jQuery library required by Bootstrap. -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>

<!-- Bootstrap JavaScript. -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
