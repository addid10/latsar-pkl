@extends('layouts.base')

@section('title', 'Edit Anggota PKL | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">PKL /</span> Anggota PKL / Edit
    </h4>
    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif

    <div class="row">
        <div class="col-xxl">
            <div class="card mb-4">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">Edit Anggota PKL</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('pendaftaran-pkl.update', $member->id) }}"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">Pilih Anggota</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class='bx bx-user'></i></span>
                                <select class="form-select select2 non-pkl-student" name="student_id"
                                    data-placeholder="Pilih Anggota" required>
                                    <option value=""></option>
                                    @foreach ($nonPklStudents as $student)
                                    <option value="{{ $student->id }}" {{ $member->student_id === $student->id ? 'selected' : ''}}>{{ $student->nim }} | {{ $student->user->full_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn rounded-pill btn-primary mt-2"
                                onclick="return confirm('Apakah anda yakin ingin menyimpannya?')">
                                <i class='tf-icons bx bxs-save'></i>&nbsp; Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('css')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
<link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
<link rel="stylesheet" href="{{ asset('css/custom.css') }}" />
@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    function nonPklStudentFormat(data) {
        let r = data.text.split('| ')
        if (!data.id) {
            return $(`<div class="row">
                <div class="col-md-3 col-lg-3 text-weight-bold">NIM</div>
                <div class="col-md-3 col-lg-3 text-weight-bold">Nama</div>
            </div>`)
        }

        return $(
            `<div class="row">
                <div class="col-md-3 col-lg-3">${r[0]}</div>
                <div class="col-md-3 col-lg-3">${r[1]}</div>
            </div>`
        )
    }

    $('.select2.non-pkl-student').select2({
        theme: 'bootstrap-5',
        templateResult: nonPklStudentFormat,
    })

</script>
@endsection
