<script>
    let dataTable = $('#table-target').DataTable({
        "responsive": true,
        "autoWidth": false,
        "ajax": "dosen",
        "columns": [
            {
                sortable: false,
                "render": function (data, type, full, meta) {
                    return `<div class="avatar avatar-sm pull-up">
                        <a href="${full.user.image_profile}" target="_blank">
                        <img src="${full.user.image_profile}" alt="Foto" class="object-fit-cover rounded-circle" />
                        </a></div>`
                }
            },
            {
                data: 'nip'
            },
            {
                data: 'nidn'
            },
            {
                data: 'user.full_name'
            },
            {
                data: 'user.email'
            },
            {
                data: 'position.name'
            },
            {
                data: 'rank.name'
            },
            {
                "render": function (data, type, full, meta) {
                    let label = 'success'
                    let status = 'Aktif'
                    if (full.is_activated == 0) {
                        label = 'danger'
                        status = 'Nonaktif'
                    }

                    return `<span class="badge bg-label-${label} me-1 text-uppercase">${status}</span>`
                }
            },
            {
                sortable: false,
                "render": function (data, type, full, meta) {
                    let label = `danger`
                    let status = `Nonaktifkan`
                    if (full.is_activated == 0) {
                        label = 'success'
                        status = 'Aktifkan'
                    }

                    return `
                    <button id="${full.id}" type="button"
                    class="btn btn-icon btn-${label} deactivate"
                    data-bs-toggle="tooltip" data-bs-offset="0,4"
                    data-bs-placement="top" data-bs-html="true" title="${status}">
                    <span class="tf-icons bx bx-power-off"></span>
                    </button>
                    <a href="dosen/${full.id}/edit"
                    class="btn btn-icon btn-warning"
                    data-bs-toggle="tooltip" data-bs-offset="0,4"
                    data-bs-placement="top" data-bs-html="true" title="Edit">
                    <span class="tf-icons bx bx-edit-alt"></span>
                    </a>
                    <button id="${full.user.id}" type="button"
                    class="btn btn-icon btn-dark reset-password"
                    data-bs-toggle="tooltip" data-bs-offset="0,4"
                    data-bs-placement="top" data-bs-html="true" title="Reset Password">
                    <span class="tf-icons bx bx-lock-open"></span>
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

    $('#table-target tbody').on('click', '.reset-password', function () {
        let id = $(this).attr("id")

        Swal.fire({
            title: 'Apakah kamu yakin?',
            html: 'Password akan diperbaharui menjadi <b>123456</b>',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#696cff',
            cancelButtonColor: '#ff3e1d',
            confirmButtonText: 'Yakin',
            didClose: () => {
                Swal.showLoading()
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "reset-password/" + id,
                    type: 'POST',
                    data: {
                        '_method': 'PUT',
                    },
                    success: function () {
                        Swal.fire({
                                icon: 'success',
                                title: 'Berhasil mereset password',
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

    $('#table-target tbody').on('click', '.deactivate', function () {
        let id = $(this).attr("id")

        Swal.fire({
            title: 'Apakah kamu yakin?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#0369a1',
            confirmButtonText: 'Yakin',
            didClose: () => {
                Swal.showLoading()
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "dosen/" + id,
                    type: 'DELETE',
                    success: function () {
                        Swal.fire({
                                icon: 'success',
                                title: 'Berhasil diperbaharui',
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
