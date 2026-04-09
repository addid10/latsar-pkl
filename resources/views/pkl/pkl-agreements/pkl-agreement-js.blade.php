<script>
    let dataTable = $('#table-target').DataTable({
        "responsive": true,
        "autoWidth": false,
        "ajax": "persetujuan-pkl",
        "columns": [{
                "render": function (data, type, full, meta) {
                    let members =
                        `<ul class="list-unstyled users-list m-0 avatar-group d-flex align-items-center">`;

                    full.members.forEach(function (member) {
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
                "render": function (data, type, full, meta) {
                    let label = 'danger'
                    let status = 'Belum Disetujui'
                    if (full.is_coordinator_approved == 1) {
                        label = 'success'
                        status = 'Disetujui'
                    }

                    return `<span class="badge bg-label-${label} me-1 text-uppercase">${status}</span>`
                }
            },
            {
                data: 'place.name'
            },
            {
                data: 'place.sector'
            },
            {
                data: 'place.person_in_charge'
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
                    url: "persetujuan-pkl/" + id,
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
                    url: "persetujuan-pkl/" + id,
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
            url: "pkl/" + id,
            type: 'GET',
            success: function (result) {
                document.querySelector('.modal-title').innerHTML =
                    `Detail Pra-PKL`

                let detail = ``;
                let members = `<tr class="text-nowrap">
                        <td></td>
                        <td>Nama</td>
                        <td>NIM</td>
                    </tr>`;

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
                <table class="table table-bordered">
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
                </div>`

                $('#modal-target').modal('show')
                document.querySelector('.modal-body').innerHTML = detail
            }
        })
    })

</script>
