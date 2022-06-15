<?php
require_once('./config.php');
$pageTitle = 'Jobs';
if (!isset($_POST['job_title']) || !isset($_POST['location'])) {
    header('Location: index.php');
    exit();
} else {
    $job_title = mysqli_real_escape_string($conn, $_POST['job_title']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);

    $fetch = "SELECT * FROM jobs INNER JOIN recruiter ON jobs.rec_id = recruiter.rec_id WHERE jobs.job_status = 1 AND recruiter.ac_status = 1 AND job_title = '$job_title' AND jobs.apply_by > '" . date('Y-m-d') . "'";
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
            <?php if($location == 'all'){ ?>
            <div class="row mt-5 mb-5">
                <?php
                $result = $conn->query($fetch);
                if ($result->num_rows > 0) {
                    echo '<h2 class="text-center mb-4"><span class="badge bg-info">' . $result->num_rows . '</span> Search result for <i class="text-danger">' . $job_title . '</i></h2>';
                    while ($row = $result->fetch_assoc()) {
                ?>
                        <div class="col-md-6 mb-4">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <h5><?php echo $row['job_title']; ?></h5>
                                            <p><?php echo $row['company_name']; ?></p>
                                        </div>
                                        <div class="col-sm-6 text-end">
                                            <img src="<?php echo $row['logo']; ?>" alt="" style="height: 30px;">
                                        </div>
                                        <div class="col-md-12 mb-2">
                                            <?php
                                            $arrayLoc = explode(",", $row['locations']);
                                            $c = count($arrayLoc);
                                            $sr = 1;
                                            foreach ($arrayLoc as $signleLoc) {
                                                $signleLoc = trim($signleLoc);
                                                echo '<i class="fa fa-map-marker me-2 text-info"></i>' . ucfirst($signleLoc) . '';

                                                if ($c != $sr) {
                                                    echo ' , ';
                                                }

                                                $sr++;
                                            }
                                            ?>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <i class="fa fa-play-circle-o me-2 text-info"></i><span class="fw-light">Joining Date</span> <br>
                                            <?php echo date("d M' y", strtotime($row['joining_date'])) ?>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <i class="fa fa-money me-2 text-info"></i><span class="fw-light">SALARY</span> <br>
                                            ₹ <?php echo $row['salary'] ?>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <i class="fa fa-history me-2 text-info"></i><span class="fw-light">EXPERIENCE</span> <br>
                                            <?php echo $row['experience'] > 0 ? $row['experience'] . ' Yrs' : 'Fresher'; ?>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <i class="fa fa-hourglass-end me-2 text-info"></i><span class="fw-light">APPLY BY</span> <br>
                                            <?php echo date("d M' y", strtotime($row['apply_by'])) ?>
                                        </div>
                                        <div class="col-md-12 text-end">
                                            <form action="details.php" method="post" id="form<?php echo $row['job_id']; ?>">
                                                <input type="hidden" name="job_id" value="<?php echo $row['job_id']; ?>">
                                                <a type="button" onclick="document.getElementById('form<?php echo $row['job_id']; ?>').submit();" class="text-decoration-none"><b>View Details ></b></a>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                <?php
                    }
                } else {
                    echo '<h2 class="text-center mb-4"><span class="badge bg-info">Zero</span> Search result for <i class="text-danger">' . $job_title . '</i></h2>
                    <p class="text-center mb-4">Try from different keywords</p>';
                } ?>
            </div>
            <?php } else {?>
                <div class="row mt-5 mb-5">
                <?php
                $result = $conn->query($fetch);
                if ($result->num_rows > 0) {
                    $count = 0;
                    echo '<h2 class="text-center mb-4"> <span class="badge bg-info me-2" id="myMsg">Zero</span>Search result for <i class="text-danger">' . $job_title . '</i> at Location <i class="text-danger">' . $location . '</i></h2><p class="text-center mb-4" id="no">Try from different keywords</p>';
                    while ($row = $result->fetch_assoc()) {
                        $arrayLoc = explode(",", $row['locations']);
                        foreach ($arrayLoc as $signleLoc) {
                            $signleLoc = trim($signleLoc);
                            if (ucfirst($signleLoc) == $location) {
                                $count++;
                                
                ?>
                        <div class="col-md-6 mb-4">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <h5><?php echo $row['job_title']; ?></h5>
                                            <p><?php echo $row['company_name']; ?></p>
                                        </div>
                                        <div class="col-sm-6 text-end">
                                            <img src="<?php echo $row['logo']; ?>" alt="" style="height: 30px;">
                                        </div>
                                        <div class="col-md-12 mb-2">
                                            <?php
                                            $arrayLoc = explode(",", $row['locations']);
                                            $c = count($arrayLoc);
                                            $sr = 1;
                                            foreach ($arrayLoc as $signleLoc) {
                                                $signleLoc = trim($signleLoc);
                                                echo '<i class="fa fa-map-marker me-2 text-info"></i>' . ucfirst($signleLoc) . '';

                                                if ($c != $sr) {
                                                    echo ' , ';
                                                }

                                                $sr++;
                                            }
                                            ?>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <i class="fa fa-play-circle-o me-2 text-info"></i><span class="fw-light">Joining Date</span> <br>
                                            <?php echo date("d M' y", strtotime($row['joining_date'])) ?>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <i class="fa fa-money me-2 text-info"></i><span class="fw-light">SALARY</span> <br>
                                            ₹ <?php echo $row['salary'] ?>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <i class="fa fa-history me-2 text-info"></i><span class="fw-light">EXPERIENCE</span> <br>
                                            <?php echo $row['experience'] > 0 ? $row['experience'] . ' Yrs' : 'Fresher'; ?>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <i class="fa fa-hourglass-end me-2 text-info"></i><span class="fw-light">APPLY BY</span> <br>
                                            <?php echo date("d M' y", strtotime($row['apply_by'])) ?>
                                        </div>
                                        <div class="col-md-12 text-end">
                                            <form action="details.php" method="post" id="form<?php echo $row['job_id']; ?>">
                                                <input type="hidden" name="job_id" value="<?php echo $row['job_id']; ?>">
                                                <a type="button" onclick="document.getElementById('form<?php echo $row['job_id']; ?>').submit();" class="text-decoration-none"><b>View Details ></b></a>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                <?php
                    }  } }
                    echo $count == 0?"<script> document.getElementById('myMsg').innerHTML = 'Zero';</script>"
                            :"<script> 
                                document.getElementById('myMsg').innerHTML = '".$count."';
                                document.getElementById('no').style.display = 'none';
                            </script>";
                }else {
                    echo '<h2 class="text-center mb-4"><span class="badge bg-info">Zero</span> Search result for <i class="text-danger">' . $job_title . '</i> at Location <i class="text-danger">' . $location . '</i></h2>
                    <p class="text-center mb-4">Try from different keywords</p>';
                } ?>
            </div>
            <?php } ?>
        </div>
        <!-- Footer -->
        <?php require_once('./includes/footer.php'); ?>

        <!-- Scripts -->
        <?php require_once('./includes/script.php'); ?>

    </body>

    </html>
<?php
} ?>