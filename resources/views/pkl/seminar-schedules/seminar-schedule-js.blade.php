<script>
    let dataTable = $('#table-target').DataTable({
        "responsive": true,
        "autoWidth": false,
        "ajax": "penjadwalan-seminar-pkl",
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
                    let label = 'danger';
                    let status = 'Belum diatur';
                    if (full.pkl.seminar !== null) {
                        label = 'success';
                        status = 'Terjadwal';
                    }

                    return `<span class="badge bg-${label} me-1 text-uppercase">${status}</span>`
                }
            },
            {
                sortable: false,
                "render": function (data, type, full, meta) {
                    let detail = `
                        <button id="${full.pkl.id}"
                        class="btn btn-icon btn-info detail"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="Detail">
                        <span class="tf-icons bx bxs-info-circle"></span>
                        </button>
                        <button id="${full.pkl.id}"
                        class="btn btn-icon btn-success schedule"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="Lihat Jadwal">
                        <span class="tf-icons bx bx-calendar"></span>
                        </button>`

                    let scheduleSetting = `
                        <a href="penjadwalan-seminar-pkl/${full.pkl.id}/create"
                        class="btn btn-icon btn-primary"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="Atur Jadwal">
                        <span class="tf-icons bx bx-cog"></span>
                        </a>`;

                    if (full.pkl.seminar !== null) return detail;

                    return `${detail}${scheduleSetting}`;
                }
            }
        ],
        "initComplete": function (settings, json) {
            $('[data-bs-toggle="tooltip"]').tooltip({
                "html": true,
            })
        },
    })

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

    $('#table-target tbody').on('click', '.schedule', function () {
        let id = $(this).attr('id')
        document.querySelector('.modal-body').innerHTML = ''

        $.ajax({
            url: "penjadwalan-seminar-pkl/" + id,
            type: 'GET',
            success: function (result) {
                document.querySelector('.modal-title').innerHTML =
                    `Jadwal Seminar`

                let schedule = ''

                if (result.seminar == null) {
                    schedule = `
                        <div class="text-danger fst-italic text-center">Belum Ada Jadwal</div>`
                } else {

                    schedule = `
                    <div class="mb-3">
                        <label class="form-label">Tanggal</label>
                        <input class="form-control" type="text" value="${result.seminar.start_date_convert}" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Waktu</label>
                        <input class="form-control" type="text" value="${result.seminar.seminar_hour.name}" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tempat</label>
                        <input class="form-control" type="text" value="${result.seminar.seminar_place.name}" readonly>
                    </div>`

                }

                $('#modal-target').modal('show')
                document.querySelector('.modal-body').innerHTML = schedule
            }
        })
    })

</script>
