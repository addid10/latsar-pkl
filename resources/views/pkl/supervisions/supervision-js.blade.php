<script>
    let dataTable = $('#table-target').DataTable({
        "responsive": true,
        "autoWidth": false,
        "ajax": "bimbingan-pkl",
        "columns": [{
                "render": function (data, type, full, meta) {
                    let members =
                        `<ul class="list-unstyled users-list m-0 avatar-group d-flex align-items-center">`;

                    full.pkl.members.forEach(function (member) {
                        members += `<li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top"
                                    class="avatar avatar-sm pull-up" title=""
                                    data-bs-original-title="${member.full_name}">
                                        <img src="${member.student.user.image_profile}" alt="Avatar" class="rounded-circle">
                                    </li>`
                    });

                    members += `</ul>`

                    return members
                }
            },
            {
                data: 'pkl.title'
            },
            {
                "render": function (data, type, full, meta) {
                    let label = 'success'
                    if (full.pkl.life_time > 60) {
                        label = 'warning'
                    } else if (full.pkl.life_time > 90) {
                        label = 'danger'
                    }

                    return `<span class="badge bg-${label} me-1 text-uppercase">${full.pkl.life_time} Hari</span>`
                }
            },
            {
                sortable: false,
                "render": function (data, type, full, meta) {
                    let result = `
                        <button id="${full.pkl.id}"
                        class="btn btn-icon btn-info detail"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="Detail">
                        <span class="tf-icons bx bxs-info-circle"></span>
                        </button>
                        <button id="${full.pkl.id}"
                        class="btn btn-icon btn-success progresses"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="Progress">
                        <span class="tf-icons bx bx-time"></span>
                        </button>
                        <button id="${full.pkl.id}"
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

    // Detail
    $('#table-target tbody').on('click', '.detail', function () {
        let id = $(this).attr('id')
        document.querySelector('.modal-body').innerHTML = ''

        $.ajax({
            url: "bimbingan-pkl/" + id,
            type: 'GET',
            success: function (result) {
                document.querySelector('.modal-title').innerHTML =
                    `Detail PKL`
                let file = ``;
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

                detail += `
                <label class="fw-semibold">Anggota</label>
                <table class="table table-bordered small">
                    ${members}
                </table>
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
                    url: "bimbingan-pkl/" + id,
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

</script>
