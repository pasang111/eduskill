<?php

// Start the session
session_start();

// Connect to the database
require_once '../config/database.php';

// Check if the logged-in user is a provider
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'provider') {
    header('Location: ../auth/login.php');
    exit();
}

// Get provider information from session
$provider_id   = $_SESSION['user_id'];
$provider_name = $_SESSION['user_name'] ?? 'Provider';

// Initialize success and error messages
$success = '';
$error   = '';

// Check if the form has been submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Get and clean form input values
    $title       = trim($_POST['title'] ?? '');
    $category    = trim($_POST['category'] ?? '');
    $duration    = trim($_POST['duration'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price       = floatval($_POST['price'] ?? 0);
    $max_students = intval($_POST['max_students'] ?? 30);

    // Check if all required fields are filled
    if (empty($title) || empty($category) || empty($duration) || empty($description)) {

        // Display an error message if any required field is empty
        $error = 'Please fill in all required fields.';

    } else {

        // Prepare SQL query to insert the new course
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO courses 
            (provider_id, title, category, duration, description, price, max_students, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')"
        );

        // Bind the form values to the SQL query
        mysqli_stmt_bind_param(
            $stmt,
            'issssdi',
            $provider_id,
            $title,
            $category,
            $duration,
            $description,
            $price,
            $max_students
        );

        // Execute the SQL query
        if (mysqli_stmt_execute($stmt)) {

            // Show success message when the course is added
            $success = 'Course "' . $title . '" added successfully and is pending admin approval.';

        } else {

            // Show error message if the query fails
            $error = 'Something went wrong. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <!-- Page character encoding -->
    <meta charset="UTF-8">

    <!-- Make the page responsive on different devices -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Page title -->
    <title>Add Course - EduSkill Provider</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- Custom CSS files -->
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/pasang.css">
    <link rel="stylesheet" href="../css/archana.css">

</head>

<body class="dashboard-body">

<!-- Main dashboard wrapper -->
<div class="dashboard-wrap">

    <!-- =========================
         SIDEBAR
         ========================= -->
    <aside class="dash-sidebar provider-sidebar">

        <!-- Website logo and name -->
        <div class="dsb-brand">
            <a href="../index.php">

                <!-- Logo image -->
                <img 
                    src="../images/logo.png" 
                    alt="Logo" 
                    style="width:32px;height:32px;border-radius:8px;object-fit:cover;"
                >

                <!-- Website name -->
                <span class="dsb-brand-text">
                    EDU<span class="dsb-brand-accent">SKILL</span>
                </span>

            </a>
        </div>

        <!-- Display the user's role -->
        <div class="dsb-role-badge provider-role-badge">
            <i class="fas fa-building mr-2"></i>
            Training Provider
        </div>

        <!-- Sidebar navigation -->
        <nav class="dsb-nav">

            <!-- Dashboard link -->
            <a href="dashboard.php" class="dsb-link">
                <i class="fas fa-th-large"></i>
                Dashboard
            </a>

            <!-- Add course link -->
            <a href="add_course.php" class="dsb-link active">
                <i class="fas fa-plus-circle"></i>
                Add Course
            </a>

            <!-- Manage courses link -->
            <a href="edit_course.php" class="dsb-link">
                <i class="fas fa-edit"></i>
                Manage Courses
            </a>

            <!-- Enrolled students link -->
            <a href="course_students.php" class="dsb-link">
                <i class="fas fa-users"></i>
                Enrolled Students
            </a>

            <!-- Analytics link -->
            <a href="analytics.php" class="dsb-link">
                <i class="fas fa-chart-bar"></i>
                Analytics
            </a>

        </nav>

        <!-- Sidebar bottom section -->
        <div class="dsb-bottom">

            <!-- Display provider information -->
            <div class="dsb-user-info">

                <!-- Provider avatar using first letter of name -->
                <div class="dsb-avatar provider-avatar">
                    <?php echo strtoupper(substr($provider_name, 0, 1)); ?>
                </div>

                <!-- Provider name and role -->
                <div>
                    <strong>
                        <?php echo htmlspecialchars($provider_name); ?>
                    </strong>
                    <span>Provider</span>
                </div>

            </div>

            <!-- Logout button -->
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

        <!-- Page heading -->
        <div class="dash-topbar">

            <div>

                <!-- Page title -->
                <h4 class="dash-page-title">
                    Add New Course
                </h4>

                <!-- Short description -->
                <p class="dash-page-sub">
                    Fill in the details to list a new course
                </p>

            </div>

        </div>


        <!-- =========================
             SUCCESS AND ERROR MESSAGES
             ========================= -->

        <!-- Display error message -->
        <?php if($error): ?>

            <div class="alert alert-danger">
                <?php echo $error; ?>
            </div>

        <?php endif; ?>


        <!-- Display success message -->
        <?php if($success): ?>

            <div class="alert alert-success">
                <i class="fas fa-check-circle mr-2"></i>
                <?php echo $success; ?>
            </div>

        <?php endif; ?>


        <!-- Course form and information section -->
        <div class="row">

            <!-- =========================
                 COURSE FORM
                 ========================= -->
            <div class="col-lg-8">

                <!-- Card containing the form -->
                <div class="dash-card p-4">

                    <!-- Course submission form -->
                    <form method="POST" action="">

                        <!-- Course title -->
                        <div class="form-group">

                            <label class="cf-label">
                                Course Title
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                name="title"
                                class="form-control cf-input"
                                placeholder="e.g. Full Stack Web Development"
                                value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>"
                                required
                            >

                        </div>


                        <!-- Category and duration row -->
                        <div class="row">

                            <!-- Course category -->
                            <div class="col-md-6">

                                <div class="form-group">

                                    <label class="cf-label">
                                        Category
                                        <span class="text-danger">*</span>
                                    </label>

                                    <!-- Category selection -->
                                    <select
                                        name="category"
                                        class="form-control cf-input"
                                        required
                                    >

                                        <option value="">
                                            Select category
                                        </option>

                                        <option>Programming</option>
                                        <option>Data Science</option>
                                        <option>Design</option>
                                        <option>Business</option>
                                        <option>Healthcare</option>
                                        <option>Languages</option>

                                    </select>

                                </div>

                            </div>


                            <!-- Course duration -->
                            <div class="col-md-6">

                                <div class="form-group">

                                    <label class="cf-label">
                                        Duration
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        name="duration"
                                        class="form-control cf-input"
                                        placeholder="e.g. 8 Weeks"
                                        value="<?php echo htmlspecialchars($_POST['duration'] ?? ''); ?>"
                                        required
                                    >

                                </div>

                            </div>

                        </div>


                        <!-- Course description -->
                        <div class="form-group">

                            <label class="cf-label">
                                Description
                                <span class="text-danger">*</span>
                            </label>

                            <textarea
                                name="description"
                                class="form-control cf-input"
                                rows="5"
                                placeholder="Describe what students will learn..."
                                required
                            ><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>

                        </div>


                        <!-- Price and maximum students row -->
                        <div class="row">

                            <!-- Course price -->
                            <div class="col-md-6">

                                <div class="form-group">

                                    <label class="cf-label">
                                        Price (RM)
                                    </label>

                                    <input
                                        type="number"
                                        name="price"
                                        class="form-control cf-input"
                                        placeholder="e.g. 500"
                                        value="<?php echo htmlspecialchars($_POST['price'] ?? ''); ?>"
                                    >

                                </div>

                            </div>


                            <!-- Maximum number of students -->
                            <div class="col-md-6">

                                <div class="form-group">

                                    <label class="cf-label">
                                        Max Students
                                    </label>

                                    <input
                                        type="number"
                                        name="max_students"
                                        class="form-control cf-input"
                                        placeholder="e.g. 30"
                                        value="<?php echo htmlspecialchars($_POST['max_students'] ?? '30'); ?>"
                                    >

                                </div>

                            </div>

                        </div>


                        <!-- Submit button -->
                        <button type="submit" class="btn-main">
                            <i class="fas fa-plus-circle mr-2"></i>
                            Add Course
                        </button>

                        <!-- Cancel button -->
                        <a
                            href="dashboard.php"
                            class="btn btn-outline-secondary ml-2"
                            style="border-radius:8px;"
                        >
                            Cancel
                        </a>

                    </form>

                </div>

            </div>


            <!-- =========================
                 INFORMATION SECTION
                 ========================= -->
            <div class="col-lg-4">

                <!-- Important notes card -->
                <div class="course-add-info">

                    <h6>
                        <i class="fas fa-info-circle mr-2"></i>
                        Important Notes
                    </h6>

                    <!-- Course information -->
                    <ul>

                        <li>
                            Course will be listed as
                            <strong>Pending</strong>
                            until approved by admin.
                        </li>

                        <li>
                            Students can only enroll after approval.
                        </li>

                        <li>
                            Make sure all information is accurate.
                        </li>

                        <li>
                            You can edit details after submission.
                        </li>

                    </ul>

                </div>

            </div>

        </div>

    </main>

</div>


<!-- =========================
     JAVASCRIPT FILES
     ========================= -->

<!-- jQuery library -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>

<!-- Bootstrap JavaScript -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
