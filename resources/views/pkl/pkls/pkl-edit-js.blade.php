<script>
    $(document).on('change', '.member-role', function () {
        let id = $(this).attr('id');
        let roleId = $(this).val();

        $.ajax({
            url: "../../anggota-pkl/" + id,
            type: 'POST',
            data: {
                '_method': 'PUT',
                'pkl_member_role_id': roleId,
            },
            success: function () {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil Diperbaharui',
                    showConfirmButton: false,
                    timer: 1500
                })
            }
        });
    })

</script>
