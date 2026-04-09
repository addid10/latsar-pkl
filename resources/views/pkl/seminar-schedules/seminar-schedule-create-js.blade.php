<script>
    const url = window.location.href;

    let dataTable = $('#table-target').DataTable({
        "responsive": true,
        "autoWidth": false,
        "ajax": url,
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
                    return `${full.seminar_place.name}. </br>${full.start_date_convert}.`
                }
            },
            {
                "render": function (data, type, full, meta) {
                    return `${full.seminar_hour.name}`
                }
            },
        ]
    })

</script>
