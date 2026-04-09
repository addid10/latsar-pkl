@extends('layouts.base')

@section('title', 'Pengajuan Judul | Pra-Proposal | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Tugas Akhir /</span> Pra-Proposal</h4>

    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif
    <div class="row">
        @if(Auth::user()->student->is_finished_ta === 1)
        <div class="d-flex justify-content-center">
            <div class="misc-wrapper">
                <h4 class="mb-2 mx-2 text-center">Telah Melaksanakan Tugas Akhir</h4>
                <p class="mb-4 mx-2 text-center">Kerja bagus! 😊</p>
                <div class="mt-4">
                    <img src="{{ asset('img/illustrations/progress.png') }}" width="500"
                        class="img-fluid mx-auto d-block">
                </div>
            </div>
        </div>
        @else

            @if(! empty(Auth::user()->student->ta))

                {{-- Check if status TA is pra-proposal --}}
                @if(Auth::user()->student->ta->isPraProposal())
                <div class="d-flex justify-content-center">
                    <div class="misc-wrapper">

                        {{-- Check pra-proposal has been approved by supervisors --}}
                        @if(empty(Auth::user()->student->ta->hasApprovedSupervisors()))
                        <h4 class="mb-2 mx-2 text-center">Menunggu Persetujuan 😖</h4>
                        <p class="mb-2 mx-2 text-center">Pada tahap selanjutnya, silahkan <b>menghubungi calon dosen pembimbing</b> untuk meminta persetujuan.</p>

                        <div class="d-flex justify-content-center mb-3">
                            @if(! Auth::user()->student->ta->hasApprovedSupervisor())
                            <form action="{{ route('pengajuan-judul.destroy', $praProposal->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Apakah anda yakin ingin membatalkan pengajuan? Membatalkan artinya menghapus.')">
                                    <span class="tf-icons bx bx-x"></span>&nbsp; Batalkan Pengajuan
                                </button>
                            </form>
                            @endif
                        </div>

                        @else
                        <h4 class="mb-2 mx-2 text-center">Telah Disetujui!</h4>
                        <p class="mb-2 mx-2 text-center">Pada tahap selanjutnya, silahkan <b>melanjutkan ke Proposal dengan menekan tombol</b> yang ada di bawah. Anda resmi memasukin fase Proposal. 👌</p>
                        <div class="d-flex justify-content-center mb-3">
                            <form action="{{ route('tugas-akhir.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="ta_id" value="{{ $praProposal->id }}">
                                <button type="submit" class="btn btn-success"
                                onclick="return confirm('Apakah anda yakin?')">
                                <span class="tf-icons bx bx-log-in"></span>&nbsp; Lanjutkan ke Proposal</button>
                            </form>
                        </div>
                        @endif

                        <div class="d-flex justify-content-center">
                            <div class="card">
                                <div class="card-header">
                                    <div class="table-responsive text-nowrap m-1">
                                        <table class="table table-borderless small">
                                            <thead>
                                                <tr class="text-nowrap">
                                                    <th>Dosen Pembimbing</th>
                                                    <th>Role</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($praProposal->supervisors as $supervisor)
                                                <tr>
                                                    <td>{{ $supervisor->lecturer->user->full_name }}</td>
                                                    <td>{{ $supervisor->role == 1 ? "Pembimbing Utama" : "Pembimbing Pendamping" }}</td>
                                                    <td>
                                                        @if (is_null($supervisor->is_approved))
                                                        <span class="badge rounded-pill bg-warning">Menunggu</span>
                                                        @elseif ($supervisor->is_approved === 1)
                                                        <span class="badge rounded-pill bg-success">Disetujui</span>
                                                        @elseif ($supervisor->is_approved === 0)
                                                        <span class="badge rounded-pill bg-danger">Ditolak</span>
                                                        @endif
                                                    </td>
                                                    @if ($supervisor->is_approved === 0)
                                                    <td>
                                                            <a href="{{ route('pembimbing.edit', $supervisor->id) }}"
                                                                data-bs-toggle="tooltip" data-bs-offset="0,4"
                                                                data-bs-placement="right" data-bs-html="true" title="Edit"
                                                                target="_blank" class="btn btn-icon btn-warning">
                                                                <i class='tf-icons bx bx-edit-alt'></i>
                                                            </a>
                                                    </td>
                                                    @endif
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <img src="{{ asset('img/illustrations/girl-doing-yoga-light.png') }}" alt="girl-doing-yoga-light"
                                width="400" class="img-fluid mx-auto d-block">
                        </div>
                    </div>
                </div>
                @else
                <div class="d-flex justify-content-center">
                    <div class="misc-wrapper">
                        <h4 class="mb-2 mx-2 text-center">Telah Melaksanakan Pra-Proposal!</h4>
                        <p class="mb-2 mx-2 text-center">Silahkan menuju ke <b>Halaman {{ auth()->user()->student->ta->status->name }}</b> untuk melaksanakan tahap berikutnya. 👌</p>
                        <div class="d-flex justify-content-center mb-3">
                            <a href="{{ route('tugas-akhir.index') }}" class="btn btn-primary">
                                <span class="tf-icons bx bx-log-in"></span>&nbsp; Halaman {{ auth()->user()->student->ta->status->name }}
                            </a>
                        </div>
                        <div class="mt-4">
                            <img src="{{ asset('img/illustrations/progress.png') }}"
                                width="400" class="img-fluid mx-auto d-block">
                        </div>
                    </div>
                </div>
                @endif

            @else
            <div class="col-md-12">
                <div class="card mb-4">
                    <h6 class="card-header">Pengajuan Judul </h6>
                    <div class="card-body">
                        <small class="text-danger fst-italic">* required</small>
                        <form action="{{ route('pengajuan-judul.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Judul*</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class="bx bx-edit-alt"></i></span>
                                    <input class="form-control" name="title" required>
                                </div>
                                <div class="form-text">
                                    Pastikan tidak ada penulisan yang salah.
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Abstrak</label>
                                <div class="input-group input-group-merge">
                                    <textarea rows="3" class="form-control" name="description"></textarea>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Pembimbing Utama*</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class='bx bx-user'></i></span>
                                    <select class="form-select select2" data-placeholder="Pilih Pembimbing Utama" required
                                        name="supervisors[]">
                                        <option></option>
                                        @foreach ($mainSupervisors as $mainSupervisor)
                                        <option value="{{ $mainSupervisor->id }}">{{ $mainSupervisor->user->full_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-text">
                                    Wajib memiliki pembimbing dengan bidang keahlian yang sesuai.
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Pembimbing Pendamping</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class='bx bx-user'></i></span>
                                    <select class="form-select select2" data-placeholder="Pilih Pembimbing Pendamping"
                                        name="supervisors[]">
                                        <option></option>
                                        @foreach ($secondarySupervisors as $secondarySupervisor)
                                        <option value="{{ $secondarySupervisor->id }}">{{ $secondarySupervisor->user->full_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label class="form-label">Topik Penelitian</label>
                                <div class="input-group input-group-merge">
                                    <select class="form-select select2" data-placeholder="Pilih Topik Penelitian"
                                        name="areas[]" multiple>
                                        <option></option>
                                        @foreach ($areas as $area)
                                        <option value="{{ $area->id }}">{{ $area->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label class="form-label">Berkas Pendukung</label>
                                <div class="input-group">
                                    <input type="file" class="form-control" name="file" accept=".doc,.docx,.pdf"/>
                                </div>
                                <div class="form-text">
                                    Maks. 5 MB | Format: .doc, .docx, .pdf
                                </div>
                            </div>
                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn rounded-pill btn-primary mt-2"
                                    onclick="return confirm('Apakah anda yakin ingin mengajukannya?')">
                                    <i class='tf-icons bx bxs-save'></i>&nbsp; Simpan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endif
        @endif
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
    $('.select2').select2({
        theme: 'bootstrap-5'
    })

</script>
@endsection
