<?php
// Start the PHP session.
// This allows the page to use session variables if needed.
session_start();

// Variables used to store success and error messages.
$success = '';
$error   = '';


// Check whether the form was submitted using the POST method.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Get the submitted form values.
    // trim() removes unnecessary spaces from the beginning and end.
    // The ?? '' provides an empty string if the field does not exist.
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');


    // Check whether required fields are empty.
    // Name, email, and message are required fields.
    if (empty($name) || empty($email) || empty($message)) {

        // Display an error message if any required field is missing.
        $error = 'Please fill in all required fields.';

    } else {

        // Display a success message when the basic validation passes.
        // NOTE: This code does not actually save or email the message.
        $success = 'Thank you! Your message has been received. We will reply within 1-2 business days.';
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>

    <!-- Define the character encoding of the webpage -->
    <meta charset="UTF-8">

    <!-- Make the website responsive on mobile devices -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Page title displayed in the browser tab -->
    <title>Contact - EduSkill</title>


    <!-- Bootstrap 4.5.2 CSS framework -->
    <!-- Provides ready-made responsive layouts, buttons, forms, etc. -->
    <link rel="stylesheet"
          href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">


    <!-- Google Fonts -->
    <!-- Outfit is mainly used for modern text -->
    <!-- Fraunces is used for decorative/heading text -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Fraunces:ital,wght@0,400;0,700;1,400;1,700&display=swap"
          rel="stylesheet">


    <!-- Font Awesome -->
    <!-- Provides icons such as phone, email, clock, etc. -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">


    <!-- Custom website CSS -->
    <link rel="stylesheet" href="css/style.css">

</head>


<body>


<!-- =========================================
     NAVIGATION BAR
     ========================================= -->

<?php
// Include the navigation bar from a separate PHP file.
// This allows the same navbar to be reused on multiple pages.
include 'includes/navbar.php';
?>


<!-- =========================================
     PAGE HERO / INTRODUCTION SECTION
     ========================================= -->

<section class="page-hero">

    <div class="container">

        <div class="row align-items-center">


            <!-- Left side of the hero section -->
            <div class="col-lg-6">

                <!-- Small section label -->
                <span class="sec-tag">
                    Get In Touch
                </span>


                <!-- Main page heading -->
                <h1 class="page-hero-h">
                    We're Here to <em>Help You</em>
                </h1>


                <!-- Short description -->
                <p class="page-hero-p">
                    Have a question about EduSkill?
                    Want to become a training provider?
                    Our team is ready to assist you within 24 hours.
                </p>


                <!-- Contact information badges -->
                <div class="contact-badges">

                    <!-- Reply time badge -->
                    <span class="cbadge">
                        <i class="fas fa-clock mr-1"></i>
                        Reply within 24 hours
                    </span>


                    <!-- Platform information badge -->
                    <span class="cbadge">
                        <i class="fas fa-shield-alt mr-1"></i>
                        Official Ministry Platform
                    </span>

                </div>

            </div>


            <!-- Right side of the hero section -->
            <div class="col-lg-6 mt-4 mt-lg-0">


                <!-- Contact information card -->
                <div class="contact-info-card">

                    <!-- Card heading -->
                    <h5>
                        Contact Information
                    </h5>


                    <!-- =====================================
                         ADDRESS
                         ===================================== -->

                    <div class="cinfo-row">

                        <!-- Address icon -->
                        <div class="cinfo-ico cinfo-ico-blue">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>


                        <!-- Address information -->
                        <div>

                            <h6>
                                Address
                            </h6>

                            <p>
                                Ministry of Human Resources,
                                Selangor, Malaysia
                            </p>

                        </div>

                    </div>


                    <!-- =====================================
                         PHONE
                         ===================================== -->

                    <div class="cinfo-row">

                        <!-- Phone icon -->
                        <div class="cinfo-ico cinfo-ico-green">
                            <i class="fas fa-phone-alt"></i>
                        </div>


                        <!-- Phone information -->
                        <div>

                            <h6>
                                Phone
                            </h6>

                            <p>
                                03-8000 8000
                            </p>

                        </div>

                    </div>


                    <!-- =====================================
                         EMAIL
                         ===================================== -->

                    <div class="cinfo-row">

                        <!-- Email icon -->
                        <div class="cinfo-ico cinfo-ico-orange">
                            <i class="fas fa-envelope"></i>
                        </div>


                        <!-- Email information -->
                        <div>

                            <h6>
                                Email
                            </h6>

                            <p>
                                support@eduskill.gov.my
                            </p>

                        </div>

                    </div>


                    <!-- =====================================
                         OFFICE HOURS
                         ===================================== -->

                    <div class="cinfo-row">

                        <!-- Clock icon -->
                        <div class="cinfo-ico cinfo-ico-pink">
                            <i class="fas fa-clock"></i>
                        </div>


                        <!-- Office hours information -->
                        <div>

                            <h6>
                                Office Hours
                            </h6>

                            <p>
                                Monday – Friday, 8AM – 5PM
                            </p>

                        </div>

                    </div>

                </div>
                <!-- End contact-info-card -->

            </div>

        </div>

    </div>

</section>
<!-- End page hero section -->



<!-- =========================================
     CONTACT FORM SECTION
     ========================================= -->

<section class="sec-pad bg-light">

    <div class="container">


        <!-- Main contact form card -->
        <div class="contact-form-card">

            <div class="row">


                <!--
                    Bootstrap column.
                    col-lg-8 means the form uses 8/12 columns
                    on large screens.
                    mx-auto centers the column.
                -->
                <div class="col-lg-8 mx-auto">


                    <!-- Form title -->
                    <h3 class="mb-2" style="font-weight:800;">
                        Send Us a Message
                    </h3>


                    <!-- Form description -->
                    <p class="sec-sub mb-4">
                        Fill in the form below and we will get back to you soon.
                    </p>



                    <!-- =====================================
                         ERROR MESSAGE
                         ===================================== -->

                    <?php if ($error): ?>

                        <!--
                            Display this alert only when
                            $error contains a message.
                        -->
                        <div class="alert alert-danger mb-3">

                            <!-- Error icon -->
                            <i class="fas fa-exclamation-circle mr-2"></i>

                            <!--
                                htmlspecialchars() prevents HTML
                                from being interpreted as code.
                            -->
                            <?php echo htmlspecialchars($error); ?>

                        </div>

                    <?php endif; ?>



                    <!-- =====================================
                         SUCCESS MESSAGE
                         ===================================== -->

                    <?php if ($success): ?>

                        <!--
                            Display this alert only when
                            $success contains a message.
                        -->
                        <div class="alert alert-success mb-3">

                            <!-- Success icon -->
                            <i class="fas fa-check-circle mr-2"></i>

                            <!-- Display success message -->
                            <?php echo htmlspecialchars($success); ?>

                        </div>

                    <?php endif; ?>



                    <!-- =====================================
                         CONTACT FORM
                         ===================================== -->

                    <!--
                        method="POST":
                        Sends form data securely through HTTP POST.

                        action="":
                        Submits the form to the current page.
                    -->
                    <form method="POST" action="">


                        <!-- =================================
                             NAME AND EMAIL ROW
                             ================================= -->

                        <div class="row">


                            <!-- Full Name -->
                            <div class="col-md-6">

                                <div class="form-group">

                                    <!-- Name label -->
                                    <label class="cf-label">
                                        Full Name
                                        <span class="text-danger">*</span>
                                    </label>


                                    <!-- Name input -->
                                    <input type="text"
                                           name="name"
                                           class="form-control cf-input"
                                           placeholder="Your full name"

                                           <!--
                                               Display the previously
                                               submitted name if available.
                                           -->
                                           value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"

                                           <!-- Browser requires this field -->
                                           required>

                                </div>

                            </div>



                            <!-- Email Address -->
                            <div class="col-md-6">

                                <div class="form-group">

                                    <!-- Email label -->
                                    <label class="cf-label">
                                        Email Address
                                        <span class="text-danger">*</span>
                                    </label>


                                    <!-- Email input -->
                                    <input type="email"
                                           name="email"
                                           class="form-control cf-input"
                                           placeholder="Your email"

                                           <!--
                                               Keep the previously
                                               entered email after submission.
                                           -->
                                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"

                                           required>

                                </div>

                            </div>

                        </div>



                        <!-- =================================
                             PHONE AND SUBJECT ROW
                             ================================= -->

                        <div class="row">


                            <!-- Phone Number -->
                            <div class="col-md-6">

                                <div class="form-group">

                                    <!-- Phone label -->
                                    <label class="cf-label">
                                        Phone Number
                                    </label>


                                    <!-- Phone input -->
                                    <input type="text"
                                           name="phone"
                                           class="form-control cf-input"
                                           placeholder="e.g. 011-12345678"

                                           <!--
                                               Keep previously entered
                                               phone number.
                                           -->
                                           value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">

                                </div>

                            </div>



                            <!-- Subject -->
                            <div class="col-md-6">

                                <div class="form-group">

                                    <!-- Subject label -->
                                    <label class="cf-label">
                                        Subject
                                    </label>


                                    <!-- Subject dropdown -->
                                    <select name="subject"
                                            class="form-control cf-input">


                                        <!-- Default option -->
                                        <option value="">
                                            Select a subject
                                        </option>


                                        <!-- Enrollment Issue option -->
                                        <option
                                            <?php echo ($_POST['subject'] ?? '') === 'Enrollment Issue'
                                                ? 'selected'
                                                : ''; ?>>
                                            Enrollment Issue
                                        </option>


                                        <!-- Provider Registration option -->
                                        <option
                                            <?php echo ($_POST['subject'] ?? '') === 'Provider Registration'
                                                ? 'selected'
                                                : ''; ?>>
                                            Provider Registration
                                        </option>


                                        <!-- Course Enquiry option -->
                                        <option
                                            <?php echo ($_POST['subject'] ?? '') === 'Course Enquiry'
                                                ? 'selected'
                                                : ''; ?>>
                                            Course Enquiry
                                        </option>


                                        <!-- Technical Support option -->
                                        <option
                                            <?php echo ($_POST['subject'] ?? '') === 'Technical Support'
                                                ? 'selected'
                                                : ''; ?>>
                                            Technical Support
                                        </option>


                                        <!-- Other option -->
                                        <option
                                            <?php echo ($_POST['subject'] ?? '') === 'Other'
                                                ? 'selected'
                                                : ''; ?>>
                                            Other
                                        </option>

                                    </select>

                                </div>

                            </div>

                        </div>



                        <!-- =================================
                             MESSAGE FIELD
                             ================================= -->

                        <div class="form-group">

                            <!-- Message label -->
                            <label class="cf-label">
                                Message
                                <span class="text-danger">*</span>
                            </label>


                            <!--
                                Textarea allows the user to enter
                                a longer message.
                            -->
                            <textarea name="message"
                                      class="form-control cf-input"
                                      rows="5"
                                      placeholder="Write your message here..."
                                      required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>

                        </div>



                        <!-- =================================
                             SUBMIT BUTTON
                             ================================= -->

                        <button type="submit" class="btn-main">

                            <!-- Paper plane icon -->
                            <i class="fas fa-paper-plane mr-2"></i>

                            <!-- Button text -->
                            Send Message

                        </button>

                    </form>
                    <!-- End contact form -->



                    <!-- =====================================
                         FAQ / LOGIN NOTE
                         ===================================== -->

                    <div class="faq-note mt-4">


                        <!-- Light bulb icon -->
                        <i class="fas fa-lightbulb faq-note-ico"></i>


                        <!-- FAQ text -->
                        <div>

                            <!-- FAQ heading -->
                            <h6>
                                Looking for quick answers?
                            </h6>


                            <!-- FAQ description -->
                            <p>
                                For enrollment or account questions,
                                login to your dashboard for direct support.
                            </p>


                            <!-- Login link -->
                            <a href="auth/login.php">

                                Go to Login

                                <!-- Arrow icon -->
                                <i class="fas fa-arrow-right ml-1"></i>

                            </a>

                        </div>

                    </div>
                    <!-- End FAQ note -->


                </div>

            </div>

        </div>
        <!-- End contact-form-card -->

    </div>

</section>
<!-- End contact form section -->



<!-- =========================================
     FOOTER
     ========================================= -->

<?php
// Include the footer from a separate PHP file.
// This keeps the footer reusable across the website.
include 'includes/footer.php';
?>



<!-- =========================================
     JAVASCRIPT LIBRARIES
     ========================================= -->

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>


<!-- Popper.js -->
<!-- Required by some Bootstrap components such as dropdowns -->
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>


<!-- Bootstrap JavaScript -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>


<!-- Custom JavaScript -->
<script src="js/script.js"></script>


</body>
</html>
