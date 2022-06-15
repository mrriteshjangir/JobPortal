<button class="btn btn-info btn-sm mb-3" data-bs-toggle="modal" data-bs-target="#addField">Add Field</button>
<div class="modal fade" id="addField" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="administrator/addField.php" method="POST">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="staticBackdropLabel">Add new field 💻</h5>
                    <button type="reset" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <input class="form-control" type="text" name="fld_title" placeholder="Add new field" required/>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="reset" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="add" class="btn btn-primary">Add</button>
                </div>
            </div>
        </form>
    </div>
</div>
<table class="table table-hover dataTables">
    <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">Fields Title</th>
            <th scope="col">Added At</th>
            <th scope="col">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sr = 0;
        $fetch = "SELECT * FROM fields";
        $result = $conn->query($fetch);
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
        ?>
                <tr>
                    <th scope="row"><?php echo ++$sr; ?></th>
                    <td><?php echo $row['fld_title'] ?></td>
                    
                    <td>
                        <?php $cleanTime = getTime($row['posted_on']);
                        echo $cleanTime[0] . ' | ' . $cleanTime[1];
                        ?>
                    </td>

                    <td>
                        <button onclick="alertEditFld('<?php echo $row['fld_id']; ?>')" class="btn btn-primary btn-sm">
                            <i class="fa fa-edit" aria-hidden="true"></i>
                        </button>
                        <button onclick="alertDeleteFld('<?php echo $row['fld_id']; ?>')" class="btn btn-danger btn-sm">
                            <i class="fa fa-trash" aria-hidden="true"></i>
                        </button>
                    </td>
                </tr>
        <?php
            }
        } else {
            echo "
            <tr class='text-center'>
                <th colspan='3' class='text-danger'> No fields found </th>
            </tr>
        ";
        } ?>
    </tbody>
</table>

<script>
    function alertEditFld(q) {
        Swal.fire({
                title: 'Are you sure?',
                text: "You want to edit this Field ?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, edit it!'
            })
            .then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "administrator.php?q=" + q;
                }
            })
    }

    function alertDeleteFld(q) {
        Swal.fire({
                title: 'Are you sure?',
                text: "You want to delete this Field ?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            })
            .then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "administrator/deleteField.php?q=" + q;
                }
            })
    }
</script>