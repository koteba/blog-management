<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function () {
        // Attach to all forms with class 'confirm-delete'
        document.querySelectorAll('form.confirm-delete').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();

                swal({
                    title: 'هل أنت متأكد من الحذف؟',
                    text: 'لن تتمكن من استعادة هذا العنصر بعد الحذف!',
                    icon: 'warning',
                    buttons: {
                        cancel: {
                            text: 'إلغاء',
                            value: null,
                            visible: true,
                            className: 'btn btn-secondary',
                        },
                        confirm: {
                            text: 'حذف',
                            value: true,
                            visible: true,
                            className: 'btn btn-danger'
                        }
                    },
                    dangerMode: true,
                }).then(function (willDelete) {
                    if (willDelete) {
                        // submit the form programmatically
                        form.submit();
                    }
                }).catch(function () {/* noop */});
            });
        });
    });
</script>

