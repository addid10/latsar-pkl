<script>
    let dataTable = $('#table-target').DataTable({
        "responsive": true,
        "autoWidth": false,
        "ajax": "penjadwalan-seminar",
        "columns": [{
                data: 'ta.student.user.full_name'
            },
            {
                "render": function (data, type, full, meta) {
                    let label = 'warning'
                    let status = 'Seminar Proposal'
                    if (full.ta.status.name == "Tugas Akhir") {
                        label = 'primary'
                        status = 'Sidang Tugas Akhir'
                    }

                    return `<span class="badge bg-${label} me-1 text-uppercase">${status}</span>`
                }
            },
            {
                data: 'ta.title'
            },
            {
                "render": function (data, type, full, meta) {
                    let seminarStatus = `<span class="badge bg-danger me-1 text-uppercase">Belum diatur</span>`
                    if (full.ta.log.seminar !== null) {
                        label = 'danger'
                        if (full.ta.log.seminar.seminar_status_name == 'Menunggu Persetujuan') label = 'warning';
                        status = full.ta.log.seminar.seminar_status_name
                        seminarStatus = `<span class="badge bg-${label} me-1 text-uppercase">${status}</span>`;

                        if (full.ta.log.seminar.seminar_status_name == 'Terjadwal') {
                            seminarStatus = `${full.ta.log.seminar.seminar_place.name}. </br>${full.ta.log.seminar.start_date_convert}.</br>
                            <span class="badge bg-dark me-1 text-uppercase">${full.ta.log.seminar.seminar_hour.name}</span>`
                        }
                    }

                    return `${seminarStatus}`
                }
            },
            {
                sortable: false,
                "render": function (data, type, full, meta) {
                    let detail = `
                        <button id="${full.ta.id}"
                        class="btn btn-icon btn-info detail"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="Detail">
                        <span class="tf-icons bx bxs-info-circle"></span>
                        </button>
                        <button id="${full.ta.log.id}"
                        class="btn btn-icon btn-success schedule"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="Lihat Jadwal">
                        <span class="tf-icons bx bx-calendar"></span>
                        </button>`

                    let scheduleSetting = `
                        <a href="penjadwalan-seminar/${full.ta.log.id}/create"
                        class="btn btn-icon btn-primary"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="Atur Jadwal">
                        <span class="tf-icons bx bx-cog"></span>
                        </a>`

                    let result = `${detail}`
                    if (full.role == 1 && full.ta.log.seminar == null) {
                        result = `${detail}${scheduleSetting}`

                    } else {
                        if (full.role == 2 && full.ta.log.seminar != null) {
                            if (full.ta.log.seminar.seminar_status_name == 'Menunggu Persetujuan') {
                                let validationButton = `
                                    <button id="${full.ta.log.seminar.id}"
                                    class="btn btn-icon btn-success accept"
                                    data-bs-toggle="tooltip" data-bs-offset="0,4"
                                    data-bs-placement="top" data-bs-html="true" title="Terima">
                                    <span class="tf-icons bx bx-check"></span>
                                    </button>
                                    <button id="${full.ta.log.seminar.id}"
                                    class="btn btn-icon btn-danger decline"
                                    data-bs-toggle="tooltip" data-bs-offset="0,4"
                                    data-bs-placement="top" data-bs-html="true" title="Tolak">
                                    <span class="tf-icons bx bx-x"></span>
                                    </button>`

                                result = `${detail}${validationButton}`
                            }
                        }
                        if (full.role == 1 && full.ta.log.seminar.seminar_status_name == 'Meminta Penjadwalan Ulang') {
                            let editButton = `
                                <a href="penjadwalan-seminar/${full.ta.log.seminar.id}/edit"
                                class="btn btn-icon btn-warning"
                                data-bs-toggle="tooltip" data-bs-offset="0,4"
                                data-bs-placement="top" data-bs-html="true" title="Update Jadwal">
                                <span class="tf-icons bx bx-edit"></span>
                                </button>`

                            result = `${detail}${editButton}`
                        }
                    }

                    return `${result}`
                }
            }
        ],
        "initComplete": function (settings, json) {
            $('[data-bs-toggle="tooltip"]').tooltip({
                "html": true,
            })
        },
    })


    $('#table-target tbody').on('click', '.detail', function () {
        let id = $(this).attr('id')
        document.querySelector('.modal-body').innerHTML = ''

        $.ajax({
            url: "persetujuan-bimbingan/" + id,
            type: 'GET',
            success: function (result) {
                document.querySelector('.modal-title').innerHTML =
                    `Detail Pra-Proposal ${result.data.student.user.full_name}`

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
                document.querySelector('.modal-body').innerHTML = detail
            }
        })
    })

    $('#table-target tbody').on('click', '.schedule', function () {
        let id = $(this).attr('id')
        document.querySelector('.modal-body').innerHTML = ''

        $.ajax({
            url: "penjadwalan-seminar/" + id,
            type: 'GET',
            success: function (result) {
                document.querySelector('.modal-title').innerHTML =
                    `Jadwal Seminar`

                console.log(result)

                let schedule = '';

                if (result.data == null) {
                    schedule = `
                    <div class="text-danger fst-italic text-center" colspan="4">Belum Ada Jadwal</div>`
                } else {

                    schedule = `
                    <div class="mb-3">
                        <label class="form-label">Tanggal</label>
                        <input class="form-control" type="text" value="${result.data.start_date_convert}" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Waktu</label>
                        <input class="form-control" type="text" value="${result.data.seminar_hour.name}" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tempat</label>
                        <input class="form-control" type="text" value="${result.data.seminar_place.name}" readonly>
                    </div>`

                }

                $('#modal-target').modal('show')
                document.querySelector('.modal-body').innerHTML = schedule
            }
        })
    })

    $('#table-target tbody').on('click', '.decline', function () {
        let seminarId = $(this).attr('id')

        $('#modal-seminar #ta-seminar-id').val(seminarId)
        $('#modal-seminar').modal('show')
    })

    $('#table-target tbody').on('click', '.accept', function () {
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
                    url: "persetujuan-jadwal-seminar/" + id,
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
