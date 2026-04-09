<script>
    let dataTable = $('#table-target').DataTable({
        "responsive": true,
        "autoWidth": false,
        "ajax": "jadwal-sertifikasi",
        "columns": [{
                data: 'certification.name'
            },
            {
                "render": function (data, type, full, meta) {
                    return `${full.start_date_convert} - ${full.end_date_convert}. </br>${full.start_time_convert} - ${full.end_time_convert}.`
                }
            },
            {
                data: 'registrant_count'
            },
            {
                sortable: false,
                "render": function (data, type, full, meta) {
                    let buttonFinished = `
                        <button id="${full.id}"
                        class="btn btn-icon btn-success started"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="Mulai kembali">
                        <span class="tf-icons bx bx-check"></span>
                        </button>`
                    if (full.is_finished === 0) {
                        buttonFinished = `
                            <button id="${full.id}"
                            class="btn btn-icon btn-danger finished"
                            data-bs-toggle="tooltip" data-bs-offset="0,4"
                            data-bs-placement="top" data-bs-html="true" title="Tekan untuk <b>menyudahi</b> sertifikasi">
                            <span class="tf-icons bx bx-x"></span>
                            </button>`
                    }


                    return `
                    ${buttonFinished}
                    <button id="${full.id}"
                    class="btn btn-icon btn-dark registrants"
                    data-bs-toggle="tooltip" data-bs-offset="0,4"
                    data-bs-placement="top" data-bs-html="true" title="Daftar Mahasiswa Terdaftar">
                    <span class="tf-icons bx bx-user"></span>
                    </button>
                    <a href="jadwal-sertifikasi/${full.id}/edit"
                    class="btn btn-icon btn-warning"
                    data-bs-toggle="tooltip" data-bs-offset="0,4"
                    data-bs-placement="top" data-bs-html="true" title="Edit">
                    <span class="tf-icons bx bx-edit-alt"></span>
                    </a>
                    <button id="${full.id}"
                    class="btn btn-icon btn-danger delete"
                    data-bs-toggle="tooltip" data-bs-offset="0,4"
                    data-bs-placement="top" data-bs-html="true" title="Hapus">
                    <span class="tf-icons bx bx-trash"></span>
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

    $('#table-target tbody').on('click', '.delete', function () {
        let id = $(this).attr("id")

        Swal.fire({
            title: 'Apakah kamu yakin?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#71dd37',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yakin',
            didClose: () => {
                Swal.showLoading()
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "jadwal-sertifikasi/" + id,
                    type: 'DELETE',
                    success: function () {
                        Swal.fire({
                                icon: 'success',
                                title: 'Berhasil Menghapus',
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
    });

    $('#table-target tbody').on('click', '.registrants', function () {
        let id = $(this).attr('id')
        document.querySelector('#modal-target .modal-body').innerHTML = ''

        $.ajax({
            url: "jadwal-sertifikasi/" + id,
            type: 'GET',
            success: function (result) {
                document.querySelector('.modal-title').innerHTML = 'Daftar Mahasiswa Terdaftar'

                let registrants = `
                <div class="table-responsive text-wrap m-3">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nama</th>
                            </tr>
                        </thead>`

                if (result.data == '') {
                    registrants += `
                    <tr>
                        <td>
                        <img src="../../img/illustrations/page-misc-error-light.png"
                            width="300" class="img-fluid mx-auto d-block">
                        </td>
                    </tr>`

                } else {

                    result.data.forEach(function (data) {
                        registrants += `
                        <tr>
                            <td>${data.student.user.full_name}</td>
                        </tr>`
                    })
                }

                registrants += `</table></div>`

                $('#modal-target').modal('show')
                document.querySelector('.modal-body').innerHTML = registrants
            }
        })
    });

    $('#table-target tbody').on('click', '.started', function () {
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
                    url: "sertifikasi-selesai/" + id,
                    type: 'DELETE',
                    success: function () {
                        Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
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
    });

    $('#table-target tbody').on('click', '.finished', function () {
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
                    url: "sertifikasi-selesai/" + id,
                    type: 'POST',
                    data: {
                        '_method': 'PUT'
                    },
                    success: function () {
                        Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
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
    });

</script>
