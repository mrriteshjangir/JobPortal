<!-- Bootstrap 5 JS -->
<script src="./assets/js/bootstrap.min.js"></script>

<!-- Sweet Alert 2 -->
<script src="./assets/js/sweet-alert.min.js"></script>

<!-- Tags Input JS -->
<script src="./assets/js/bootstrap-tagsinput.js"></script>

<!-- Summernote JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-bs5.min.js"></script>

<!-- data Table -->
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>

<!-- Important JS -->
<script type="text/javascript">
    // Logout Logic
    $(document).ready(function() {
        $('.logout').click(function() {

            Swal.fire({
                title: 'Do you want to logout ?',
                showDenyButton: true,
                confirmButtonText: 'Yes',
                denyButtonText: `No`,
            }).then((result) => {
                /* Read more about isConfirmed, isDenied below */
                if (result.isConfirmed) {
                    var clickBtnName = $(this).attr("name");
                    var ajaxurl = './includes/logout.php',
                        data = {
                            'action': clickBtnName
                        };
                    $.post(ajaxurl, data, function(response) {
                        Swal.fire({
                            title: 'Logged out successfully',
                            icon: 'success',
                            confirmButtonText: 'Done',
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = 'login.php';
                            }
                        })
                    });
                } else if (result.isDenied) {
                    Swal.fire('Logout process stoped', '', 'info')
                }
            })


        });
    });

    // Summer note

    $(document).ready(function() {
        $('.summernote').summernote({
            height: 150,
            focus: true
        });
    });

    // tags
    $(function() {
        $('input')
            .on('change', function(event) {
                var $element = $(event.target);
                var $container = $element.closest('.example');

                if (!$element.data('tagsinput')) return;

                var val = $element.val();
                if (val === null) val = 'null';
                var items = $element.tagsinput('items');

                $('code', $('pre.val', $container)).html(
                    $.isArray(val) ?
                    JSON.stringify(val) :
                    '"' + val.replace('"', '\\"') + '"'
                );
                $('code', $('pre.items', $container)).html(
                    JSON.stringify($element.tagsinput('items'))
                );
            })
            .trigger('change');
    });

    // Data tabale
    $(document).ready(function() {
        $('.dataTables').DataTable();
    });
</script>



<?php if (isset($_SESSION['note_text'])) { ?>
    <script type="text/javascript">
        Swal.fire({
            title: '<?php echo $_SESSION["note_text"]; ?>',
            icon: '<?php echo $_SESSION["note_type"]; ?>',
            confirmButtonText: 'Ok',
        });
    </script>
<?php
    unset($_SESSION['note_type']);
    unset($_SESSION['note_text']);
}
?>