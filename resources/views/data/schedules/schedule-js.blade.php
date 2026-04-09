<script>

    let dataTable = $('#table-target').DataTable({
        "responsive": true,
        "autoWidth": false,
        "ajax": "jadwal-kerja",
        "columns": [{
                "render": function (data, type, full, meta) {
                    return meta.row + 1;
                }
            },
            {
                data: 'name'
            },
            {
                data: 'role.name'
            },
            {
                "render": function (data, type, full, meta) {
                    return `${full.start_date} - ${full.end_date}`
                }
            },
            {
                sortable: false,
                "render": function (data, type, full, meta) {
                    return `${full.start_time} - ${full.end_time}`
                }
            },
            {
                sortable: false,
                "render": function (data, type, full, meta) {
                    return `<a href="jadwal-kerja/${full.id}/edit"
                    class="btn btn-icon btn-warning"
                    data-bs-toggle="tooltip" data-bs-offset="0,4"
                    data-bs-placement="top" data-bs-html="true" title="Edit">
                    <span class="tf-icons bx bx-edit-alt"></span>
                    </a>`
                }
            }
        ],
        "initComplete": function (settings, json) {
            $('[data-bs-toggle="tooltip"]').tooltip({
                "html": true,
            })
        },
    })

</script>
