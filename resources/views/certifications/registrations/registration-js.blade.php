<script>

    let dataTable = $('#table-target').DataTable({
        "responsive": true,
        "autoWidth": false,
        "ajax": "daftar-sertifikasi",
        "columns": [
            {
                data: 'certification.name'
            },
            {
                "render": function (data, type, full, meta) {
                    return `${full.start_date_convert} - ${full.end_date_convert}. </br>${full.start_time_convert} - ${full.end_time_convert}.`
                }
            },
            {
                data: 'registrant_count'
            },
            {
                sortable: false,
                "render": function (data, type, full, meta) {
                    let registrantButton = `
                        <button id="${full.id}"
                        class="btn btn-icon btn-dark registrants"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="Mahasiswa Terdaftar">
                        <span class="tf-icons bx bx-user"></span>
                        </button>`

                    let registrationButton = `
                        <button id="${full.id}"
                        class="btn btn-icon btn-success registration"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="Daftar Sertifikasi">
                        <span class="tf-icons bx bx-log-in"></span>
                        </button>`

                    let button = `${registrantButton} ${registrationButton}`

                    full.certification_students.forEach( student => {
                        if (student.student_id == `{{ Auth::user()->student->id }}`) {
                            button = `${registrantButton}`
                        }
                    })

                    if (full.is_full) {
                        button = `${registrantButton}`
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
    });

    $('#table-target tbody').on('click', '.registration', function () {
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
                    url: "daftar-sertifikasi",
                    type: 'POST',
                    data: {
                        'schedule_id': id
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
                                    window.location = `sertifikasi-saya`
                                }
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

    $('#table-target tbody').on('click', '.registrants', function () {
        let id = $(this).attr('id')
        document.querySelector('#modal-target .modal-body').innerHTML = ''

        $.ajax({
            url: "daftar-sertifikasi/" + id,
            type: 'GET',
            success: function (result) {
                document.querySelector('.modal-title').innerHTML = 'Daftar Mahasiswa Terdaftar'

                let registrants = `
                <div class="table-responsive text-wrap m-3">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nama</th>
                            </tr>
                        </thead>`

                if (result.data == '') {
                    registrants += `
                    <tr>
                        <td>
                        <img src="../../img/illustrations/page-misc-error-light.png"
                            width="300" class="img-fluid mx-auto d-block">
                        </td>
                    </tr>`

                } else {

                    result.data.forEach(function (data) {
                        registrants += `
                        <tr>
                            <td>${data.student.user.full_name}</td>
                        </tr>`
                    })
                }

                registrants += `</table></div>`

                $('#modal-target').modal('show')
                document.querySelector('.modal-body').innerHTML = registrants
            }
        })
    });
</script>
