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
            url: "pkl",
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
                "render": function (data, type, full, meta) {
                    let label = 'danger'
                    let status = 'Belum Menentukan Pembimbing & Penguji';

                    if (full.examiners.length !== 0 && full.supervisor !== null) {
                        label = 'success'
                        status = 'Ditentukan'
                    } else if (full.examiners.length !== 0 && full.supervisor === null) {
                        label = 'warning';
                        status = 'Belum Menentukan Pembimbing'
                    } else if (full.examiners.length === 0 && full.supervisor !== null) {
                        label = 'warning';
                        status = 'Belum Menentukan Penguji'
                    }

                    return `<span class="small bg-label-${label} text-wrap">${status}</span>`
                }
            },
            {
                data: 'title'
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
                    let result = `
                        <button id="${full.id}"
                        class="btn btn-icon btn-info detail"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="Detail">
                        <span class="tf-icons bx bxs-info-circle"></span>
                        </button>
                        <button id="${full.id}"
                        class="btn btn-icon btn-success progresses"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="Progress">
                        <span class="tf-icons bx bx-time"></span>
                        </button>
                        <button id="${full.id}"
                        class="btn btn-icon btn-primary supervisor"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="Pembimbing">
                        <span class="tf-icons bx bxs-user"></span>
                        </button>
                        <button id="${full.id}"
                        class="btn btn-icon btn-dark examiners"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="Penguji">
                        <span class="tf-icons bx bxs-user"></span>
                        </button>
                        <a href="pkl/${full.id}/edit"
                        class="btn btn-icon btn-warning update"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="Edit">
                        <span class="tf-icons bx bx-edit-alt"></span>
                        </a>
                        <button id="${full.id}"
                        class="btn btn-icon btn-danger delete"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="Hapus">
                        <span class="tf-icons bx bxs-trash"></span>
                        </button>`

                    return `${result}`
                }
            }
        ],
    });

    $('#year-active').on('change', function () {
        dataTable.ajax.reload();
    });

    $('#table-target tbody').on('click', '.supervisor', function () {
        let id = $(this).attr('id')
        document.querySelector('.modal-body').innerHTML = ''

        $.ajax({
            url: "pembimbing-pkl/" + id,
            type: 'GET',
            success: function (result) {
                document.querySelector('.modal-title').innerHTML = `Pembimbing PKL`;

                let selectedOption;
                let pklSupervisors = `
                            <label class="form-label">Pembimbing</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class='bx bx-user'></i></span>
                                <select id="${id}" class="form-select select2 pkl-supervisors" name="lecturer_id"
                                    data-placeholder="Pilih Pembimbing" required>
                                    <option value=""></option>`

                result.pklSupervisors.forEach(function (pklSupervisor) {
                    selectedOption = '';
                    if (result.supervisor !== null) {
                        if (pklSupervisor.id == result.supervisor.lecturer_id) {
                            selectedOption = "selected";
                        }
                    }

                    pklSupervisors +=
                        `<option id="${pklSupervisor.user_id}" value="${pklSupervisor.id}" ${selectedOption}>${pklSupervisor.user.full_name}</option>`
                });

                pklSupervisors += `</select></div>`

                $('#modal-target').modal('show')
                document.querySelector('.modal-body').innerHTML = pklSupervisors;
            },
            complete: function () {
                $('.select2').select2({
                    theme: 'bootstrap-5',
                })
            }
        })
    });

    // Supervisor
    $(document).on('change', '.pkl-supervisors', function () {
        let pklId = $(this).attr('id');
        let supervisorId = $(this).val();
        let userId = $(this).children(':selected').attr('id');

        $.ajax({
            url: "pembimbing-pkl/" + pklId,
            type: 'POST',
            data: {
                '_method': 'PUT',
                'lecturer_id': supervisorId,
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
                    url: "pkl/" + id,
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
    });

    // Progresses
    $('table tbody').on('click', '.progresses', function () {
        let id = $(this).attr('id')
        document.querySelector('.modal-body').innerHTML = '';

        $.ajax({
            url: "progress-bimbingan-pkl/" + id,
            type: 'GET',
            success: function (result) {
                document.querySelector('.modal-title').innerHTML =
                    `Daftar Progress`

                let progresses = `
                    <div class="table-responsive text-wrap">
                        <table class="table table-bordered small">
                            <thead class="small">
                                <tr>
                                    <th>Penginput</th>
                                    <th>Tanggal</th>
                                    <th>Judul</th>
                                    <th>Deskripsi</th>
                                </tr>
                            </thead>`;

                if (result.progresses == null) {
                    progresses += `
                    <tr>
                        <td class="text-danger fst-italic text-center" colspan="4">Belum Ada Progress</td>
                    </tr>`;

                } else {

                    result.progresses.forEach(function (progress) {
                        let content = '';
                        if (progress.content !== null) content = progress.content;

                        progresses += `
                        <tr>
                            <td class="fw-semibold">${progress.member.full_name }</td>
                            <td>${progress.date_convert}</td>
                            <td>${progress.title}</td>
                            <td>${content}</td>
                        </tr>`
                    })

                }

                progresses += `</table></div>`

                $('#modal-target').modal('show')
                document.querySelector('.modal-body').innerHTML = progresses
            }
        })
    });

</script>
