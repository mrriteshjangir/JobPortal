<table class="table table-hover dataTables">
    <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">Job Title</th>
            <th scope="col">Info</th>
            <th scope="col">Posted At</th>
            <th scope="col">Status</th>
            <th scope="col">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sr = 0;
        $fetch = "SELECT * FROM jobs INNER JOIN fields ON jobs.fld_id = fields.fld_id WHERE jobs.rec_id = " . $_COOKIE['recruiter'] . "";
        $result = $conn->query($fetch);
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
        ?>
                <tr>
                    <th scope="row"><?php echo ++$sr; ?></th>
                    <td><?php echo $row['job_title'] ?></td>
                    <td>
                        <i class="fa fa-list-alt btn btn-info" type="button" data-bs-toggle="modal" data-bs-target="#job-info<?php echo $sr; ?>"></i>
                    </td>

                    <td>
                        <?php $cleanTime = getTime($row['posted_at']);
                        echo $cleanTime[0] . ' | ' . $cleanTime[1];
                        ?>
                    </td>

                    <td>
                        <?php
                        if ($row['apply_by'] > date("Y-m-d")) {
                            if ($row['job_status'] == 1) {
                                echo "<span class='badge rounded-pill bg-success' title='click to deactivate job' type='button' ";
                        ?>
                                onclick="alertHideJob('<?php echo $row['job_id']; ?>')"
                            <?php
                                echo " style='cursor:pointer'> Active </span>";
                            } else {
                                echo "<span class='badge rounded-pill bg-danger' title='click to reactivate job' type='button' ";
                            ?>
                                onclick="alertShowJob('<?php echo $row['job_id']; ?>')"
                        <?php echo " style='cursor:pointer'> Deactivated </span>";
                            }
                        } else {
                            echo "<span class='badge rounded-pill bg-danger'> Expired </span>";
                        }
                        ?>
                    </td>

                    <td>
                        <button onclick="alertEditJob('<?php echo $row['job_id']; ?>')" class="btn btn-primary btn-sm">
                            <i class="fa fa-edit" aria-hidden="true"></i>
                        </button>
                        <button onclick="alertDeleteJob('<?php echo $row['job_id']; ?>')" class="btn btn-danger btn-sm">
                            <i class="fa fa-trash" aria-hidden="true"></i>
                        </button>
                    </td>
                </tr>

                <!-- Modal -->
                <div class="modal fade" id="job-info<?php echo $sr; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-body">
                                <!-- Close Model -->
                                <button type="button" class="btn-close btn-sm float-end bg-danger" data-bs-dismiss="modal" aria-label="Close"></button>

                                <!-- Job Informations -->
                                <div class="row mt-4">
                                    <div class="col-md-12">
                                        <h5 class="text-light bg-secondary rounded p-1">
                                            <i class="fa fa-header text-info me-2"></i>Job Title
                                        </h5>
                                        <p class="fs-5 fw-bolder"><i class="fa fa-users text-info me-2"></i><?php echo $row['job_title'] ?></p>
                                    </div>
                                    <div class="col-md-6">
                                        <h5 class="text-light bg-secondary rounded p-1">
                                            <i class="fa fa-map-marker text-info me-2"></i>Locations
                                        </h5>
                                        <?php
                                        $arrayLoc = explode(",", $row['locations']);

                                        $style = array('primary', 'secondary', 'success', 'danger', 'warning text-dark', 'info text-dark', 'light text-dark', 'dark');

                                        $count = 0;

                                        foreach ($arrayLoc as $signleLoc) {
                                            if ($count == 8) {
                                                $count = 0;
                                            }
                                            $signleLoc = trim($signleLoc);
                                            echo '<span class="badge rounded-pill bg-' . $style[$count] . ' me-1">' . $signleLoc . '</span>';
                                            $count++;
                                        }
                                        ?>
                                    </div>
                                    <div class="col-md-6">
                                        <h5 class="text-light bg-secondary rounded p-1">
                                            <i class="fa fa-cogs text-info me-2"></i>Skills
                                        </h5>
                                        <?php
                                        $arraySkill = explode(",", $row['skills']);

                                        $count = 7;

                                        foreach ($arraySkill as $signleSkill) {
                                            if ($count == -1) {
                                                $count = 7;
                                            }
                                            $signleSkill = trim($signleSkill);
                                            echo '<span class="badge rounded-pill bg-' . $style[$count] . ' me-1">' . $signleSkill . '</span>';
                                            $count--;
                                        }
                                        ?>
                                    </div>
                                    <div class="col-md-6 mt-3">
                                        <h5 class="text-light bg-secondary rounded p-1">
                                            <i class="fa fa-graduation-cap text-info me-2"></i>Qualifications
                                        </h5>
                                        <?php
                                        $arrayQualli = explode(",", $row['qualifications']);

                                        $count = 4;

                                        foreach ($arrayQualli as $signleQualli) {
                                            if ($count == 8) {
                                                $count = 0;
                                            }
                                            $signleQualli = trim($signleQualli);
                                            echo '<span class="badge rounded-pill bg-' . $style[$count] . ' me-1">' . $signleQualli . '</span>';
                                            $count++;
                                        }
                                        ?>
                                    </div>

                                    <div class="col-md-3 mt-3">
                                        <h5 class="text-light bg-secondary rounded p-1">
                                            <i class="fa fa-history text-info me-2"></i>Experience
                                        </h5>
                                        <span class="badge rounded-pill bg-<?php echo $style[3]; ?>">
                                            <?php if ($row['experience'] == 0) {
                                                echo 'Fresher';
                                            } else {
                                                echo $row['experience'] . '  Years';
                                            } ?>
                                        </span>
                                    </div>
                                    <div class="col-md-3  mt-3">
                                        <h5 class="text-light bg-secondary rounded p-1">
                                            <i class="fa fa-map-signs text-info me-2"></i>Field Name
                                        </h5>
                                        <span class="badge rounded-pill bg-<?php echo $style[0]; ?>">
                                            <?php echo $row['fld_title']; ?>
                                        </span>
                                    </div>
                                    <div class="col-md-3  mt-3">
                                        <h5 class="text-light bg-secondary rounded p-1">
                                            <i class="fa fa-money text-info me-2"></i>Salary
                                        </h5>
                                        <span class="badge rounded-pill bg-<?php echo $style[4]; ?>">
                                            ₹ <?php echo $row['salary']; ?>
                                        </span>

                                    </div>
                                    <div class="col-md-3  mt-3">
                                        <h5 class="text-light bg-secondary rounded p-1">
                                            <i class="fa fa-calendar text-info me-2"></i>Joining Date
                                        </h5>
                                        <span class="badge rounded-pill bg-<?php echo $style[5]; ?>">
                                            <?php echo $row['joining_date']; ?>
                                        </span>
                                    </div>
                                    <div class="col-md-3  mt-3">
                                        <h5 class="text-light bg-secondary rounded p-1">
                                            <i class="fa fa-hourglass-end text-info me-2"></i>Last Date
                                        </h5>
                                        <span class="badge rounded-pill bg-<?php echo $style[2]; ?>">
                                            <?php echo $row['apply_by']; ?>
                                        </span>
                                    </div>
                                    <div class="col-md-3  mt-3">
                                        <h5 class="text-light bg-secondary rounded p-1">
                                            <i class="fa fa-list-ol text-info me-2"></i>Openings
                                        </h5>
                                        <span class="badge rounded-pill bg-<?php echo $style[7]; ?>">
                                            <?php echo $row['openings']; ?>
                                        </span>
                                    </div>
                                    <div class="col-md-12 mt-3">
                                        <h5 class="text-light bg-secondary rounded p-1">
                                            <i class="fa fa-file-text text-info me-2"></i>Job Description
                                        </h5>
                                        <?php echo $row['job_description']; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        <?php
            }
        } else {
            echo "
            <tr class='text-center'>
                <th colspan='6' class='text-danger'> No jobs found </th>
            </tr>
        ";
        } ?>
    </tbody>
</table>

<script>
    function alertEditJob(q) {
        Swal.fire({
                title: 'Are you sure?',
                text: "You want to edit this Job ?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, edit it!'
            })
            .then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "recruiter.php?q=" + q;
                }
            })
    }

    function alertHideJob(q) {
        Swal.fire({
                title: 'Are you sure?',
                text: "You want to deactive this Job ?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, do it!'
            })
            .then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "recruiter/deactiveJob.php?q=" + q;
                }
            })
    }

    function alertShowJob(q) {
        Swal.fire({
                title: 'Are you sure?',
                text: "You want to re-active this Job ?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, do it!'
            })
            .then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "recruiter/reactiveJob.php?q=" + q;
                }
            })
    }

    function alertDeleteJob(q) {
        Swal.fire({
                title: 'Are you sure?',
                text: "You want to delete this Job ?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            })
            .then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "recruiter/deleteJob.php?q=" + q;
                }
            })
    }
</script>