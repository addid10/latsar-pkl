<script>
    let dataTable = $('#table-target').DataTable({
        "responsive": true,
        "autoWidth": false,
        "ajax": "persetujuan-sertifikasi",
        "columns": [{
                data: 'student.user.full_name'
            },
            {
                "render": function (data, type, full, meta) {
                    return `${full.schedule.certification.type.name}: ${full.schedule.certification.name}`;
                }
            },
            {
                sortable: false,
                "render": function (data, type, full, meta) {
                    return `
                    <button id="${full.id}"
                    class="btn btn-icon btn-success approve"
                    data-bs-toggle="tooltip" data-bs-offset="0,4"
                    data-bs-placement="top" data-bs-html="true" title="Setuju">
                    <span class="tf-icons bx bx-check"></span>
                    </button>
                    <button id="${full.id}"
                    class="btn btn-icon btn-danger decline"
                    data-bs-toggle="tooltip" data-bs-offset="0,4"
                    data-bs-placement="top" data-bs-html="true" title="Tolak">
                    <span class="tf-icons bx bx-x"></span>
                    </button>`
                }
            }
        ],
        "initComplete": function (settings, json) {
            $('[data-bs-toggle="tooltip"]').tooltip({
                "html": true,
            })
        },
    })

    $('#table-target tbody').on('click', '.decline', function () {
        let id = $(this).attr("id")

        Swal.fire({
            title: 'Yakin?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#0369a1',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yakin',
            didClose: () => {
                Swal.showLoading()
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "persetujuan-sertifikasi/" + id,
                    type: 'DELETE',
                    success: function () {
                        Swal.fire({
                                icon: 'success',
                                title: 'Berhasil ditolak',
                                showConfirmButton: false,
                                timer: 1500
                            })
                            .then(function () {
                                dataTable.ajax.reload()
                            })
                    }
                });
            } else if (result.isDismissed) {
                Swal.fire({
                    icon: 'error',
                    title: 'Dibatalkan',
                    showConfirmButton: false,
                    timer: 1500
                })
            }
        })
    })

    $('#table-target tbody').on('click', '.approve', function () {
        let id = $(this).attr("id")

        Swal.fire({
            title: 'Yakin?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#0369a1',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yakin',
            didClose: () => {
                Swal.showLoading()
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "persetujuan-sertifikasi/" + id,
                    type: 'POST',
                    data: {
                        '_method': 'PUT'
                    },
                    success: function () {
                        Swal.fire({
                                icon: 'success',
                                title: 'Berhasil diterima',
                                showConfirmButton: false,
                                timer: 1500
                            })
                            .then(function () {
                                dataTable.ajax.reload()
                            })
                    }
                });
            } else if (result.isDismissed) {
                Swal.fire({
                    icon: 'error',
                    title: 'Dibatalkan',
                    showConfirmButton: false,
                    timer: 1500
                })
            }
        })
    })

</script>
