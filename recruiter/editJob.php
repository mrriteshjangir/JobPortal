<?php
// Get Job Id
if (isset($_GET['q'])) {
    $job_id = $_GET['q'];

    if (isset($_POST['editJob'])) {

        $job_title = mysqli_real_escape_string($conn, $_POST['job_title']);
        $locations = mysqli_real_escape_string($conn, $_POST['locations']);
        $skills = mysqli_real_escape_string($conn, $_POST['skills']);
        $qualifications = mysqli_real_escape_string($conn, $_POST['qualifications']);
        $experience = mysqli_real_escape_string($conn, $_POST['experience']);
        $fld_id = mysqli_real_escape_string($conn, $_POST['fld_id']);
        $salary = mysqli_real_escape_string($conn, $_POST['salary']);
        $joining_date = mysqli_real_escape_string($conn, $_POST['joining_date']);
        $apply_by = mysqli_real_escape_string($conn, $_POST['apply_by']);
        $openings = mysqli_real_escape_string($conn, $_POST['openings']);
        $job_description = mysqli_real_escape_string($conn, $_POST['job_description']);
        
        if($_POST['fld_id'] == 0){
            $_SESSION['note_type'] = 'error';
            $_SESSION['note_text'] = 'Select <b> Job </b> field properly.';

            $_SESSION['r_page'] = 'viewJobs';
            echo '<script>window.location.href = "recruiter.php?q='.$job_id.'";</script>';
            die();
        }

        // Current Date
        $posted_at = date("Y-m-d H:i:s");

        $sql = "UPDATE jobs SET job_title = '$job_title', locations = '$locations', skills = '$skills', qualifications = '$qualifications', experience = $experience, fld_id = $fld_id, salary = $salary, joining_date = '$joining_date', apply_by = '$apply_by', job_description = '$job_description',openings = $openings, posted_at = '$posted_at' WHERE job_id = '$job_id'";

        if ($apply_by < $joining_date) {
            if ($conn->query($sql) === TRUE) {
                $_SESSION['note_type'] = 'success';
                $_SESSION['note_text'] = '<b> Job </b> updated successfully.';

                $_SESSION['r_page'] = 'viewJobs';
                echo '<script>window.location.href = "recruiter.php";</script>';
                exit();
            } else {
                echo $conn->error;
                $_SESSION['note_type'] = 'error';
                $_SESSION['note_text'] = 'Ohhh ! Something went wrong.';

                $_SESSION['r_page'] = 'viewJobs';
                echo '<script>window.location.href = "recruiter.php";</script>';
                exit();
            }
        } else {
            echo "noha";
            $_SESSION['note_type'] = 'error';
            $_SESSION['note_text'] = 'Apply Data not be less than Start Data.';

            $_SESSION['r_page'] = 'viewJobs';
            echo '<script>window.location.href = "recruiter.php";</script>';
            exit();
        }
    }
?>

    <form action="" method="post" autocomplete="off">
        <?php
        $fetch = "SELECT * FROM jobs WHERE job_id = '$job_id'";
        $result = $conn->query($fetch);
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
        ?>
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label for="job_title" class="form-label">Job Title : <sup class="text-danger">*</sup></label>
                        <input type="text" id="job_title" value="<?php echo $row['job_title']; ?>" name="job_title" class="form-control" placeholder="E.g. Web Developer" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="locations" class="form-label">Locations : <sup class="text-danger">*</sup></label>
                        <input type="text" class="form-control" value="<?php echo $row['locations']; ?>" id="locations" name="locations" data-role="tagsinput" placeholder="E.g. Mumbai , Nagpur" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="skills" class="form-label">Skills : <sup class="text-danger">*</sup></label>
                        <input type="text" class="form-control" value="<?php echo $row['skills']; ?>" name="skills" data-role="tagsinput" id="skills" placeholder="E.g. PHP,HTML,CSS" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="qualifications" class="form-label">Qualifications : <sup class="text-danger">*</sup></label>
                        <input type="text" class="form-control" value="<?php echo $row['qualifications']; ?>" data-role="tagsinput" name="qualifications" id="qualifications" placeholder="E.g. B.Sc. , M.C.A." required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="experience" class="form-label">Experience : <sup class="text-danger">*</sup></label>
                        <input type="number" class="form-control" value="<?php echo $row['experience']; ?>" name="experience" id="experience" placeholder="E.g. 2" required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="experience" class="form-label">Job Field / Category : <sup class="text-danger">*</sup></label>
                        <select class="form-select" name="fld_id" required>
                            <option value="0">Select a Fieldset</option>
                            <?php
                            $getF = "SELECT * FROM fields";
                            $resF = $conn->query($getF);
                            if ($resF->num_rows > 0) {
                                while ($fld = $resF->fetch_assoc()) {
                                    echo '<option value="' . $fld['fld_id'] . '"';

                                    echo $row['fld_id'] == $fld['fld_id'] ? "selected" : "";
                                    
                                    echo '>' . $fld['fld_title'] . '</option>';
                                }
                            }
                            ?>
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="salary" class="form-label">Salary : <sup class="text-danger">*</sup></label>
                        <input type="number" class="form-control" value="<?php echo $row['salary']; ?>" name="salary" id="salary" placeholder="E.g. 18000" required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="joining_date" class="form-label">Joining Date : <sup class="text-danger">*</sup></label>
                        <input type="date" class="form-control" value="<?php echo $row['joining_date']; ?>" name="joining_date" id="joining_date" placeholder="E.g. DD/MM/YYYY" required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="apply_by" class="form-label">Last Date : <sup class="text-danger">*</sup></label>
                        <input type="date" class="form-control" value="<?php echo $row['apply_by']; ?>" name="apply_by" id="apply_by" placeholder="E.g. DD/MM/YYYY" required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="openings" class="form-label">Number of Openings : <sup class="text-danger">*</sup></label>
                        <input type="number" class="form-control" value="<?php echo $row['openings']; ?>" name="openings" id="openings" placeholder="E.g. 6" required>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label for="job_description" class="form-label">Job Description : <sup class="text-danger">*</sup></label>
                        <textarea type="text" class="form-control summernote" name="job_description" required><?php echo $row['job_description']; ?></textarea>
                    </div>

                    <div class="col-md-2">
                        <button class="btn btn-info w-100" type="submit" name="editJob">Update</button>
                    </div>

                    <div class="col-md-2">
                        <button class="btn btn-outline-secondary w-100" type="reset">Clear</button>
                    </div>
                </div>
        <?php
            }
        } ?>
    </form>
<?php
}
?>