<script>
    let dataTable = $('#table-target').DataTable({
        dom: 'Bfrtip',
        "responsive": true,
        "autoWidth": false,
        "buttons": [{
                extend: 'copyHtml5',
                exportOptions: {
                    rows: {selected: true},
                    columns: [1, 2, 4, 5, 6, 8]
                }
            },
            {
                extend: 'excelHtml5',
                exportOptions: {
                    rows: {selected: true},
                    columns: [1, 2, 3, 4, 5, 6, 7, 12, 13, 14]
                }
            },
            // {
            //     extend: 'print',
            //     exportOptions: {
            //         rows: {selected: true},
            //         columns: [1, 2, 4, 5, 6]
            //     }
            // },
        ],
        "ajax": {
            url: "tugas-akhir",
            type: "GET",
            data: function (d) {
                d.academic_year_id = $('#academic-year').val();
            }
        },
        "columns": [{
                "render": function (data, type, meta) {
                    return null
                }
            },
            {
                data: 'start_date_convert'
            },
            {
                data: 'student.nim'
            },
            {
                data: 'student.user.full_name'
            },
            {
                "render": function (data, type, full, meta) {
                    let status = full.status.name
                    let label = 'warning'

                    if (status == "Tugas Akhir" || full.status.name == "Revisi Tugas Akhir") {
                        label = 'primary'

                    } else if (status == "Selesai") {
                        label = 'dark'

                    }

                    return `<span class="badge bg-label-${label} me-1 text-uppercase">${status}</span>`
                }
            },
            {
                data: 'title'
            },
            {
                data: 'main_supervisor'
            },
            {
                data: 'secondary_supervisor'
            },
            {
                "render": function (data, type, full, meta) {
                    let badge = 'danger'
                    let title = 'Penguji belum ada. </br> <i>Click</i> untuk mengisi penguji.'
                    if(full.log.examiners.length > 0) {
                        badge = 'primary'
                        title = 'Daftar Penguji'
                    }

                    return `
                        <button id="${full.log.id}"
                        class="btn btn-icon btn-${badge} examiners"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="${title}">
                        <span class="tf-icons bx bx-user"></span>
                        </button>`
                }
            },
            {
                "render": function (data, type, full, meta) {
                    let label = 'success'
                    if (full.life_time > 60) {
                        label = 'warning'
                    } else if (full.life_time > 90) {
                        label = 'danger'
                    }

                    return `<span class="badge bg-${label} me-1 text-uppercase">${full.life_time} Hari</span>`
                }
            },
            {
                sortable: false,
                "render": function (data, type, full, meta) {

                    if (full.can_submit_seminar) {
                        return `
                        <span
                        class="btn btn-icon btn-success"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true"
                        title="Terpenuhi">
                        <span class="tf-icons bx bx-check"></span>
                        </span>`
                    }

                    return `
                    <button id="${full.log.id}" type="button"
                    class="btn btn-icon btn-danger seminar"
                    data-bs-toggle="tooltip" data-bs-offset="0,4"
                    data-bs-placement="top" data-bs-html="true"
                    title="<b>Belum Terpenuhi</b> <br/> <i>Click</i> untuk mengubah syarat menjadi terpenuhi">
                    <span class="tf-icons bx bx-x"></span>
                    </button>`
                }
            },
            {
                sortable: false,
                "render": function (data, type, full, meta) {
                    return `
                        <button id="${full.id}"
                        class="btn btn-icon btn-info mb-1 detail"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="Detail">
                        <span class="tf-icons bx bxs-info-circle"></span>
                        </button>
                        <a href="tugas-akhir/${full.id}/edit"
                        class="btn btn-icon btn-warning mb-1"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="Edit">
                        <span class="tf-icons bx bx-edit-alt"></span>
                        </a>
                        <button id="${full.id}"
                        class="btn btn-icon btn-danger mb-1 delete"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="Hapus">
                        <span class="tf-icons bx bx-trash"></span>
                        </button>`
                }
            },
            {
                "render": function (data, type, full, meta) {
                    return full?.log?.examiners?.[0]?.lecturer?.user?.full_name ?? '';
                }
            },
            {
                "render": function (data, type, full, meta) {
                    return full?.log?.examiners?.[1]?.lecturer?.user?.full_name ?? '';
                }
            },
            {
                "render": function (data, type, full, meta) {
                    return full?.log?.examiners?.[2]?.lecturer?.user?.full_name ?? '';
                }
            },
        ],
        "initComplete": function (settings, json) {
            $('[data-bs-toggle="tooltip"]').tooltip({
                "html": true,
            })
            dataTable.buttons().container().appendTo('#table-target_wrapper .row .col-md-6:eq(0)')
        },
        columnDefs: [
            {
                targets: 0,
                orderable: false,
                className: 'select-checkbox',
            },
            {
                target: [1, 5, 6, 7, 12, 13, 14],
                visible: false,
            },
        ],
        select: {
            style: 'os',
            selector: 'td:first-child'
        },
        'order': [[1, 'asc']]
    })

    $('#academic-year').on('change', function () {
        dataTable.ajax.reload();
    });

    $('#table-target tbody').on('click', '.seminar', function () {
        let id = $(this).attr("id")

        Swal.fire({
            title: 'Yakin?',
            html: "Mahasiswa bisa mengikuti seminar <b>tanpa harus memenuhi syarat</b>.",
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
                    url: "syarat-seminar",
                    type: 'POST',
                    data: {
                        'log_id': id
                    },
                    success: function () {
                        Swal.fire({
                                icon: 'success',
                                title: 'Berhasil Memperbarui',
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


    $('#table-target tbody').on('click', '.examiners', function () {
        let id = $(this).attr('id')
        document.querySelector('#modal-form-target .modal-body-content').innerHTML = ''

        $.ajax({
            url: "penguji/" + id,
            type: 'GET',
            success: function (result) {
                document.querySelector('#modal-form-target .modal-title').innerHTML =
                    `Daftar Penguji ${result.data.ta.student.user.full_name}`

                document.querySelector('#modal-form-target .modal-body a').setAttribute('href',
                    `penguji/${result.data.id}/settings`)

                let examiners = `
                <div class="table-responsive text-wrap m-2">
                    <table class="table small">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Role</th>
                                <th>#</th>
                            </tr>
                        </thead>`

                if (result.data.examiners == '') {
                    examiners += `
                    <tr>
                        <td colspan="4">
                        <img src="../../img/illustrations/page-misc-error-light.png"
                            width="300" class="img-fluid mx-auto d-block">
                        </td>
                    </tr>`

                } else {

                    result.data.examiners.forEach(function (data) {
                        let status = `
                        <span class="badge rounded-pill bg-warning">Menunggu</span>`

                        if (data.is_approved == 1) status =
                            `<span class="badge rounded-pill bg-success">Setuju</span>`
                        if (data.is_approved == 0) status =
                            `<span class="badge rounded-pill bg-danger">Ditolak</span>`

                        examiners += `
                        <tr>
                            <td>${data.lecturer.user.full_name}</td>
                            <td>${data.role}</td>
                            <td>
                                <a href="penguji/${data.id}/edit"
                                class="btn btn-icon btn-warning btn-sm"
                                data-bs-toggle="tooltip" data-bs-offset="0,4"
                                data-bs-placement="top" data-bs-html="true" title="Edit">
                                <span class="tf-icons bx bx-edit-alt"></span>
                                </a>
                            </td>
                        </tr>`
                    })
                }

                examiners += `</table></div>`

                $('#modal-form-target').modal('show')
                document.querySelector('#modal-form-target .modal-body-content').innerHTML =
                    examiners
            }
        })
    })

    $('#table-target tbody').on('click', '.delete', function () {
        let id = $(this).attr("id")

        Swal.fire({
            title: 'Yakin ingin menghapusnya?',
            text: "Sesuatu yang telah dihapus. Tidak dapat dikembalikan lagi!",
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
                    url: "tugas-akhir/" + id,
                    type: 'DELETE',
                    success: function () {
                        Swal.fire({
                                icon: 'success',
                                title: 'Berhasil Dihapus',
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

    // Detail

    $('#table-target tbody').on('click', '.detail', function () {
        let id = $(this).attr('id')
        document.querySelector('#modal-target .modal-body').innerHTML = ''

        $.ajax({
            url: "tugas-akhir/" + id,
            type: 'GET',
            success: function (result) {
                document.querySelector('#modal-target .modal-title').innerHTML =
                    `Detail Penelitian ${result.data.student.user.full_name}`

                let file = ''
                let detail = ''
                let areas = ''

                if (result.data.log.document_file !== null) {
                    file += `
                        <div class="mb-3">
                            <label class="form-label">File</label>
                            <div>
                                <a href="${result.data.log.document_file}" target="_blank">
                                    <i class='bx bx-file bx-lg'></i>
                                </a>
                            </div>
                            <div class="form-text">
                                <i>Click</i> untuk membuka file.
                            </div>
                        </div>`
                }

                if (result.data.areas !== null) {

                    for (var i = 0; i < result.data.areas.length; i++) {
                        areas += result.data.areas[i].name;

                        if (i < (result.data.areas.length - 1)) {
                            areas += ", ";
                        }
                    }
                }

                detail += `
                    <div class="mb-3">
                        <label class="form-label">Tanggal</label>
                        <input class="form-control" type="text" value="${result.data.start_date_convert}" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Judul</label>
                        <textarea rows="2" class="form-control" readonly>${result.data.title}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Abstrak</label>
                        <textarea rows="4" class="form-control" readonly>${result.data.description}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pembimbing Utama</label>
                        <input class="form-control" type="text" value="${result.data.main_supervisor}" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pembimbing Pendamping</label>
                        <input class="form-control" type="text" value="${result.data.secondary_supervisor}" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Topik Penelitian</label>
                        <textarea rows="2" class="form-control" readonly>${areas}</textarea>
                    </div>
                    ${file}`

                $('#modal-target').modal('show')
                document.querySelector('#modal-target .modal-body').innerHTML = detail
            }
        })
    })

</script>
