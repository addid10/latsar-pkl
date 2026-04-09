<script>
    $('table tbody').on('click', '.progresses', function () {
        let id = $(this).attr('id')
        document.querySelector('.modal-body').innerHTML = ''

        $.ajax({
            url: "progress/" + id,
            type: 'GET',
            success: function (result) {
                let progress = `
                <div class="table-responsive text-wrap m-3">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Judul</th>
                                <th>Deskripsi</th>
                            </tr>
                        </thead>`

                if (result.data) {
                    progress += `
                    <tr>
                        <td colspan="3">
                        <img src="../img/illustrations/page-misc-error-light.png"
                            width="300" class="img-fluid mx-auto d-block">
                        </td>
                    </tr>`

                } else {

                    result.data.forEach(function (data) {
                        progress += `
                        <tr>
                            <td>${data.date_convert}</td>
                            <td>${data.title}</td>
                            <td>${data.content}</td>
                        </tr>`
                    })

                }

                progress += `</table></div>`

                $('#modal-target').modal('show')
                document.querySelector('.modal-body').innerHTML = progress
            }
        })
    })


    // $(document).on('click', '#progress-submit', function () {
    //     alert("Hai")
    // });

    $('[data-bs-toggle="tooltip"]').tooltip({
        "html": true,
    })

</script>
