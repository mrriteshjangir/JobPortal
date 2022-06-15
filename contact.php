<?php
require_once('./config.php');
$pageTitle = 'Contact Us';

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
                        <h3>Find Us</h3>
                        <div class="list-group list-group-flush">
                            <span class="list-group-item bg-light">Jk Aprtments,</span>
                            <span class="list-group-item bg-light">Wardha Road,Nagpur.</span>
                            <span class="list-group-item bg-light">Contact: +91 7588123306</span>
                            <span class="list-group-item bg-light">contact@extensionitsolutions.in</span>
                        </div>
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3720.327645828345!2d79.64914241501516!3d21.179139385917143!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a2b3ff085c3fc4d%3A0x967651d45e4fc11a!2sExtension%20IT%20Solutions!5e0!3m2!1sen!2sin!4v1651900439041!5m2!1sen!2sin" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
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