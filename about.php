<?php
// About page starts here
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Basic page configuration -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Page title -->
    <title>About - EduSkill</title>

    <!-- Bootstrap CSS framework -->
    <link rel="stylesheet"
          href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Fraunces:ital,wght@0,400;0,700;1,400;1,700&display=swap"
          rel="stylesheet">

    <!-- Font Awesome icons -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- Custom website stylesheet -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<?php
// Include the common navigation bar
include 'includes/navbar.php';
?>

<!-- =========================
     HERO SECTION
     ========================= -->
<section class="page-hero">
    <div class="container">
        <div class="row align-items-center">

            <!-- Hero text/content -->
            <div class="col-lg-6">

                <!-- Section label -->
                <span class="sec-tag">About EduSkill</span>

                <!-- Main page heading -->
                <h1 class="page-hero-h">
                    Empowering Malaysia's Workforce
                    <em>One Course at a Time</em>
                </h1>

                <!-- Introduction to EduSkill -->
                <p class="page-hero-p">
                    An initiative by the Ministry of Human Resources to connect
                    learners with certified training providers across Malaysia —
                    making upskilling simple, transparent, and accessible.
                </p>

                <!-- Student registration button -->
                <a href="auth/signup_student.php" class="btn-main">
                    Join EduSkill
                    <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>

            <!-- Hero image and statistics -->
            <div class="col-lg-6 mt-4 mt-lg-0">
                <div class="about-hero-img">

                    <!-- Main hero image -->
                    <img src="images/studentlearning.jpg"
                         alt="Students learning">

                    <!-- Statistics displayed below the image -->
                    <div class="about-stat-strip">

                        <!-- Number of students -->
                        <div class="ass-item">
                            <strong>10,000+</strong>
                            <span>Students</span>
                        </div>

                        <!-- Divider -->
                        <div class="ass-div"></div>

                        <!-- Number of training providers -->
                        <div class="ass-item">
                            <strong>200+</strong>
                            <span>Providers</span>
                        </div>

                        <!-- Divider -->
                        <div class="ass-div"></div>

                        <!-- Number of states -->
                        <div class="ass-item">
                            <strong>13</strong>
                            <span>States</span>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- =========================
     MISSION SECTION
     ========================= -->
<section class="sec-pad bg-white">
    <div class="container">
        <div class="row align-items-center">

            <!-- Mission text -->
            <div class="col-lg-6 mb-4 mb-lg-0">

                <!-- Section label -->
                <span class="sec-tag">Our Mission</span>

                <!-- Mission heading -->
                <h2 class="sec-title">
                    Bridging Malaysia's Skills Gap
                </h2>

                <!-- Mission description -->
                <p class="sec-sub mb-3">
                    With the increasing demand for upskilling and reskilling,
                    many professionals are seeking short courses, workshops,
                    and certification programmes offered by local training providers.
                </p>

                <p class="sec-sub mb-4">
                    EduSkill makes this simple — learners can browse courses,
                    enroll online, and get certified by verified training providers,
                    all through one platform.
                </p>

                <!-- List of mission objectives -->
                <div class="mission-pts">

                    <!-- Objective 1 -->
                    <div class="mpt">
                        <i class="fas fa-check-circle"></i>
                        <span>
                            All providers verified by the Ministry of Human Resources
                        </span>
                    </div>

                    <!-- Objective 2 -->
                    <div class="mpt">
                        <i class="fas fa-check-circle"></i>
                        <span>
                            Transparent enrollment and approval process
                        </span>
                    </div>

                    <!-- Objective 3 -->
                    <div class="mpt">
                        <i class="fas fa-check-circle"></i>
                        <span>
                            Accessible to all Malaysians regardless of background
                        </span>
                    </div>

                </div>
            </div>

            <!-- Mission image -->
            <div class="col-lg-6">
                <div class="mission-img">

                    <!-- Training session image -->
                    <img src="images/Trainingsession.jpg"
                         alt="Training session">

                    <!-- Approval badge -->
                    <div class="mission-badge">
                        <i class="fas fa-award mr-2"></i>
                        Ministry Approved
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>


<!-- =========================
     VISION SECTION
     ========================= -->
