<script>
    let memberCount = 1

    checkButtonState = () => {
        if (memberCount === 1) $(".reduce-member").prop("disabled", true)
        else $(".reduce-member").removeAttr('disabled')

        if (memberCount >= 3) $(".add-member").prop("disabled", true)
        else $(".add-member").removeAttr('disabled')
    }

    appendMemberTag = () => {
        memberCount++
        checkButtonState()

        const tag = `
            <div class="mb-3" id="container-member-${memberCount}">
                <label class="form-label">Anggota ke-${memberCount}</label>
                    <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class='bx bx-user'></i></span>
                    <select class="form-select select2 non-pkl-student" name="student_ids[]" data-placeholder="Pilih Anggota">
                        <option value=""></option>
                        @foreach ($nonPklStudents as $student)
                            <option value="{{ $student->id }}">{{ $student->nim }} | {{ $student->user->full_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>`

        if($('.input-pkl-member').append(tag)) {
            $('.select2.non-pkl-student').select2({
                theme: 'bootstrap-5',
                templateResult: nonPklStudentFormat,
            })
        }
    }

    $(document).on('click', '.add-member', function () {
            appendMemberTag()
    })

    $(document).on('click', '.reduce-member', function () {
        if (memberCount > 1) {
            $(`#container-member-${memberCount}`).remove()
            memberCount--
            checkButtonState()
        }
    })

    $(document).on('click', '.accepted', function () {
        let id = $(this).attr('id')
        Swal.fire({
            icon: 'warning',
            html: 'Anda <b>Yakin</b> dengan pilihannya?',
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
                    url: "persetujuan-anggota/" + id,
                    type: 'POST',
                    data: {
                        '_method': 'PUT'
                    },
                    success: function () {
                        Swal.fire({
                                icon: 'success',
                                title: 'Berhasil menyetujui',
                                showConfirmButton: false,
                                timer: 1500
                            })
                            .then(function () {
                                location.reload()
                            })
                    }
                });
            } else if (result.isDismissed) {
                Swal.fire({
                    icon: 'error',
                    html: '<b>Dibatalkan<b>',
                    showConfirmButton: false,
                    timer: 1000
                })
            }
        })
    })

    $(document).on('click', '.rejected', function () {
        let id = $(this).attr('id')
        Swal.fire({
            icon: 'warning',
            html: 'Anda <b>Yakin</b> dengan pilihannya?',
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
                    url: "persetujuan-anggota/" + id,
                    type: 'DELETE',
                    success: function () {
                        Swal.fire({
                                icon: 'success',
                                title: 'Berhasil menolak',
                                showConfirmButton: false,
                                timer: 1500
                            })
                            .then(function () {
                                location.reload()
                            })
                    }
                });
            } else if (result.isDismissed) {
                Swal.fire({
                    icon: 'error',
                    html: '<b>Dibatalkan<b>',
                    showConfirmButton: false,
                    timer: 1000
                })
            }
        })
    });

    $(document).on('change', '.path', function(){
        const path = this.options[this.selectedIndex].text;
        if (path === "MBKM") window.location.href = 'pendaftaran-pkl-mbkm';
    });
</script>
