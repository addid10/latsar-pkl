<script>
    let dataTable = $('#table-target').DataTable({
        "responsive": true,
        "autoWidth": false,
        "ajax": "presensi-seminar-pkl",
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
                sortable: false,
                "render": function (data, type, full, meta) {
                    return `
                        <button id="${full.id}"
                        class="btn btn-icon btn-dark watchers"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="Penonton">
                        <span class="tf-icons bx bx-user"></span>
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

    $('#table-target tbody').on('click', '.watchers', function () {
        let id = $(this).attr('id')
        document.querySelector('#modal-target .modal-body').innerHTML = ''

        $.ajax({
            url: "presensi-seminar-pkl/" + id,
            type: 'GET',
            success: function (result) {
                document.querySelector('.modal-title').innerHTML = 'Presensi Penonton'

                let watchers = `
            <div class="table-responsive text-wrap m-3">
                <table class="table table-borderless">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Kehadiran</th>
                        </tr>
                    </thead>`

                if (result.data == '') {
                    watchers += `
                <tr>
                    <td colspan="2" class="text-danger fst-italic text-center">Belum Ada Penonton</td>
                </tr>`

                } else {

                    result.data.forEach(function (data) {
                        let checked = '';
                        if (data.is_valid == 1) checked = 'checked';

                        watchers += `
                    <tr>
                        <td>${data.student.user.full_name}</td>
                        <td>
                            <div class="form-check form-switch mb-2">
                                <input id="${data.id}" class="form-check-input presence" type="checkbox" ${checked}>
                            </div>
                        </td>
                    </tr>`
                    })
                }

                watchers += `</table></div>`

                $('#modal-target').modal('show')
                document.querySelector('.modal-body').innerHTML = watchers
            }
        })
    })

    $(document).ready(function(){
        $(document).on('change', '.presence', function () {
            let id = $(this).attr('id')

            $.ajax({
                url: "presensi-seminar-pkl/" + id,
                type: 'POST',
                data: {
                    '_method': 'PUT'
                },
            })
        })
    })
</script>
