<script>
    let dataTable = $('#table-target').DataTable({
        "responsive": true,
        "autoWidth": false,
        processing: true,
        serverSide: true,
        "drawCallback": function (settings, json) {
            $('[data-bs-toggle="tooltip"]').tooltip({
                "html": true,
            })
        },
        "ajax": {
            url: "jadwal-seminar-pkl",
            type: "GET",
            data: function (d) {
                d.year = $('#year-active').val();
            }
        },
        "columns": [{
                "render": function (data, type, full, meta) {
                    let members =
                        `<ul class="list-unstyled">`;

                    full.members.forEach(function (member) {
                        members += `<li><span class="tf-icons bx bxs-user bx-xs"></span>&nbsp; ${member.full_name}</li>`
                    });

                    members += `</ul>`

                    return members
                }
            },
            {
                data: 'members_names',
                visible: false,
                searchable: true
            },
            {
                data: 'title'
            },
            {
                "render": function (data, type, full, meta) {

                    if (full.seminar === null) return `<span class="badge bg-danger me-1 text-uppercase">Belum diatur</span>`

                    return `${full.seminar.seminar_place.name}. </br>${full.seminar.start_date_convert}.</br>
                    <span class="badge bg-dark me-1 text-uppercase">${full.seminar.seminar_hour.name}</span>`
                }
            },
            {
                sortable: false,
                "render": function (data, type, full, meta) {
                    let dateNow = new Date().toJSON().slice(0, 10);
                    if (full.date > dateNow) return `–`;
                    if (full.seminar !== null) {
                        if (full.seminar.is_finished == 1) return `<span class="badge bg-success me-1 text-uppercase">Selesai</span>`
                        return `
                                <button id="${full.seminar.id}"
                                class="btn btn-icon btn-success finished"
                                data-bs-toggle="tooltip" data-bs-offset="0,4"
                                data-bs-placement="top" data-bs-html="true" title="Lulus">
                                <span class="tf-icons bx bx-check"></span>
                                </button>`;
                    }

                    return `-`;

                }
            },
            {
                sortable: false,
                "render": function (data, type, full, meta) {
                    let detail = `
                        <button id="${full.id}"
                        class="btn btn-icon btn-dark examiners"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="Tim Penilai">
                        <span class="tf-icons bx bxs-user"></span>
                        </button>
                        <button id="${full.id}"
                        class="btn btn-icon btn-info detail"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="Detail">
                        <span class="tf-icons bx bxs-info-circle"></span>
                        </button>`;

                    let scheduleSetting = `
                        <a href="jadwal-seminar-pkl/${full.id}/create"
                        class="btn btn-icon btn-primary"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="Atur Jadwal">
                        <span class="tf-icons bx bx-cog"></span>
                        </a>`;

                    if (full.seminar !== null) {
                        return `
                            <button id="${full.seminar.id}"
                            class="btn btn-icon btn-dark news-report"
                            data-bs-toggle="tooltip" data-bs-offset="0,4"
                            data-bs-placement="top" data-bs-html="true" title="Berita Acara">
                            <span class="tf-icons bx bx-book"></span>
                            </button>
                            <button id="${full.seminar.id}"
                            class="btn btn-icon btn-secondary revisions"
                            data-bs-toggle="tooltip" data-bs-offset="0,4"
                            data-bs-placement="top" data-bs-html="true" title="Daftar Revisi">
                            <span class="tf-icons bx bx-list-check"></span>
                            </button>
                            <a href="jadwal-seminar-pkl/${full.seminar.id}/edit"
                            class="btn btn-icon btn-warning"
                            data-bs-toggle="tooltip" data-bs-offset="0,4"
                            data-bs-placement="top" data-bs-html="true" title="Edit">
                            <span class="tf-icons bx bx-edit-alt"></span>
                            </a>
                            ${detail}
                            <button id="${full.seminar.id}"
                            class="btn btn-icon btn-danger delete"
                            data-bs-toggle="tooltip" data-bs-offset="0,4"
                            data-bs-placement="top" data-bs-html="true" title="Hapus">
                            <span class="tf-icons bx bx-trash"></span>
                            </button>`;
                    }
                    return `${scheduleSetting}${detail}`;
                }
            }
        ],
        "order": [[2, 'DESC']],
        "initComplete": function (settings, json) {
            $('[data-bs-toggle="tooltip"]').tooltip({
                "html": true,
            })
        },
    });

    $('#year-active').on('change', function () {
        dataTable.ajax.reload();
    });

    // Examiner
    $('#table-target tbody').on('click', '.examiners', function () {
        let id = $(this).attr('id')
        document.querySelector('.modal-body').innerHTML = '';

        $.ajax({
            url: "penguji-pkl/" + id,
            type: 'GET',
            success: function (result) {
                document.querySelector('.modal-title').innerHTML = `Daftar Penguji`

                let examiners = ``;

                if (result.examiners == '') {
                    examiners += `
                        <div class="d-flex justify-content-end mb-3">
                            <a href="${id}/penguji-pkl/create" class="btn btn-primary">
                                <i class='tf-icons bx bx-cog'></i>&nbsp; Atur Penguji
                            </a>
                        </div>
                        <div class="table-responsive text-wrap m-3">
                            <table class="table">
                                <tr>
                                    <td colspan="4">
                                        <img src="../../img/illustrations/page-misc-error-light.png"
                                            width="300" class="img-fluid mx-auto d-block">
                                    </td>
                                </tr>`

                } else {
                    examiners += `
                    <div class="table-responsive text-wrap m-3">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Role</th>
                                </tr>
                            </thead>`

                    let selectedOption;
                    result.examiners.forEach(function (examiner) {
                        let lecturers = `
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class='bx bx-user'></i></span>
                                <select id="${examiner.id}" class="form-select pkl-examiners" name="lecturer_id"
                                    data-placeholder="Pilih Penguji" required>
                                    <option value=""></option>`

                        result.lecturers.forEach(function (lecturer) {
                            selectedOption = '';
                            if (lecturer.id === examiner.lecturer_id) selectedOption = 'selected';
                            lecturers += `<option id="${lecturer.user_id}" value="${lecturer.id}" ${selectedOption}>${lecturer.user.full_name}</option>`
                        });

                        lecturers += `</select></div>`

                        examiners += `
                        <tr>
                            <td>${lecturers}</td>
                            <td>${examiner.role}</td>
                        </tr>`
                    });
                }

                examiners += `</table></div>`

                $('#modal-target').modal('show')
                document.querySelector('.modal-body').innerHTML = examiners;
            }
        })
    });

    $(document).on('change', '.pkl-examiners', function () {
        let examinerId = $(this).attr('id');
        let lecturerId = $(this).val();
        let userId = $(this).children(':selected').attr('id');

        $.ajax({
            url: "penguji-pkl/" + examinerId,
            type: 'POST',
            data: {
                '_method': 'PUT',
                'lecturer_id': lecturerId,
                'user_id': userId
            },
            success: function () {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil Diperbaharui',
                });
                dataTable.ajax.reload()
            }
        });

    });

    // Revision
    $('#table-target tbody').on('click', '.revisions', function () {
        let seminarId = $(this).attr('id')
        document.querySelector('#modal-target .modal-body').innerHTML = ''

        $.ajax({
            url: "revisi-pkl/" + seminarId,
            type: 'GET',
            success: function (result) {
                document.querySelector('#modal-target .modal-title').innerHTML =
                    `Daftar Revisi Penelitian`

                let revisions = ``

                if (result.data.news_report.revisions == '') {
                    revisions += `
                    <div class="text-danger fst-italic text-center">Belum Ada Revisi</div>`;
                } else {
                    result.data.news_report.revisions.forEach(function (revision) {
                        revisions += `
                        <div class="d-flex mb-3">
                            <div class="flex-shrink-0">
                                <img src="${revision.examiner.lecturer.user.image_profile}" class="me-3" height="30">
                            </div>
                            <div class="flex-grow-1 row">
                                <div class="col-sm-4 mb-sm-0 mb-2">
                                    <h6 class="mb-0">${revision.examiner.lecturer.user.full_name}</h6>
                                    <small class="text-muted">${revision.examiner.role}</small>
                                </div>
                                <div class="col-sm-8">
                                    <div>
                                        ${revision.content}
                                    </div>
                                </div>
                            </div>
                        </div>`
                    })
                }

                revisions += `</table></div>`

                $('#modal-target').modal('show')
                document.querySelector('.modal-body').innerHTML = revisions
            }
        })
    });

    // Detail
    $('#table-target tbody').on('click', '.detail', function () {
        let id = $(this).attr('id')
        document.querySelector('.modal-body').innerHTML = ''

        $.ajax({
            url: "pkl/" + id,
            type: 'GET',
            success: function (result) {
                document.querySelector('.modal-title').innerHTML =
                    `Detail PKL`
                let file = ``;
                let fileDocument = ``;
                let detail = ``;
                let members = `<tr class="text-nowrap">
                        <td></td>
                        <td>Nama</td>
                        <td>NIM</td>
                    </tr>`;

                if (result.data.document !== null) {
                    file += `
                        <div class="mb-3">
                            <label class="form-label">Surat Balasan PKL</label>
                            <div>
                                <a href="../storage/${result.data.document.name}" target="_blank">
                                    <i class='bx bx-file bx-lg'></i>
                                </a>
                            </div>
                            <div class="form-text">
                                <i>Click</i> untuk membuka file.
                            </div>
                        </div>`
                }

                if (result.data.pkl_document !== null) {
                    fileDocument += `
                        <div class="mb-3">
                            <label class="form-label">Berkas PKL</label>
                            <div>
                                <a href="../storage/${result.data.pkl_document.name}" target="_blank">
                                    <i class='bx bx-file bx-lg'></i>
                                </a>
                            </div>
                            <div class="form-text">
                                <i>Click</i> untuk membuka file.
                            </div>
                        </div>`
                }

                result.data.members.forEach(function (member) {
                    members += `
                        <tr>
                            <td>
                                <div class="avatar avatar-sm pull-up">
                                    <img src="${member.student.user.image_profile}" alt="Foto"
                                        class="object-fit-cover rounded-circle" />
                                </div>
                            </td>
                            <td>${member.full_name}</td>
                            <td>${member.student.nim}</td>
                        </tr>`
                })

                supervisorName = '';
                if (result.data.supervisor !== null) supervisorName = result.data.supervisor.lecturer.user.full_name;

                detail += `
                <label class="fw-semibold">Anggota</label>
                <table class="table table-bordered small">
                    ${members}
                </table>
                <div class="mb-3">
                    <label class="form-label">Nama Pembimbing</label>
                    <input class="form-control" type="text" value="${supervisorName}" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tanggal</label>
                    <input class="form-control" type="text" value="${result.data.start_date_convert}" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label">Judul PKL</label>
                    <textarea rows="2" class="form-control" readonly>${result.data.title}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Rencana PKL</label>
                    <textarea rows="3" class="form-control" readonly>${result.data.description}</textarea>
                </div>
                <label class="fw-semibold">Tempat PKL</label>
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Nama</label>
                        <input class="form-control" type="text" value="${result.data.place.name}" readonly>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Sektor</label>
                        <input class="form-control" type="text" value="${result.data.place.sector}" readonly>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Telepon</label>
                        <input class="form-control" type="text" value="${result.data.place.phone_number}" readonly>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Pembimbing Lapangan</label>
                        <input class="form-control" type="text" value="${result.data.place.person_in_charge}" readonly>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jabatan Pembimbing Lapangan</label>
                        <input class="form-control" type="text" value="${result.data.place.position_person_in_charge}" readonly>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Alamat PKL</label>
                        <textarea rows="3" class="form-control" readonly>${result.data.place.address}</textarea>
                    </div>
                    ${file}
                    ${fileDocument}
                </div>`

                $('#modal-target').modal('show')
                document.querySelector('.modal-body').innerHTML = detail
            }
        })
    });

    // Delete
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
                    url: "jadwal-seminar-pkl/" + id,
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
                    },
                    complete: function () {
                        $('[data-bs-toggle="tooltip"]').tooltip({
                            "html": true,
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

    // News Report
    $('#table-target tbody').on('click', '.news-report', function () {
        let seminarId = $(this).attr('id')
        document.querySelector('#modal-target .modal-body').innerHTML = '';

        $.ajax({
            url: "berita-acara-pkl/",
            type: 'GET',
            data: {
                'seminar_id': seminarId
            },
            success: function (result) {
                document.querySelector('.modal-title').innerHTML =
                    `Berita Acara ${result.newsReportStatus.pkl.student_leader.full_name}`

                let newsReport = ``;
                let dateNow = new Date().toJSON().slice(0, 10);
                if (result.newsReportStatus.date > dateNow) {
                    newsReport += `
                    <div class="text-danger fst-italic text-center">Waktu pengisian belum dimulai.</div>`;

                } else {
                    newsReport += `
                        <div class="d-flex justify-content-center">
                            <a href="berita-acara-pkl/${result.newsReportStatus.news_report.id}" class="btn btn-primary mb-3 text-white">
                                <i class='tf-icons bx bxs-download'></i>&nbsp; Download Berita Acara
                            </a>
                        </div>
                        <hr class="mx-0">
                        <h6 class="text-uppercase mb-0 font-semibold">Status Pengisian</h6>
                        <div class="text-muted text-sm mb-3 small">
                            Penguji diharapkan telah mengisi penilaian untuk melengkapi isi dalam berita acara.
                        </div>`

                    if(result.newsReportStatus.pkl.examiners.length === 0) {
                        newsReport += `<h6 class="mb-0 text-danger fst-italic">Dosen penguji belum ditentukan.</h6>`
                    }

                    result.newsReportStatus.pkl.examiners.forEach(function (examiner) {
                        let status = `<span class="badge bg-danger me-1 text-uppercase">Belum Mengisi</span>`;
                        let signatureFile = ``;

                        if(examiner.assessment !== null) status = `<span class="badge bg-success me-1 text-uppercase">Telah Mengisi</span>`;
                        if(examiner.signature_file !== null) signatureFile = `<img src="${examiner.signature_file}" class="me-3" height="40">`
                        newsReport += `
                        <div class="d-flex mb-3">
                            <div class="flex-shrink-0">
                                <img src="${examiner.lecturer.user.image_profile}" class="me-3" height="30">
                            </div>
                            <div class="flex-grow-1 row">
                                <div class="col-sm-6 mb-sm-0 mb-2">
                                    <h6 class="mb-0">${examiner.lecturer.user.full_name}</h6>
                                    <small class="text-muted">${examiner.role}</small>
                                </div>
                                <div class="col-sm-3">

                                </div>
                                <div class="col-sm-3">
                                    <div>
                                        ${status}
                                    </div>
                                </div>
                            </div>
                        </div>`
                    });


                    let members = `
                        <h6 class="text-uppercase mt-4 mb-0 font-semibold">Daftar Nilai</h6>
                        <table class="table small">
                            <tr class="text-nowrap">
                                <th></th>
                                <th>Nama</th>
                                <th>NIM</th>
                                <th>Nilai</th>
                                <th></th>
                            </tr>`;

                    result.newsReportStatus.pkl.members.forEach(function (member) {
                        let finalScore = (result.newsReportStatus.news_report.group_score * 0.5) + (member.individual_score * 0.5);
                        if(member.coordinator_score !== 0) finalScore = member.coordinator_score;
                        members += `
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="avatar avatar-sm pull-up">
                                            <img src="${member.student.user.image_profile}" alt="Foto"
                                                class="object-fit-cover rounded-circle" />
                                        </div>
                                    </td>
                                    <td>${member.full_name}</td>
                                    <td>${member.student.nim}</td>
                                    <td>${finalScore}</td>
                                    <td>
                                        <a href="penilaian-anggota-pkl/${member.id}/edit"
                                            class="btn btn-warning btn-sm btn-icon"
                                            data-bs-toggle="tooltip" data-bs-offset="0,4"
                                            data-bs-placement="top" data-bs-html="true" title="Edit Nilai">
                                            <span class="tf-icons bx bx-edit-alt"></span>
                                        </a>
                                    </td>
                                </tr>
                            </tbody>`;
                    });

                    members += `</table>`;

                    newsReport += `${members}`;
                }
                $('#modal-target').modal('show')
                document.querySelector('.modal-body').innerHTML = newsReport;
            },
            complete: function () {
                $('[data-bs-toggle="tooltip"]').tooltip({
                    "html": true,
                })
            }
        })
    });

    $('#table-target tbody').on('click', '.finished', function () {
        let id = $(this).attr("id")

        Swal.fire({
            title: 'Yakin dengan keputusannya?',
            text: "Tidak dapat dikembalikan lagi!",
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
                    url: "hasil-seminar-pkl/" + id,
                    type: 'POST',
                    data: {
                        '_method': 'PUT'
                    },
                    success: function () {
                        Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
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
