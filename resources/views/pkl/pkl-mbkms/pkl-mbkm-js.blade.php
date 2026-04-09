<script>
    let dataTable = $('#table-target').DataTable({
        "responsive": true,
        "autoWidth": false,
        "ajax": "pkl-mbkm",
        "columns": [{
                "render": function (data, type, full, meta) {
                    return full.student_leader.full_name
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
                        <a href="pkl-mbkm/${full.id}/edit"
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
        "initComplete": function (settings, json) {
            $('[data-bs-toggle="tooltip"]').tooltip({
                "html": true,
            })
        },
    });

    // Detail
    $('#table-target tbody').on('click', '.detail', function () {
        let id = $(this).attr('id')
        document.querySelector('.modal-body').innerHTML = ''

        $.ajax({
            url: "pkl-mbkm/" + id,
            type: 'GET',
            success: function (result) {
                document.querySelector('.modal-title').innerHTML =
                    `Detail PKL`
                let file = ``;
                let fileDocument = ``;
                let detail = ``;
                let members = `<tr class="text-nowrap">
                        <th></th>
                        <th>Nama</th>
                        <th>NIM</th>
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
                                <div class="avatar avatar-md mx-auto pull-up">
                                    <img src="${member.student.user.image_profile}" alt="Foto"
                                        class="object-fit-cover rounded-circle" />
                                </div>
                            </td>
                            <td>${member.full_name}</td>
                            <td>${member.student.nim}</td>
                        </tr>`
                });

                detail += `
                <table class="table table-borderless small">
                    ${members}
                </table>
                <div class="mb-3">
                    <label class="form-label">Tanggal Mulai</label>
                    <input class="form-control" type="text" value="${result.data.start_date_convert}" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label">Judul PKL</label>
                    <textarea rows="2" class="form-control" readonly>${result.data.title}</textarea>
                </div>
                    ${file}
                    ${fileDocument}`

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

</script>
