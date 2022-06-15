<?php
require_once('./config.php');
$pageTitle = 'Recruiters';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php require_once('./includes/head.php'); ?>
</head>

<body>
    <!-- Navbar -->
    <?php require_once('./includes/navbar.php'); ?>
    <!--Top recruiters starts here-->

    <div class="container pt-4 pb-4">
        <div class="row">
            <h1 class="h1 text-center">Our Top Recruiters </h1>
            <div class="parent">
                <div class="child d-flex justify-content-start">
                    <?php
                    $fetchRec = "SELECT * FROM recruiter ORDER BY reg_date";
                    $resRec = $conn->query($fetchRec);
                    if ($resRec->num_rows > 0) {
                        while ($Rec = $resRec->fetch_assoc()) {
                            echo '
                                    <a href="' . $Rec['website'] . '" class="border border-info rounded d-inline me-1 shadow-lg" target="_blank">
                                    <img class="recLogo p-2" src="' . $Rec['logo'] . '" alt="' . $Rec['company_name'] . '"/>
                                    </a>
                                ';
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

    <!--Top recruiters ends here-->
    <!-- Footer -->
    <?php require_once('./includes/footer.php'); ?>

    <!-- Scripts -->
    <?php require_once('./includes/script.php'); ?>
</body>

</html>