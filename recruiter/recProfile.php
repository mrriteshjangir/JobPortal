<?php
if (isset($_POST['updateAccount'])) {
    // Save address to DB
    $dir = 'uploads/recruiter/logo/';

    $fileInit = 'LOGO-';
    $type = 'image';
    $canDo = 0;

    $recruiterName = mysqli_real_escape_string($conn, $_POST['recruiterName']);
    $companyName = mysqli_real_escape_string($conn, $_POST['companyName']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $companyWebsite = mysqli_real_escape_string($conn, $_POST['companyWebsite']);

    require_once('./includes/fileUpload.php');

    if (empty($_FILES['myFile']['name'])) {
        $sql = "UPDATE recruiter SET fullname = '$recruiterName',company_name = '$companyName',website = '$companyWebsite', email = '$email' WHERE rec_id = " .  $_COOKIE['recruiter'] . "";
        $canDo = 1;
    } else if ($status != 0) {
        if (move_uploaded_file($_FILES['myFile']['tmp_name'], $path)) {
            // Delete From folder
            if(!empty($_POST['filePath'])){
                unlink("./" . $_POST['filePath']);
            }

            $sql = "UPDATE recruiter SET fullname = '$recruiterName',company_name = '$companyName',logo = '$path',website = '$companyWebsite', email = '$email' WHERE rec_id = " .  $_COOKIE['recruiter'] . "";
            $canDo = 1;
        }
    }
    if ($canDo == 1) {
        if ($conn->query($sql) === TRUE) {
            $_SESSION['note_type'] = 'success';
            $_SESSION['note_text'] = '<b> Profile </b> updated successfully.';

            $_SESSION['r_page'] = "profile";

        } else {
            $_SESSION['note_type'] = 'error';
            $_SESSION['note_text'] = 'Ohhh ! Something went wrong.';

            $_SESSION['r_page'] = "profile";

        }
    }
} ?>
<form action="" method="post" enctype="multipart/form-data" autocomplete="off">
    <div class="row">
        <?php
        $fetch = "SELECT * FROM recruiter WHERE rec_id = " . $_COOKIE['recruiter'] . "";
        $result = $conn->query($fetch);
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
        ?>
                <div class="col-md-8 mb-3">
                    <label for="companyName" class="form-label">Company Name : <sup class="text-danger">*</sup></label>
                    <input type="text" class="form-control" value="<?php if ($row['company_name'] != NULL) {
                                                                        echo $row['company_name'];
                                                                    } ?>" name="companyName" id="companyName" placeholder="E.g. Extension IT Solutions" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="logo" class="form-label">
                        Company Logo : <?php if ($row['logo'] == NULL) {
                                            echo '<sup class="text-danger">*</sup>';
                                        } else { echo '<sup class="text-info">Not Mandatory</sup>'; } ?>
                    </label>
                    <input type="file" class="form-control" name="myFile" id="logo" <?php if ($row['logo'] == NULL) {
                                                                                        echo 'required';
                                                                                    } ?>>

                    <?php if ($row['logo'] != NULL) {
                        echo '
                        <a class="text-decoration-none text-danger" href="' . $row['logo'] . '" target="_blank">
                            click here to see your current logo
                        </a>
                    ';
                    } ?>


                    <!-- Old file value,If exits -->
                    <input type="hidden" name="filePath" value="<?php if ($row['logo'] != NULL) {
                                                                    echo $row['logo'];
                                                                } ?>">
                </div>

                <div class="col-md-12 mb-3">
                    <label for="recruiterName" class="form-label">Recruiter Name : <sup class="text-danger">*</sup></label>
                    <input type="text" class="form-control" value="<?php if ($row['fullname'] != NULL) {
                                                                        echo $row['fullname'];
                                                                    } ?>" name="recruiterName" id="recruiterName" placeholder="E.g. John Deo" required>
                </div>
                <div class="col-md-12 mb-3">
                    <label for="email" class="form-label">Email : <sup class="text-danger">*</sup></label>
                    <input type="email" class="form-control" value="<?php if ($row['email'] != NULL) {
                                                                        echo $row['email'];
                                                                    } ?>" name="email" id="email" placeholder="E.g. contact@extensionitsolutions.in" required>
                </div>
                <div class="col-md-12 mb-3">
                    <label for="companyWebsite" class="form-label">Company Website : <sup class="text-danger">*</sup></label>
                    <input type="url" class="form-control" value="<?php if ($row['website'] != NULL) {
                                                                        echo $row['website'];
                                                                    } ?>" name="companyWebsite" id="companyWebsite" placeholder="E.g. http://www.extensionitsolutions.in" required>
                </div>
        <?php }
        } ?>
        <div class="col-md-2">
            <button class="btn btn-info w-100" type="submit" name="updateAccount">Save</button>
        </div>
        <div class="col-md-2">
            <button class="btn btn-outline-secondary w-100" type="reset">Clear</button>
        </div>
    </div>
</form>