<section class="sec-pad bg-light">
    <div class="container">
        <div class="row">

            <!-- Vision introduction -->
            <div class="col-lg-4 mb-4 mb-lg-0">

                <!-- Section label -->
                <span class="sec-tag">Our Vision</span>

                <!-- Vision heading -->
                <h2 class="sec-title">
                    Building a Future-Ready Malaysia
                </h2>

                <!-- Vision description -->
                <p class="sec-sub">
                    We envision a Malaysia where every professional has access
                    to quality training and certification, enabling them to
                    thrive in the modern economy.
                </p>

            </div>

            <!-- Vision objectives -->
            <div class="col-lg-8">
                <div class="row">

                    <!-- Career Advancement -->
                    <div class="col-sm-6 mb-4">
                        <div class="vision-item">
                            <i class="fas fa-rocket vision-ico"></i>

                            <h5>Career Advancement</h5>

                            <p>
                                Helping every Malaysian professional move forward
                                with recognised certifications.
                            </p>
                        </div>
                    </div>

                    <!-- National Growth -->
                    <div class="col-sm-6 mb-4">
                        <div class="vision-item">
                            <i class="fas fa-globe-asia vision-ico"></i>

                            <h5>National Growth</h5>

                            <p>
                                Contributing to Malaysia's human capital development
                                and economic transformation.
                            </p>
                        </div>
                    </div>

                    <!-- Industry Alignment -->
                    <div class="col-sm-6 mb-4">
                        <div class="vision-item">
                            <i class="fas fa-handshake vision-ico"></i>

                            <h5>Industry Alignment</h5>

                            <p>
                                Ensuring courses are aligned with current industry
                                demands and emerging skills.
                            </p>
                        </div>
                    </div>

                    <!-- Community Learning -->
                    <div class="col-sm-6 mb-4">
                        <div class="vision-item">
                            <i class="fas fa-users vision-ico"></i>

                            <h5>Community Learning</h5>

                            <p>
                                Fostering a culture of lifelong learning and
                                professional development.
                            </p>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>


<!-- =========================
     VALUES SECTION
     ========================= -->
<section class="sec-pad bg-white">
    <div class="container">

        <!-- Values heading -->
        <div class="text-center mb-5">
            <span class="sec-tag">Our Values</span>

            <h2 class="sec-title">
                What We Stand For
            </h2>
        </div>

        <div class="row">

            <!-- Quality Education -->
            <div class="col-6 col-md-3 mb-4">
                <div class="val-card">

                    <!-- Icon -->
                    <div class="val-ico val-ico-blue">
                        <i class="fas fa-star"></i>
                    </div>

                    <h6>Quality Education</h6>

                    <p>
                        Only verified, high-quality courses from approved providers.
                    </p>
                </div>
            </div>

            <!-- Accessible Learning -->
            <div class="col-6 col-md-3 mb-4">
                <div class="val-card">

                    <!-- Icon -->
                    <div class="val-ico val-ico-green">
                        <i class="fas fa-universal-access"></i>
                    </div>

                    <h6>Accessible Learning</h6>

                    <p>
                        Making professional training affordable and available to everyone.
                    </p>
                </div>
            </div>

            <!-- Industry Partnerships -->
            <div class="col-6 col-md-3 mb-4">
                <div class="val-card">

                    <!-- Icon -->
                    <div class="val-ico val-ico-orange">
                        <i class="fas fa-industry"></i>
                    </div>

                    <h6>Industry Partnerships</h6>

                    <p>
                        Courses developed with real industry experts and employers.
                    </p>
                </div>
            </div>

            <!-- Career Growth -->
            <div class="col-6 col-md-3 mb-4">
                <div class="val-card">

                    <!-- Icon -->
                    <div class="val-ico val-ico-pink">
                        <i class="fas fa-chart-line"></i>
                    </div>

                    <h6>Career Growth</h6>

                    <p>
                        Focused on real skills that lead to real career opportunities.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- =========================
     IMPACT / STATISTICS SECTION
     ========================= -->
<section class="impact-sec">
    <div class="container">

        <!-- Impact heading -->
        <div class="text-center mb-5">
            <span class="sec-tag sec-tag-dark">Our Impact</span>

            <h2 class="sec-title sec-title-white">
                EduSkill by the Numbers
            </h2>
        </div>

        <div class="row justify-content-center">

            <!-- Students trained -->
            <div class="col-6 col-md-3 mb-4">
                <div class="impact-card">
                    <i class="fas fa-user-graduate"></i>

                    <h3>10,000+</h3>

                    <p>Students Trained</p>
                </div>
            </div>

            <!-- Courses available -->
            <div class="col-6 col-md-3 mb-4">
                <div class="impact-card">
                    <i class="fas fa-book-open"></i>

                    <h3>500+</h3>

                    <p>Courses Available</p>
                </div>
            </div>

            <!-- Training providers -->
            <div class="col-6 col-md-3 mb-4">
                <div class="impact-card">
                    <i class="fas fa-building"></i>

                    <h3>200+</h3>

                    <p>Training Providers</p>
                </div>
            </div>

            <!-- States covered -->
            <div class="col-6 col-md-3 mb-4">
                <div class="impact-card">
                    <i class="fas fa-map-marker-alt"></i>

                    <h3>13</h3>

                    <p>States Covered</p>
                </div>
            </div>

        </div>
    </div>
</section>


<?php
// Include the common footer
include 'includes/footer.php';
?>


<!-- =========================
     JAVASCRIPT LIBRARIES
     ========================= -->

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>

<!-- Popper.js - required by Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>

<!-- Bootstrap JavaScript -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<!-- Custom JavaScript -->
<script src="js/script.js"></script>

</body>
</html>
