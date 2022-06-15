<?php
if (isset($_POST['updateAc'])) {
    // Save address to DB
    $dir = 'uploads/cv/';

    $fileInit = 'CV-';
    $type = 'document';
    $canDo = 0;

    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $skills = mysqli_real_escape_string($conn, $_POST['skills']);

    require_once('./includes/fileUpload.php');

    if (empty($_FILES['myFile']['name'])) {
        $sql = "UPDATE jobseeker SET fullname = '$fullname', email = '$email', skills = '$skills' WHERE js_id = " .  $_COOKIE['jobseeker'] . "";
        $canDo = 1;
    } else if ($status != 0) {
        if (move_uploaded_file($_FILES['myFile']['tmp_name'], $path)) {
            // Delete From folder
            
            if(!empty($_POST['filePath'])){
                unlink("./" . $_POST['filePath']);
            }

            $sql = "UPDATE jobseeker SET fullname = '$fullname', email = '$email', skills = '$skills',cv = '$path' WHERE js_id = " .  $_COOKIE['jobseeker'] . "";
            $canDo = 1;
        }
    }
    if ($canDo == 1) {
        if ($conn->query($sql) === TRUE) {
            $_SESSION['note_type'] = 'success';
            $_SESSION['note_text'] = '<b> Profile </b> updated successfully.';

            $_SESSION['j_page'] = "profile";

        } else {
            echo $conn->error;

            $_SESSION['note_type'] = 'error';
            $_SESSION['note_text'] = 'Ohhh ! Something went wrong.';

            $_SESSION['j_page'] = "profile";

        }
    }
} ?>
<form action="" method="POSt" enctype="multipart/form-data" autocomplete="off">
    
    <div class="row">
        <?php
        $fetch = "SELECT * FROM jobseeker WHERE js_id = " . $_COOKIE['jobseeker'] . "";
        $result = $conn->query($fetch);
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
        ?>
                <div class="col-md-8 mb-3">
                    <label for="fullname" class="form-label">Full Name : <sup class="text-danger">*</sup></label>
                    <input type="text" class="form-control" value="<?php if ($row['fullname'] != NULL) {
                                                                        echo $row['fullname'];
                                                                    } ?>" name="fullname" id="fullname" placeholder="E.g. Amit Vikas Sharma" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="cv" class="form-label">
                        Upload Resume / CV : <?php if ($row['cv'] == NULL) {
                                            echo '<sup class="text-danger">*</sup>';
                                        } else { echo '<sup class="text-info">Not Mandatory</sup>'; } ?>
                    </label>
                    <input type="file" class="form-control" name="myFile" id="cv" <?php if ($row['cv'] == NULL) {
                                                                                        echo 'required';
                                                                                    } ?>>

                    <?php if ($row['cv'] != NULL) {
                        echo '
                        <a class="text-decoration-none text-danger" href="' . $row['cv'] . '" target="_blank">
                            click here to see your current resume / cv
                        </a>
                    ';
                    } ?>


                    <!-- Old file value,If exits -->
                    <input type="hidden" name="filePath" value="<?php if ($row['cv'] != NULL) {
                                                                    echo $row['cv'];
                                                                } ?>">
                </div>

                
                <div class="col-md-12 mb-3">
                    <label for="email" class="form-label">Email : <sup class="text-danger">*</sup></label>
                    <input type="email" class="form-control" value="<?php if ($row['email'] != NULL) {
                                                                        echo $row['email'];
                                                                    } ?>" name="email" id="email" placeholder="E.g. xyz@gmail.com" required>
                </div>
                <div class="col-md-12 mb-3">
                    <label " class="form-label">Skills : <sup class="text-danger">*</sup></label>
                    <input type="text" class="form-control" value="<?php if ($row['skills'] != NULL) {
                                                                        echo $row['skills'];
                                                                    } ?>" name="skills" data-role="tagsinput" placeholder="E.g. PHP, HTML" required>
                </div>
        <?php }
        } ?>
        <div class="col-md-2">
            <button class="btn btn-info w-100" type="submit" name="updateAc">Save</button>
        </div>
        <div class="col-md-2">
            <button class="btn btn-outline-secondary w-100" type="reset">Clear</button>
        </div>
    </div>
</form>