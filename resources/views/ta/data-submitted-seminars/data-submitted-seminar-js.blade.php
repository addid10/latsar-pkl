<script>
    let dataTable = $('#table-target').DataTable({
        "responsive": true,
        "autoWidth": false,
        "ajax": "penjadwalan-seminar",
        "columns": [{
                data: 'student.user.full_name'
            },
            {
                "render": function (data, type, full, meta) {
                    let label = 'warning'
                    let status = 'Pengajuan Seminar Proposal'
                    if (full.status.name == "Tugas Akhir") {
                        label = 'primary'
                        status = 'Pengajuan Sidang Tugas Akhir'
                    }

                    return `<span class="badge bg-${label} me-1 text-uppercase">${status}</span>`
                }
            },
            {
                data: 'title'
            },
            {
                sortable: false,
                "render": function (data, type, full, meta) {
                    return `
                            <button id="${full.id}"
                            class="btn btn-icon btn-info detail"
                            data-bs-toggle="tooltip" data-bs-offset="0,4"
                            data-bs-placement="top" data-bs-html="true" title="Detail">
                            <span class="tf-icons bx bxs-info-circle"></span>
                            </button>
                            <a href="penjadwalan-seminar/${full.log.id}/create"
                            class="btn btn-icon btn-primary"
                            data-bs-toggle="tooltip" data-bs-offset="0,4"
                            data-bs-placement="top" data-bs-html="true" title="Atur Jadwal">
                            <span class="tf-icons bx bx-cog"></span>
                            </a>`
                }
            },
        ],
        "initComplete": function (settings, json) {
            $('[data-bs-toggle="tooltip"]').tooltip({
                "html": true,
            })
        },
    })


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
