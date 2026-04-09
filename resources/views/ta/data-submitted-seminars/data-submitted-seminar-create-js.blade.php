<script>
    let dataTable = $('#table-target').DataTable({
        "responsive": true,
        "autoWidth": false,
        "ajax": "../../jadwal-seminar",
        "columns": [{
                data: 'log.ta.student.user.full_name'
            },
            {
                "render": function (data, type, full, meta) {
                    let label = 'warning'
                    let status = 'Seminar Proposal'
                    if (full.log.status.name == "Tugas Akhir") {
                        label = 'primary'
                        status = 'Sidang Tugas Akhir'
                    }

                    return `<span class="badge bg-${label} me-1 text-uppercase">${status}</span>`
                }
            },
            {
                data: 'log.ta.title'
            },
            {
                "render": function (data, type, full, meta) {
                    return `${full.seminar_place.name}. </br>${full.start_date_convert}. </br>${full.seminar_hour.name}`
                }
            },
        ],
        "initComplete": function (settings, json) {
            $('[data-bs-toggle="tooltip"]').tooltip({
                "html": true,
            })
        },
    })

</script>
