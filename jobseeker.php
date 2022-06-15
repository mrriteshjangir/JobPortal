<?php
require_once('./config.php');
require_once('./includes/verifyLogin.php');

$pageTitle = 'Job Seeker';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php require_once('./includes/head.php'); ?>
</head>

<body>
    <!-- Navbar -->
    <?php require_once('./includes/navbar.php'); ?>
    
    <div class="container mt-5 mb-5" id="main-box">
        <h1 class="h1 text-center text-capitalize"> 🎀 welcome, <?php echo $loggedUsrName; ?> 🎀</h1>
        <div class="row border border-info border-2 rounded p-4 " id="row">
            <div class="d-flex align-items-start">
                <div class="nav flex-column nav-pills me-3 col-3 col-md-2" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                    <button class="btn btn-secondary mb-3 border-0 btn-profile <?php if (!isset($_SESSION['j_page'])) {
                                                                                    echo 'active';
                                                                                } else if (isset($_SESSION['j_page'])) {
                                                                                    if ($_SESSION['j_page'] == 'profile') {
                                                                                        echo 'active';
                                                                                    }
                                                                                } ?>" data-bs-toggle="pill" data-bs-target="#profile" aria-controls="profile" aria-selected="true">Profile</button>
                    
                    <button class="btn btn-secondary mb-3 border-0 <?php if (isset($_SESSION['j_page'])) {
                                                                        if ($_SESSION['j_page'] == 'viewApplications') {
                                                                            echo 'active';
                                                                        }
                                                                    } ?>" data-bs-toggle="pill" data-bs-target="#viewApp" aria-controls="viewApp" aria-selected="false">View Applications</button>

                    <input class="btn btn-secondary border-0 logout" type="submit" name="jobseeker" value="Logout" />
                </div>
                <div class="tab-content border-start border-info border-5 ps-3 col-9 col-md-10" id="tabContent">
                    <div class="tab-pane fade <?php if (!isset($_SESSION['j_page'])) {
                                                    echo 'show active';
                                                } else if (isset($_SESSION['j_page'])) {
                                                    if ($_SESSION['j_page'] == 'profile') {
                                                        echo 'show active';
                                                    }
                                                } ?>" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                        <?php require_once("./jobseeker/jsProfile.php"); ?>
                    </div>
                   
                    <div class="tab-pane fade <?php if (isset($_SESSION['j_page'])) {
                                                    if ($_SESSION['j_page'] == 'viewApplications') {
                                                        echo ' show active';
                                                    }
                                                } ?>" id="viewApp" role="tabpanel" aria-labelledby="viewApp-tab">
                        <?php require_once("./jobseeker/viewApplications.php"); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer -->
    <?php require_once('./includes/footer.php'); ?>

    <!-- Scripts -->
    <?php require_once('./includes/script.php'); ?>

    <script type="text/javascript">
        $(document).ready(function() {
            $('.btn-profile').click(function() {
                $.post('./jobseeker/session.php');
            });
        });
    </script>

    <?php
    if (isset($_GET['q'])) {
        echo '<script type="text/javascript">
            $(window).on("load", function() {
                $("#updateApp").modal("show");
              });
            </script>
        ';
    }

    ?>
</body>

</html>