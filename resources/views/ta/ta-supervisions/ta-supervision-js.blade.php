<script>
    let dataTable = $('#table-target').DataTable({
        "responsive": true,
        "autoWidth": false,
        "ajax": "bimbingan",
        "columns": [{
                data: 'ta.student.user.full_name'
            },
            {
                data: 'ta.start_date_convert'
            },
            {
                "render": function (data, type, full, meta) {
                    let label = 'warning'
                    if (full.ta.status.name == "Revisi Proposal") {
                        label = 'info'
                    } else if (full.ta.status.name == "Tugas Akhir") {
                        label = 'primary'
                    } else if (full.ta.status.name == "Revisi Tugas Akhir") {
                        label = 'dark'
                    }

                    return `<span class="badge bg-${label} me-1 text-uppercase">${full.ta.status.name}</span>`
                }
            },
            {
                data: 'ta.title'
            },
            {
                "render": function (data, type, full, meta) {
                    let label = 'success'
                    if (full.ta.life_time > 60) {
                        label = 'warning'
                    } else if (full.ta.life_time > 90) {
                        label = 'danger'
                    }

                    return `<span class="badge bg-${label} me-1 text-uppercase">${full.ta.life_time} Hari</span>`
                }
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
                        <button id="${full.ta.log.id}"
                        class="btn btn-icon btn-success progresses"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="Progress">
                        <span class="tf-icons bx bx-time"></span>
                        </button>
                        <button id="${full.ta.id}"
                        class="btn btn-icon btn-danger delete"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="Hapus">
                        <span class="tf-icons bx bx-trash"></span>
                        </button>`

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

    $('table tbody').on('click', '.progresses', function () {
        let id = $(this).attr('id')
        document.querySelector('.modal-body').innerHTML = ''

        $.ajax({
            url: "tugas-akhir/progress/" + id,
            type: 'GET',
            success: function (result) {
                document.querySelector('.modal-title').innerHTML =
                    `Daftar Progress`

                let progress = `
                <div class="table-responsive text-wrap m-3">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Judul</th>
                                <th>Deskripsi</th>
                            </tr>
                        </thead>`

                if (result.data == null) {
                    progress += `
                    <tr>
                        <td colspan="3">
                        <img src="../img/illustrations/page-misc-error-light.png"
                            width="300" class="img-fluid mx-auto d-block">
                        </td>
                    </tr>`

                } else {

                    result.data.forEach(function (data) {
                        let content = '';
                        if(data.content !== null) content = data.content;

                        progress += `
                        <tr>
                            <td>${data.date_convert}</td>
                            <td>${data.title}</td>
                            <td>${content}</td>
                        </tr>`
                    })

                }

                progress += `</table></div>`

                $('#modal-target').modal('show')
                document.querySelector('.modal-body').innerHTML = progress
            }
        })
    })
</script>
