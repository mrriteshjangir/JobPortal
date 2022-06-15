<?php
// Get Field Id
if (isset($_GET['q'])) {
    $fld_id = $_GET['q'];
    if (isset($_POST['editFld'])) {
        $fld_title = mysqli_real_escape_string($conn, $_POST['fld_title']);
        
        $sql = "UPDATE fields SET fld_title = '$fld_title' WHERE fld_id = $fld_id";
        if ($conn->query($sql) === TRUE) {
            $_SESSION['note_type'] = 'success';
            $_SESSION['note_text'] = '<b> Field </b> updated successfully.';

            $_SESSION['a_page'] = 'viewFields';
            echo '<script>window.location.href = "administrator.php";</script>';
            exit();
        } else {
            echo $conn->error;
            $_SESSION['note_type'] = 'error';
            $_SESSION['note_text'] = 'Ohhh ! Something went wrong.';

            $_SESSION['a_page'] = 'viewFields';
            echo '<script>window.location.href = "administrator.php";</script>';
            exit();
        }
    }
?>

    <form action="" method="post" autocomplete="off">
        <?php
        $fetch = "SELECT * FROM fields WHERE fld_id = $fld_id";
        $result = $conn->query($fetch);
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
        ?>
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label for="fld_title" class="form-label">Field Title : <sup class="text-danger">*</sup></label>
                        <input type="text" id="fld_title" value="<?php echo $row['fld_title']; ?>" name="fld_title" class="form-control" placeholder="E.g. Software" required>
                    </div>

                    <div class="col-md-2 mb-3">
                        <button class="btn btn-info" type="submit" name="editFld">Update</button>
                    </div>

                    <div class="col-md-2">
                        <button class="btn btn-outline-secondary" type="reset">Clear</button>
                    </div>
                </div>
        <?php
            }
        } ?>
    </form>
<?php
}
?>