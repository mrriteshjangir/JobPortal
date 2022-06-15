<table class="table table-hover dataTables">
    <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">Job Title</th>
            <th scope="col">Status</th>
            <th scope="col">Details</th>
            <th scope="col">Added At</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sr = 0;
        $fetch = "SELECT * FROM jobs";
        $result = $conn->query($fetch);
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
        ?>
                <tr>
                    <th scope="row"><?php echo ++$sr; ?></th>

                    <td><?php echo $row['job_title'] ?></td>

                    <td>
                        <?php
                        if ($row['apply_by'] > date("Y-m-d")) {
                            if ($row['job_status'] == 1) {
                                echo "<span class='badge rounded-pill bg-success' type='button'> Active </span>";
                            } else {
                                echo "<span class='badge rounded-pill bg-danger' type='button'> Deactivated </span>";
                            }
                        } else {
                            echo "<span class='badge rounded-pill bg-danger'> Expired </span>";
                        }
                        ?>

                    </td>

                    <td>
                        <form action="details.php" method="post" id="form<?php echo $row['job_id']; ?>">
                            <input type="hidden" name="job_id" value="<?php echo $row['job_id']; ?>">
                            <i class="fa fa-list-alt btn btn-info btn-sm" type="button" onclick="document.getElementById('form<?php echo $row['job_id']; ?>').submit();"></i>
                        </form>
                    </td>

                    <td>
                        <?php $cleanTime = getTime($row['posted_at']);
                        echo $cleanTime[0] . ' | ' . $cleanTime[1];
                        ?>
                    </td>
                </tr>
        <?php
            }
        } else {
            echo "
            <tr class='text-center'>
                <th colspan='3' class='text-danger'> No jobs found </th>
            </tr>
        ";
        } ?>
    </tbody>
</table>