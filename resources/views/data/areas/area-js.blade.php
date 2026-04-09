<script>

    let dataTable = $('#table-target').DataTable({
        "responsive": true,
        "autoWidth": false,
        "ajax": "bidang-keahlian",
        "columns": [{
                "render": function (data, type, full, meta) {
                    return meta.row + 1;
                }
            },
            {
                data: 'name'
            },
            {
                sortable: false,
                "render": function (data, type, full, meta) {
                    return `
                    <a href="bidang-keahlian/${full.id}/edit"
                    class="btn btn-icon btn-warning"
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
            title: 'Apakah kamu yakin?',
            text: "Setelah dihapus, data tidak akan bisa dikembalikkan lagi.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#0369a1',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Hapus',
            didClose: () => {
                Swal.showLoading()
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "bidang-keahlian/" + id,
                    type: 'DELETE',
                    success: function () {
                        Swal.fire({
                                icon: 'success',
                                title: 'Berhasil dihapus',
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

</script>
