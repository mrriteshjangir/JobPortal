<?php
require_once('./config.php');
$pageTitle = 'About Us';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php require_once('./includes/head.php'); ?>
</head>

<body>
    <!-- Navbar -->
    <?php require_once('./includes/navbar.php'); ?>

    <div class="container">

        <div class="row justify-content-md-center">
            <div class="col-md-10">
                <h2 class="text-center mt-5"><?php echo $pageTitle; ?></h2>
                <div class="card mt-4 mb-4">
                    <div class="card-body">
                        <h4>Vision</h4>
                        <p class="justify-text">A modern name for an online Job Portal that helps applicants find jobs and aids employers in their quest to locate ideal candidates.</p>
                        <h4>System Process</h4>
                        <p class="justify-text">
                            Job portal is developed for creating an interactive job vacancy Portal for candidates.
                        </p>
                        <p class="justify-text">
                            This web application is to be conceived in its current form as a dynamic site-requiring constant updates both from the seekers as well as the companies.
                        </p>
                        <p class="justify-text">
                            The objective of the project is to enable jobseekers to place their resumes and find appropriate jobs while companies to publish their vacancies and find good candidates.
                        </p>
                        <p class="justify-text">
                            It enables jobseekers to post their resume, search for jobs, view personal job listings. It will provide various companies to place their vacancy profile on the site and also have an option to search candidate resumes.
                        </p>
                        <p class="justify-text">
                            Apart from job-seekers and Companies(Job Provider) there will be an admin module to manage complete Portal as well as jobseeker and companies.
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!-- Footer -->
    <?php require_once('./includes/footer.php'); ?>

    <!-- Scripts -->
    <?php require_once('./includes/script.php'); ?>
</body>

</html>