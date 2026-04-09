<script>
    let dataTable = $('#table-target').DataTable({
        "responsive": true,
        "autoWidth": false,
        "ajax": "{{ request()->segment(3) }}",
        "columns": [
            {
                data: 'student.user.full_name'
            },
            {
                data: 'title'
            },
            {
                "render": function (data, type, full, meta) {
                    let mainSupervisor = full.main_supervisor
                    let status = full.main_supervisor_agreement
                    if (status === 1) { status = `bx-check`; button = `success` }
                    else if (status === 0) { status = `bx-bx-question-mark`; button = `warning` }
                    else { status = `bx-x`; button = `danger` }
                    return `${mainSupervisor}  <span class="badge badge-center rounded-pill bg-${button}">
                        <i class="bx ${status}"></i></span>`
                }
            },
            {
                "render": function (data, type, full, meta) {
                    let secondarySupervisor = full.secondary_supervisor
                    let status = full.secondary_supervisor_agreement
                    if (status === 1) { status = `bx-check`; button = `success` }
                    else if (status === 0) { status = `bx-bx-question-mark`; button = `warning` }
                    else { status = `bx-x`; button = `danger` }

                    if (secondarySupervisor == '') return "";
                    return `${secondarySupervisor}  <span class="badge badge-center rounded-pill bg-${button}">
                        <i class="bx ${status}"></i></span>`;
                }
            },
            {
                sortable: false,
                "render": function (data, type, full, meta) {
                    return `
                        <button id="${full.id}"
                        class="btn btn-icon btn-info mb-1 detail"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="Detail">
                        <span class="tf-icons bx bxs-info-circle"></span>
                        </button>
                        <button id="${full.id}"
                        class="btn btn-icon btn-danger mb-1 delete"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="Hapush">
                        <span class="tf-icons bx bx-trash"></span>
                        </button>`
                }
            }
        ],
        "initComplete": function (settings, json) {
            $('[data-bs-toggle="tooltip"]').tooltip({
                "html": true,
            })
        },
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
                    url: "pra-proposal/" + id,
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

    // Detail

    $('#table-target tbody').on('click', '.detail', function () {
        let id = $(this).attr('id')
        document.querySelector('#modal-target .modal-body').innerHTML = ''

        $.ajax({
            url: "pra-proposal/" + id,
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
                document.querySelector('#modal-target .modal-body').innerHTML = detail
            }
        })
    })

</script>
