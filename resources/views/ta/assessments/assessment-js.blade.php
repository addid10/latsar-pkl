<script>
    let dataTable = $('#table-target').DataTable({
        "responsive": true,
        "autoWidth": false,
        "ajax": "penilaian",
        "columns": [{
                data: 'log.ta.student.user.full_name'
            },
            {
                "render": function (data, type, full, meta) {
                    let label = 'warning'
                    let status = 'Seminar Proposal'
                    if (full.log.status.name == "Tugas Akhir") {
                        label = 'primary'
                        status = 'Sidang Tugas Akhir'
                    }

                    return `<span class="badge bg-${label} me-1 text-uppercase">${status}</span>`
                }
            },
            {
                data: 'log.ta.title'
            },
            {
                "render": function (data, type, full, meta) {
                    return `${full.log.seminar.seminar_place.name}. </br>${full.log.seminar.start_date_convert}.
                    <span class="badge bg-dark me-1 text-uppercase">${full.log.seminar.seminar_hour.name}</span>`
                }
            },
            {
                "render": function (data, type, full, meta) {
                    return `<span class="badge bg-secondary me-1 text-uppercase">${full.role}</span>`
                }
            },
            {
                sortable: false,
                "render": function (data, type, full, meta) {
                    if (full.score !== 0 && full.log.seminar.news_report.is_passed !== null) {
                        let revisionButton = `
                        <button id="${full.id}"
                        class="btn btn-icon btn-info detail"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="Detail">
                        <span class="tf-icons bx bx-list-check"></span>
                        </button>`

                        let status = '<span class="btn btn-outline-danger">GAGAL</span>';
                        if (full.log.seminar.news_report.is_passed === 1) status = '<span class="btn btn-outline-success">LULUS</span>';

                        return `
                            ${revisionButton}
                            <span class="btn btn-icon btn-outline-dark">
                            ${full.score}
                            </span>
                            ${status}`
                    }

                    if (full.score !== 0 && full.role === "Penguji 1") return `
                        <a href="#"
                        class="btn btn-icon btn-outline-dark">
                        ${full.score}
                        </a>
                        <a href="penilaian/${full.id}/edit"
                        class="btn btn-icon btn-success"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="Tentukan Hasil Sidang Seminar">
                        <span class="tf-icons bx bxs-graduation"></span>
                        </a>`

                    if (full.score !== 0) return `<a href="#"  class="btn btn-icon btn-outline-dark">${full.score}</a>`

                    return `
                        <a href="penilaian/${full.id}/create"
                        class="btn btn-icon btn-dark"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="Penilaian">
                        <span class="tf-icons bx bx-edit-alt"></span>
                        </a>`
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
        document.querySelector('#modal-target .modal-body').innerHTML = ''

        $.ajax({
            url: "penilaian/" + id,
            type: 'GET',
            success: function (result) {
                document.querySelector('#modal-target .modal-title').innerHTML =
                    `Revisi`

                detail = `
                    <div class="mb-3">
                        <label class="form-label">Daftar Revisi</label>
                        <textarea rows="5" class="form-control" readonly>${result.data.revision.content}</textarea>
                    </div>`

                $('#modal-target').modal('show')
                document.querySelector('#modal-target .modal-body').innerHTML = detail
            }
        })
    })
</script>
