<script>

    let dataTable = $('#table-target').DataTable({
        "responsive": true,
        "autoWidth": false,
        "ajax": "sertifikasi-saya",
        "columns": [
            {
                data: 'schedule.certification.name'
            },
            {
                "render": function (data, type, full, meta) {
                    return `${full.schedule.start_date_convert} - ${full.schedule.end_date_convert}. </br>${full.schedule.start_time_convert} - ${full.schedule.end_time_convert}.`
                }
            },
            {
                "render": function (data, type, full, meta) {
                    let label = 'warning'
                    let status = 'Belum Disetujui'
                    if (full.is_approved == 1) {
                        label = 'success'
                        status = 'Disetujui'
                    } else if (full.is_approved == -1) {
                        label = 'danger'
                        status = 'Ditolak'
                    }

                    return `<span class="badge bg-label-${label} me-1 text-uppercase">${status}</span>`
                }
            },
        ],
        "initComplete": function (settings, json) {
            $('[data-bs-toggle="tooltip"]').tooltip({
                "html": true,
            })
        },
    });

</script>
