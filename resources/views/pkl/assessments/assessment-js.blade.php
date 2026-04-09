<script>
    let dataTable = $('#table-target').DataTable({
        "responsive": true,
        "autoWidth": false,
        "ajax": "penilaian-pkl",
        "columns": [{
                "render": function (data, type, full, meta) {
                    let members =
                        `<ul class="list-unstyled users-list m-0 avatar-group d-flex align-items-center">`;

                    full.pkl.members.forEach(function (member) {
                        members += `<li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top"
                                    class="avatar avatar-md pull-up" title=""
                                    data-bs-original-title="${member.full_name}">
                                        <img src="${member.student.user.image_profile}" alt="Avatar" class="rounded-circle">
                                    </li>`
                    });

                    members += `</ul>`;

                    return members
                }
            },
            {
                data: 'pkl.title'
            },
            {
                "render": function (data, type, full, meta) {
                    return `${full.pkl.seminar.seminar_place.name}. </br>${full.pkl.seminar.start_date_convert}.</br>
                    <span class="badge bg-dark me-1 text-uppercase">${full.pkl.seminar.seminar_hour.name}</span>`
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
                    let revisionButton = `
                        <button id="${full.id}"
                        class="btn btn-icon btn-info detail"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="Detail Perbaikan & Penilaian">
                        <span class="tf-icons bx bx-list-check"></span>
                        </button>`;

                    if (full.pkl.seminar.news_report.pkl_seminar_result_id === null && full.has_scored !== 0 && (full.role === "Ketua Penguji" || full.role === "Ketua")) return `
                        ${revisionButton}
                        <a href="penilaian-pkl/${full.id}/edit"
                            class="btn btn-icon btn-success"
                            data-bs-toggle="tooltip" data-bs-offset="0,4"
                            data-bs-placement="top" data-bs-html="true" title="Tentukan Hasil Sidang Seminar">
                            <span class="tf-icons bx bxs-graduation"></span>
                        </a>`

                    if (full.has_scored !== 0) return `
                        ${revisionButton}`

                    return `
                        <a href="penilaian-pkl/${full.id}/create"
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
    });


    $('#table-target tbody').on('click', '.detail', function () {
        let id = $(this).attr('id')
        document.querySelector('#modal-target .modal-body').innerHTML = ''

        $.ajax({
            url: "penilaian-pkl/" + id,
            type: 'GET',
            success: function (result) {
                document.querySelector('#modal-target .modal-title').innerHTML =
                    `Detail Penilaian & Perbaikan`;

                let members = `
                    <label class="form-label">Daftar Nilai</label>
                    <table class="table small">
                        <tr class="text-nowrap">
                            <th></th>
                            <th>Nama</th>
                            <th>NIM</th>
                            <th>Nilai (Anda)</th>
                        </tr>`;

                result.data.member_assessments.forEach(function (memberAssessment) {
                    members += `
                        <tbody>
                            <tr>
                                <td>
                                    <div class="avatar avatar-sm pull-up">
                                        <img src="${memberAssessment.member.student.user.image_profile}" alt="Foto"
                                            class="object-fit-cover rounded-circle" />
                                    </div>
                                </td>
                                <td>${memberAssessment.member.full_name}</td>
                                <td>${memberAssessment.member.student.nim}</td>
                                <td>${memberAssessment.examiner_total_score}</td>
                            </tr>
                        </tbody>`;
                });

                members += `</table>`;

                detail = `
                    ${members}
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
