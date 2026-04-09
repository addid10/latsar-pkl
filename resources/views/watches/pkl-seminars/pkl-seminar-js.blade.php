<script>
    let dataTable = $('#table-target').DataTable({
        "responsive": true,
        "autoWidth": false,
        "ajax": "seminar-pkl",
        "columns": [
            {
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

                    members += `</ul>`
                    return members
                }
            },
            {
                data: 'pkl.title'
            },
            {
                sortable: false,
                "render": function (data, type, full, meta) {
                    return `${full.seminar_place.name}. </br>${full.start_date_convert}. </br>
                    <span class="badge bg-dark me-1">${full.seminar_hour.name}</span>`
                }
            },
            {
                "render": function (data, type, full, meta) {
                    let label = ''
                    let status = ''

                    if (full.is_full == 1) {
                        label = 'danger'
                        status = 'Penuh'
                    } else if (full.is_full == 0) {
                        label = 'success'
                        status = 'Tersedia'
                    }

                    return `<span class="d-block badge bg-${label} me-1 text-uppercase">${status}</span>
                    <span class="d-block badge bg-secondary me-1">${full.watcher_count}/${full.watcher_quota}</span>`
                }
            },
            {
                sortable: false,
                "render": function (data, type, full, meta) {
                    let watcherButton = `
                        <button id="${full.id}"
                        class="btn btn-icon btn-dark watchers"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="Penonton">
                        <span class="tf-icons bx bx-user"></span>
                        </button>`

                    let watchButton = `
                        <button id="${full.id}"
                        class="btn btn-icon btn-success watch"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="Tonton Seminar">
                        <span class="tf-icons bx bx-tv"></span>
                        </button>`

                    let button = `${watcherButton} ${watchButton}`

                    full.watchers.forEach( watcher => {
                        if (watcher.student_id == `{{ Auth::user()->student->id }}`) {
                            button = `${watcherButton}`
                        }
                    })

                    if (full.is_full) {
                        button = `${watcherButton}`
                    }

                    return button
                }
            }
        ],
        "initComplete": function (settings, json) {
            $('[data-bs-toggle="tooltip"]').tooltip({
                "html": true,
            })
        },
    })

    $('#table-target tbody').on('click', '.watch', function () {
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
                    url: "seminar-pkl",
                    type: 'POST',
                    data: {
                        'seminar_id': id
                    },
                    success: function (response) {
                        Swal.fire({
                                icon: response.icon,
                                title: response.message,
                                showConfirmButton: false,
                                timer: 1500
                            })
                            .then(function () {
                                if(response.status == 'success') {
                                    window.location = `sertifikat-seminar`
                                }
                                dataTable.ajax.reload()
                            })
                    },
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

    $('#table-target tbody').on('click', '.watchers', function () {
        let id = $(this).attr('id')
        document.querySelector('#modal-target .modal-body').innerHTML = ''

        $.ajax({
            url: "seminar-pkl/" + id,
            type: 'GET',
            success: function (result) {
                document.querySelector('.modal-title').innerHTML = 'Penonton'

                let watchers = `
                <div class="table-responsive text-wrap">
                    <table class="table table-borderless">
                        <thead>
                            <tr>
                                <th>Nama</th>
                            </tr>
                        </thead>`

                if (result.data == '') {
                    watchers += `
                    <tr>
                        <td class="text-danger fst-italic text-center">Belum Ada Penonton</td>
                    </tr>`

                } else {

                    result.data.forEach(function (data) {
                        watchers += `
                        <tr>
                            <td>${data.student.user.full_name}</td>
                        </tr>`
                    })
                }

                watchers += `</table></div>`

                $('#modal-target').modal('show')
                document.querySelector('.modal-body').innerHTML = watchers
            }
        })
    })
</script>
