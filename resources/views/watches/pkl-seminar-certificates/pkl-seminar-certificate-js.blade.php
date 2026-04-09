<script>

    let dataTable = $('#table-target').DataTable({
        "responsive": true,
        "autoWidth": false,
        "ajax": "sertifikat-seminar-pkl",
        "columns": [
            {
                data: 'seminar.pkl.title'
            },
            {
                sortable: false,
                "render": function (data, type, full, meta) {
                    return `${full.seminar.seminar_place.name}.</br> ${full.seminar.start_date_convert}. </br>
                    <span class="badge bg-dark me-1">${full.seminar.seminar_hour.name}</span>`
                }
            },
            {
                "render": function (data, type, full, meta) {
                    let label = 'danger'
                    let status = 'Belum Dinyatakan Hadir'

                    if (full.is_valid == 1) {
                        label = 'success'
                        status = 'Dinyatakan Hadir'
                    }

                    return `<span class="badge bg-${label} me-1 text-uppercase">${status}</span>`
                }
            },
            {
                sortable: false,
                "render": function (data, type, full, meta) {
                    return `
                        <button id="${full.id}"
                        class="btn btn-icon btn-dark print"
                        data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true" title="Cetak Sertifikat">
                        <span class="tf-icons bx bx-printer"></span>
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

</script>
