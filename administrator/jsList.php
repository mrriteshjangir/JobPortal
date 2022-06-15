<table class="table table-hover dataTables">
    <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">Name / Email</th>
            <th scope="col">Resume</th>
            <th scope="col">Skill(s)</th>
            <th scope="col">Joining Date</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sr = 0;
        $fetch = "SELECT * FROM jobseeker";
        $result = $conn->query($fetch);
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
        ?>
                <tr>
                    <th scope="row"><?php echo ++$sr; ?></th>

                    <td><?php echo $row['fullname'] ?> <br> <a href="mailto:<?php echo $row['email'] ?>" target="_blank"><?php echo $row['email'] ?></a></td>

                    <td>
                        <i class="fa fa-file btn btn-info btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#js-info<?php echo $sr; ?>"></i>
                    </td>

                    <td>
                        <?php
                        $arraySkill = explode(",", $row['skills']);

                        foreach ($arraySkill as $signleSkill) {
                            $signleSkill = trim($signleSkill);
                            echo '<span class="badge rounded-pill bg-secondary me-1">' . $signleSkill . '</span>';
                        }
                        ?>
                    </td>

                    <td>
                        <?php $cleanTime = getTime($row['reg_date']);
                        echo $cleanTime[0] . ' | ' . $cleanTime[1];
                        ?>
                    </td>
                </tr>

                <!-- Modal -->
                <div class="modal fade" id="js-info<?php echo $sr; ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content">

                            <div class="modal-body">
                                <!-- Close Model -->
                                <button type="button" class="btn-close btn-sm float-end bg-danger" data-bs-dismiss="modal" aria-label="Close"></button>

                                <!-- Job Informations -->
                                <div class="row mt-4">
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

        <?php
            }
        } else {
            echo "
            <tr class='text-center'>
                <th colspan='6' class='text-danger'> No job seeker(s) found </th>
            </tr>
        ";
        } ?>
    </tbody>
</table>