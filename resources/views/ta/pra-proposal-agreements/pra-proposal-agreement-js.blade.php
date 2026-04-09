<script>

    let dataTable = $('#table-target').DataTable({
        "responsive": true,
        "autoWidth": false,
        "ajax": "persetujuan-bimbingan",
        "columns": [{
                "render": function (data, type, full, meta) {
                    return meta.row + 1;
                }
            },
            {
                data: 'ta.student.user.full_name'
            },
            {
                data: 'ta.title'
            },
            {
                "render": function (data, type, full, meta) {
                    let label = 'warning'
                    let status = 'Belum Disetujui'
                    if (full.is_approved == 0) {
                        label = 'danger'
                        status = 'Ditolak'
                    } else if (full.is_approved == 1) {
                        label = 'success'
                        status = 'Disetujui'
                    }

                    return `<span class="badge bg-label-${label} me-1 text-uppercase">${status}</span>`
                }
            },
            {
                data: 'ta.main_supervisor'
            },
            {
                data: 'ta.secondary_supervisor'
            },
            {
                sortable: false,
                "render": function (data, type, full, meta) {
                    let result = `
                        <button id="${full.ta.id}"
                        class="btn btn-icon btn-info detail"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="Detail">
                        <span class="tf-icons bx bxs-info-circle"></span>
                        </button>
                        <button id="${full.id}"
                        class="btn btn-icon btn-success accept"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="Terima">
                        <span class="tf-icons bx bx-check"></span>
                        </button>
                        <button id="${full.id}"
                        class="btn btn-icon btn-danger decline"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="Tolak">
                        <span class="tf-icons bx bx-x"></span>
                        </button>`
                    if(full.is_approved !== null) {
                        result = `
                            <button id="${full.ta.id}"
                            class="btn btn-icon btn-info detail"
                            data-bs-toggle="tooltip" data-bs-offset="0,4"
                            data-bs-placement="top" data-bs-html="true" title="Detail">
                            <span class="tf-icons bx bxs-info-circle"></span>
                            </button>`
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
                    url: "persetujuan-bimbingan/" + id,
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
                url: "persetujuan-bimbingan/" + id,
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

// Detail

$('#table-target tbody').on('click', '.detail', function () {
        let id = $(this).attr('id')
        document.querySelector('.modal-body').innerHTML = ''

        $.ajax({
            url: "persetujuan-bimbingan/" + id,
            type: 'GET',
            success: function (result) {
                document.querySelector('.modal-title').innerHTML = `Detail Pra-Proposal ${result.data.student.user.full_name}`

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

                    for (var i=0; i < result.data.areas.length; i++) {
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
</script>
