<table class="table table-hover dataTables">
    <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">Job Title</th>
            <th scope="col">Resume</th>
            <th scope="col">Applied On</th>
            <th scope="col">Status</th>
            <th scope="col">Mark As</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sr = 0;
        $fetch = "SELECT * FROM applications INNER JOIN jobs ON applications.job_id = jobs.job_id  INNER JOIN jobseeker ON applications.js_id = jobseeker.js_id INNER JOIN recruiter ON jobs.rec_id = recruiter.rec_id Where jobs.rec_id = " . $_COOKIE['recruiter'] . "  ORDER BY applications.applied_at DESC";
        $result = $conn->query($fetch);
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
        ?>
                <tr>
                    <th scope="row"><?php echo ++$sr; ?></th>

                    <td><?php echo $row['job_title'] ?></td>

                    <td>
                        <i class="fa fa-file btn btn-info btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#app-info<?php echo $sr; ?>"></i>
                    </td>

                    <td>
                        <?php $cleanTime = getTime($row['applied_at']);
                        echo $cleanTime[0] . ' | ' . $cleanTime[1];
                        ?>
                    </td>


                    <td>
                        <?php
                        if ($row['app_status'] == 1) {
                            echo '<span class="badge rounded-pill bg-primary"> APPLIED </span>';
                        } else if ($row['app_status'] == 2) {
                            echo '<span class="badge rounded-pill bg-warning"> UNDER REVIEW </span>';
                        } else if ($row['app_status'] == 3) {
                            echo '<span class="badge rounded-pill bg-success"> SELECTED </span>';
                        } else {
                            echo '<span class="badge rounded-pill bg-danger"> REJECTED </span>';
                        }
                        ?>
                    </td>
                    <td>
                        <i class="fa fa-sliders btn btn-info btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#mark-as<?php echo $sr; ?>"></i>

                    </td>
                </tr>

                <!-- Modal -->
                <div class="modal fade" id="app-info<?php echo $sr; ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content">

                            <div class="modal-body">
                                <!-- Close Model -->
                                <button type="button" class="btn-close btn-sm float-end bg-danger" data-bs-dismiss="modal" aria-label="Close"></button>

                                <!-- Job Informations -->
                                <div class="row mt-4">
                                    <div class="col-md-12">
                                        <h5 class="text-light bg-secondary rounded p-1">
                                            <i class="fa fa-envelope text-info me-2"></i>Job Seekers greating message 🎀
                                        </h5>
                                        <p class="justify-text m-0 shadow-lg p-2 rounded">
                                            <?php echo $row['greetig']; ?>
                                        </p>
                                    </div>
                                    <div class="col-md-12 mt-2">
                                        <h5 class="text-light bg-secondary rounded p-1">
                                            <i class="fa fa-file text-info me-2"></i>Resume
                                        </h5>
                                    </div>
                                    <row class="col-md-12 mt-2">
                                        <iframe src="<?php echo $row['cv']; ?>" frameborder="0" width="100%" height="700px"></iframe>
                                    </row>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal -->
                <div class="modal fade" id="mark-as<?php echo $sr; ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <form action="recruiter/reviewForJob.php" method="POST">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="staticBackdropLabel">Set application status & Write review 🚀</h5>
                                    <button type="reset" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label for="app_status" class="form-label">Change application status :</label>
                                        <select id="app_status" name="app_status" class="form-select" required>
                                            <option value="2">Under Review</option>
                                            <option value="3">Select</option>
                                            <option value="0">Reject</option>
                                        </select>
                                    </div>
                                    <textarea class="form-control" name="remark" rows="5" placeholder="Please provide a review ?" required></textarea>
                                    <input type="hidden" name="app_id" value="<?php echo $row['app_id']; ?>" />
                                    <div class="text-end text-danger mt-2"><span>*All fileds are mandatory.</span></div>
                                </div>
                                <div class="modal-footer">
                                    <button type="reset" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" name="sendReview" class="btn btn-primary">Send review</button>
                                </div>
                            </div>
                        </form>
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