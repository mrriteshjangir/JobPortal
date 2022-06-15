<table class="table table-hover dataTables">
    <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">Job Title</th>
            <th scope="col">Info</th>
            <th scope="col">Applied On</th>
            <th scope="col">Greeting/Review</th>
            <th scope="col">Status</th>
            <th scope="col">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sr = 0;
        $fetch = "SELECT * FROM applications INNER JOIN jobs ON applications.job_id = jobs.job_id 
            INNER JOIN recruiter ON jobs.rec_id = recruiter.rec_id Where applications.js_id = " . $_COOKIE['jobseeker'] . " AND jobs.job_status = 1 AND recruiter.ac_status = 1 ORDER BY applications.applied_at DESC";
        $result = $conn->query($fetch);
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
        ?>
                <tr>
                    <th scope="row"><?php echo ++$sr; ?></th>

                    <td><?php echo $row['job_title'] ?></td>

                    <td>
                        <form action="details.php" method="post" id="form<?php echo $row['job_id']; ?>">
                            <input type="hidden" name="job_id" value="<?php echo $row['job_id']; ?>">
                            <i class="fa fa-list-alt btn btn-info btn-sm" type="button" onclick="document.getElementById('form<?php echo $row['job_id']; ?>').submit();"></i>
                        </form>
                    </td>

                    <td>
                        <?php $cleanTime = getTime($row['applied_at']);
                        echo $cleanTime[0] . ' | ' . $cleanTime[1];
                        ?>
                    </td>

                    <td>
                        <i class="fa fa-comment btn btn-info btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#app-info<?php echo $sr; ?>"></i>
                    </td>

                    <td>
                        <?php
                        if ($row['app_status'] == 1) {
                            echo '<span class="badge rounded-pill bg-primary"> APPLIED </span>';
                        } else if ($row['app_status'] == 2) {
                            echo '<span class="badge rounded-pill bg-warning"> UNDER REVIEW </span>';
                        } else if ($row['app_status'] == 3) {
                            echo '<span class="badge rounded-pill bg-success"> SELECTED </span>';
                        }else {
                            echo '<span class="badge rounded-pill bg-danger"> REJECTED </span>';
                        }
                        ?>
                    </td>
                    <td>
                        <button onclick="alertDeleteApp('<?php echo $row['app_id']; ?>')" class="btn btn-danger btn-sm">
                            <i class="fa fa-trash" aria-hidden="true"></i>
                        </button>
                    </td>
                </tr>

                <!-- Modal -->
                <div class="modal fade" id="app-info<?php echo $sr; ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="staticBackdropLabel">Your greetig 🎀</h5>
                                <button type="close" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body pe-3 pt-2">
                                <h6>Location selected
                                    <span class="badge bg-info ms-2"><?php echo $row['job_location']; ?></span>
                                </h6>
                                
                                <h6 class="mt-3">Yours Greetig message</h6>
                                <p class="justify-text m-0 shadow-lg p-2 rounded">
                                    <?php echo $row['greetig']; ?>
                                </p>
                                <?php
                                    if(isset($row['remark'])){
                                        echo '
                                        <h6 class="mt-3">Recruiters Review message</h6>
                                        <p class="justify-text m-0 shadow-lg p-2 rounded">
                                            '.$row['remark'].'
                                        </p>
                                        ';
                                    } else {
                                        echo '<p class="text-danger mt-3"> Review will be here, after recruiters update.</p>';
                                    }
                                ?>
                            </div>
                            <div class="modal-footer">
                                <button type="close" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
        <?php
            }
        } else {
            echo "
            <tr class='text-center'>
                <th colspan='7' class='text-danger'> No job applicaton found </th>
            </tr>
        ";
        } ?>
    </tbody>
</table>

<script>
    function alertDeleteApp(q) {
        Swal.fire({
                title: 'Are you sure?',
                text: "You want to delete this application ?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            })
            .then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "jobseeker/deleteApplication.php?q=" + q;
                }
            })
    }
</script>