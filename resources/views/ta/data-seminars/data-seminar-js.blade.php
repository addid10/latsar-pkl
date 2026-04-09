<script>
    let dataTable = $('#table-target').DataTable({
        "responsive": true,
        "autoWidth": false,
        "ajax": "jadwal-seminar",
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
                    return `${full.seminar_place.name}. </br>${full.start_date_convert}. </br>${full.seminar_hour.name}`
                }
            },
            {
                sortable: false,
                "render": function (data, type, full, meta) {
                    let dateNow = new Date().toJSON().slice(0, 10);
                    if (full.date > dateNow) return `–`;

                    return `
                            <button id="${full.id}"
                            class="btn btn-icon btn-success finished"
                            data-bs-toggle="tooltip" data-bs-offset="0,4"
                            data-bs-placement="top" data-bs-html="true" title="Lulus">
                            <span class="tf-icons bx bx-check"></span>
                            </button>`
                            // <button id="${full.id}"
                            // class="btn btn-icon btn-danger failed"
                            // data-bs-toggle="tooltip" data-bs-offset="0,4"
                            // data-bs-placement="top" data-bs-html="true" title="Mengulang/Gagal">
                            // <span class="tf-icons bx bx-x"></span>
                            // </button>`
                }
            },
            {
                sortable: false,
                "render": function (data, type, full, meta) {
                    return `
                            <button id="${full.id}"
                            class="btn btn-icon btn-dark news-report"
                            data-bs-toggle="tooltip" data-bs-offset="0,4"
                            data-bs-placement="top" data-bs-html="true" title="Berita Acara">
                            <span class="tf-icons bx bx-book"></span>
                            </button>
                            <button id="${full.id}"
                            class="btn btn-icon btn-secondary revisions"
                            data-bs-toggle="tooltip" data-bs-offset="0,4"
                            data-bs-placement="top" data-bs-html="true" title="Daftar Revisi">
                            <span class="tf-icons bx bx-list-check"></span>
                            </button>
                            <button id="${full.log.ta.id}"
                            class="btn btn-icon btn-info detail"
                            data-bs-toggle="tooltip" data-bs-offset="0,4"
                            data-bs-placement="top" data-bs-html="true" title="Detail">
                            <span class="tf-icons bx bxs-info-circle"></span>
                            </button>
                            <button id="${full.id}"
                            class="btn btn-icon btn-success schedule"
                            data-bs-toggle="tooltip" data-bs-offset="0,4"
                            data-bs-placement="top" data-bs-html="true" title="Detail Jadwal">
                            <span class="tf-icons bx bx-calendar"></span>
                            </button>
                            <button id="${full.log.id}"
                            class="btn btn-icon btn-primary examiners"
                            data-bs-toggle="tooltip" data-bs-offset="0,4"
                            data-bs-placement="top" data-bs-html="true" title="Daftar Penguji">
                            <span class="tf-icons bx bx-user"></span>
                            </button>
                            <a href="jadwal-seminar/${full.id}/edit"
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

    $('#table-target tbody').on('click', '.schedule', function () {
        let id = $(this).attr('id')
        document.querySelector('.modal-body').innerHTML = ''

        $.ajax({
            url: "jadwal-seminar/" + id,
            type: 'GET',
            success: function (result) {
                document.querySelector('.modal-title').innerHTML =
                    `Jadwal Seminar`

                console.log(result)

                let schedule = ''

                if (result.data == null) {
                    schedule = `
                        <img src="../img/illustrations/page-misc-error-light.png"
                            width="300" class="img-fluid mx-auto d-block">
                        </td>`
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

    $('#table-target tbody').on('click', '.examiners', function () {
        let id = $(this).attr('id')
        document.querySelector('#modal-target .modal-body').innerHTML = ''

        $.ajax({
            url: "penguji/" + id,
            type: 'GET',
            success: function (result) {
                document.querySelector('.modal-title').innerHTML =
                    `Daftar Penguji ${result.data.ta.student.user.full_name}`

                let examiners = `
                <div class="table-responsive text-wrap m-3">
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
                        <td colspan="3" class="text-danger fst-italic text-center">Penguji belum ditentukan.</td>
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
                                class="btn btn-icon btn-warning mb-1"
                                data-bs-toggle="tooltip" data-bs-offset="0,4"
                                data-bs-placement="top" data-bs-html="true" title="Edit">
                                <span class="tf-icons bx bx-edit-alt"></span>
                                </a>
                            </td>
                        </tr>`
                    })
                }

                examiners += `</table></div>`

                $('#modal-target').modal('show')
                document.querySelector('.modal-body').innerHTML = examiners
            }
        })
    })

    $('#table-target tbody').on('click', '.revisions', function () {
        let seminarId = $(this).attr('id')
        document.querySelector('#modal-target .modal-body').innerHTML = ''

        $.ajax({
            url: "revisi/" + seminarId,
            type: 'GET',
            success: function (result) {
                document.querySelector('#modal-target .modal-title').innerHTML =
                    `Daftar Revisi Penelitian ${result.data.log.ta.student.user.full_name}`

                let revisions = ``

                if (result.data.news_report.revisions == '') {
                    revisions += `
                    <div class="text-danger fst-italic text-center">Waktu pengisian belum dimulai.</div>`;

                } else {

                    result.data.news_report.revisions.forEach(function (data) {
                        revisions += `
                        <div class="d-flex mb-3">
                            <div class="flex-shrink-0">
                                <img src="${data.examiner.lecturer.user.image_profile}" class="me-3" height="30">
                            </div>
                            <div class="flex-grow-1 row">
                                <div class="col-sm-4 mb-sm-0 mb-2">
                                    <h6 class="mb-0">${data.examiner.lecturer.user.full_name}</h6>
                                    <small class="text-muted">${data.examiner.role}</small>
                                </div>
                                <div class="col-sm-8">
                                    <div>
                                        ${data.content}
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
                    url: "jadwal-seminar/" + id,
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

    $('#table-target tbody').on('click', '.news-report', function () {
        let id = $(this).attr('id')
        document.querySelector('#modal-target .modal-body').innerHTML = ''

        $.ajax({
            url: "berita-acara/" + id,
            type: 'GET',
            success: function (result) {
                document.querySelector('.modal-title').innerHTML =
                    `Berita Acara ${result.data.log.ta.student.user.full_name}`

                let newsReport = ``;
                let dateNow = new Date().toJSON().slice(0, 10);
                if (result.data.date > dateNow) {
                    newsReport += `
                    <div class="text-danger fst-italic text-center">Waktu pengisian belum dimulai.</div>`;

                } else {
                    newsReport += `
                        <div class="d-flex justify-content-center">
                            <a href="berita-acara/${result.data.news_report.id}/download" class="btn btn-primary mb-3 text-white">
                                <i class='tf-icons bx bxs-download'></i>&nbsp; Download Berita Acara
                            </a>
                        </div>
                        <hr class="mx-0">
                        <h6 class="text-uppercase mb-0 font-semibold">Status Pengisian</h6>
                        <div class="text-muted text-sm mb-3 small">
                            Penguji diharapkan telah mengisi penilaian untuk melengkapi isi dalam berita acara.
                        </div>`

                    if(result.data.log.examiners.length === 0) {
                        newsReport += `<h6 class="mb-0 text-danger fst-italic">Dosen penguji belum ditentukan.</h6>`
                    }

                    result.data.log.examiners.forEach(function (examiner) {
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


                    let score = result.data.news_report.score;
                    let averageScore = result.data.news_report.average_score;
                    if (score === null) {
                        score = averageScore
                        if (averageScore === '') {
                            score = 0;
                        }
                    }

                    newsReport += `
                    <hr class="mx-0">
                        <div class="row">
                            <div class="col-sm-6 mb-sm-0 mb-2 pt-2">
                                <h6 class="text-uppercase mb-0 font-semibold">Nilai Rata-Rata Akhir</h6>
                                <small class="text-muted">Akumulasi rata-rata nilai yang diberikan tim penguji.</small>
                            </div>
                            <div class="col-sm-3 pt-2">
                                ${score} (${result.data.news_report.grade})
                            </div>
                            <div class="col-sm-3">
                                <a href="berita-acara/${result.data.news_report.id}/edit"
                                class="btn btn-warning mb-1"
                                data-bs-toggle="tooltip" data-bs-offset="0,4"
                                data-bs-placement="top" data-bs-html="true" title="Edit Nilai">
                                <span class="tf-icons bx bx-edit-alt"></span>
                                Edit Nilai
                                </a>
                            </div>
                        </div>`

                    let seminarResult = 'Belum ada kesimpulan', isPassed = 'Tidak Lulus', isPassedLabel = 'danger';
                    if (result.data.news_report.is_passed == 1) isPassed = 'Lulus', isPassedLabel = 'success';
                    if (result.data.news_report.seminar_result != null) {
                        seminarResult = `<span class="text-${isPassedLabel}">${isPassed} (${result.data.news_report.seminar_result.name})</span>`;
                    }

                    newsReport += `
                    <hr class="mx-0">
                        <div class="row">
                            <div class="col-sm-6 mb-sm-0 mb-2 pt-2">
                                <h6 class="text-uppercase mb-0 font-semibold">Hasil Seminar</h6>
                                <small class="text-muted">Hasil dari kesimpulan yang dilakukan penguji.</small>
                            </div>
                            <div class="col-sm-3 pt-2">
                                ${seminarResult}
                            </div>
                            <div class="col-sm-3">
                                <a href="berita-acara/${result.data.news_report.id}/hasil/edit"
                                class="btn btn-warning mb-1"
                                data-bs-toggle="tooltip" data-bs-offset="0,4"
                                data-bs-placement="top" data-bs-html="true" title="Edit Hasil">
                                <span class="tf-icons bx bx-edit-alt"></span>
                                Edit Hasil
                                </a>
                            </div>
                        </div>`
                }

                $('#modal-target').modal('show')
                document.querySelector('.modal-body').innerHTML = newsReport
            },
            complete: function () {
                $('[data-bs-toggle="tooltip"]').tooltip({
                    "html": true,
                })
            }
        })
    })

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
                    url: "hasil-seminar/" + id,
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
    })

    $('#table-target tbody').on('click', '.failed', function () {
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
                    url: "hasil-seminar/" + id,
                    type: 'DELETE',
                    success: function () {
                        Swal.fire({
                                icon: 'success',
                                title: 'Berhasil menggagalkan seminar!',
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
