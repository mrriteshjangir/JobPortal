<?php
require_once('./config.php');

if (!isset($_POST['job_id'])) {
    header('Location: jobs.php');
    exit();
} else {
    $job_id = $_POST['job_id'];

    $fetch = "SELECT * FROM jobs INNER JOIN recruiter ON jobs.rec_id = recruiter.rec_id
    INNER JOIN fields ON jobs.fld_id = fields.fld_id WHERE jobs.job_id = '$job_id'";
    $result = $conn->query($fetch);
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $pageTitle = $row['job_title'] . ' Job in ' . $row['locations'] . ' at ' . $row['company_name'];
            $countJob = mysqli_query($conn, "SELECT count(*) as total from jobs WHERE rec_id = " . $row['rec_id'] . "");
            $count = mysqli_fetch_assoc($countJob);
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
                        <div class="col-md-9">
                            <h2 class="text-center mt-5"><?php echo $pageTitle; ?></h2>
                            <div class="card mt-4 mb-4">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12">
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

                                                <div class="col-md-2 mb-2">
                                                    <i class="fa fa-play-circle-o me-2 text-info"></i><span class="fw-light">Joining Date</span> <br>
                                                    <?php echo date("d M' y", strtotime($row['joining_date'])) ?>
                                                </div>

                                                <div class="col-md-2 mb-2">
                                                    <i class="fa fa-money me-2 text-info"></i><span class="fw-light">SALARY</span> <br>
                                                    ₹ <?php echo $row['salary'] ?>
                                                </div>

                                                <div class="col-md-2 mb-2">
                                                    <i class="fa fa-history me-2 text-info"></i><span class="fw-light">EXPERIENCE</span> <br>
                                                    <?php echo $row['experience'] > 0 ? $row['experience'] . ' Yrs' : 'Fresher'; ?>
                                                </div>

                                                <div class="col-md-2 mb-2">
                                                    <i class="fa fa-hourglass-end me-2 text-info"></i><span class="fw-light">APPLY BY</span> <br>
                                                    <?php echo date("d M' y", strtotime($row['apply_by'])) ?>
                                                </div>

                                                <div class="col-md-12 mt-2">
                                                    <p><i class="fa fa-bolt me-2 text-warning" aria-hidden="true"></i>Be an early applicant</p>
                                                </div>

                                                <hr>

                                                <div class="col-md-12">
                                                    <a href="<?php echo $row['website'];  ?>" class="text-decoration-none text-info">Website <i class="fa fa-external-link ms-2 text-info" aria-hidden="true"></i></a>
                                                </div>

                                                <div class="col-md-12 mt-3">
                                                    <h5>About <?php echo $row['company_name']; ?></h5>
                                                    <p class="justify-text mb-0"><?php echo $row['about_company']; ?></p>
                                                </div>

                                                <div class="col-md-12 mt-3">
                                                    <div class="card">
                                                        <div class="card-body">
                                                            <h6>Activity at <?php echo $projectTitle; ?></h6>
                                                            <div class="row">
                                                                <div class="col-md-3">
                                                                    <p>
                                                                        <i class="fa fa-calendar me-2 text-info" aria-hidden="true"></i>
                                                                        Hiring since <?php echo date("M Y", strtotime($row['reg_date'])) ?>
                                                                    </p>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <p>
                                                                        <i class="fa fa-briefcase me-2 text-info" aria-hidden="true"></i>
                                                                        <?php echo $count['total'];  ?> opportunity posted
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-12 mt-3">
                                                    <h5>Job Description</h5>
                                                    <p class="justify-text mb-3"><?php echo $row['job_description']; ?></p>
                                                </div>

                                                <div class="col-md-12 mt-3">
                                                    <h5>Experience required</h5>
                                                    <span class="badge bg-info text-dark">
                                                        <?php if ($row['experience'] == 0) {
                                                            echo 'Fresher';
                                                        } else {
                                                            echo $row['experience'] . '  Years';
                                                        } ?>
                                                    </span>
                                                </div>

                                                <div class="col-md-12 mt-3">
                                                    <h5>Skill(s) required</h5>
                                                    <?php
                                                    $arraySkill = explode(",", $row['skills']);

                                                    foreach ($arraySkill as $signleSkill) {
                                                        $signleSkill = trim($signleSkill);
                                                        echo '<span class="badge rounded-pill bg-secondary me-1">' . $signleSkill . '</span>';
                                                    }
                                                    ?>
                                                </div>

                                                <div class="col-md-12 mt-3">
                                                    <h5>Qualifiation(s) required</h5>
                                                    <?php
                                                    $arrayQualli = explode(",", $row['qualifications']);

                                                    foreach ($arrayQualli as $signleQualli) {
                                                        $signleQualli = trim($signleQualli);
                                                        echo '<span class="badge rounded-pill bg-secondary me-1">' . $signleQualli . '</span>';
                                                    }
                                                    ?>
                                                </div>

                                                <div class="col-md-12 mt-3">
                                                    <h5>Number of openings</h5>
                                                    <p class="m-0"><?php echo $row['openings']; ?></p>
                                                </div>
                                                <?php if (isset($_COOKIE['jobseeker'])) {
                                                    $applied = mysqli_query($conn, "SELECT count(*) as val from applications WHERE job_id = '" . $job_id . "' AND js_id = " . $_COOKIE['jobseeker'] . "");
                                                    $is = mysqli_fetch_assoc($applied);
                                                    if ($is['val'] > 0) {
                                                        echo '
                                                            <div class="col-md-12 mt-3 text-center">
                                                                <span class="badge bg-success text-capitalize">You already applied on this job</span>
                                                            </div>
                                                        ';
                                                    } else {
                                                        echo '
                                                            <div class="col-md-12 mt-3 text-center">
                                                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#applyNow">Apply Now</button>
                                                            </div>
                                                        ';
                                                    }
                                                } ?>

                                                <!-- Modal -->
                                                <div class="modal fade" id="applyNow" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <form action="jobseeker/applyForJob.php" method="POST">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="staticBackdropLabel">Write greetig 🎀</h5>
                                                                    <button type="reset" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    
                                                                    <div class="mb-3">
                                                                        <label for="job_location" class="form-label">Select your job location :</label>
                                                                        <select id="job_location" name="job_location" class="form-select" required>

                                                                            <?php
                                                                            $arrayLoc = explode(",", $row['locations']);

                                                                            foreach ($arrayLoc as $signleLoc) {
                                                                                $signleLoc = trim($signleLoc);
                                                                                echo '<option value="' . ucfirst($signleLoc) . '">' . ucfirst($signleLoc) . '</option>';
                                                                            }
                                                                            ?>

                                                                        </select>
                                                                    </div>
                                                                    <textarea class="form-control" name="greetig" rows="5" placeholder="Why should <?php echo $row['company_name']; ?> select you ?" required></textarea>
                                                                    <input type="hidden" name="js_id" value="<?php echo $_COOKIE['jobseeker']; ?>" />
                                                                    <input type="hidden" name="job_id" value="<?php echo $job_id; ?>" />
                                                                    <div class="text-end text-danger mt-2"><span>*All fileds are mandatory.</span></div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="reset" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                                    <button type="submit" name="applyJob" class="btn btn-primary">Apply</button>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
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
<?php
        }
    }
}
?>