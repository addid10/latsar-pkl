<?php

use App\Http\Controllers\AcademicYearController;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LecturerController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ResetPasswordController;
use App\Http\Controllers\RoleUserController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentImportController;
use App\Http\Controllers\Certification\CertificationAgreementController;
use App\Http\Controllers\Certification\CertificationController;
use App\Http\Controllers\Certification\CertificationRegistrationController;
use App\Http\Controllers\Certification\CertificationStudentController;
use App\Http\Controllers\Certification\FinishScheduleController as CertificationFinishScheduleController;
use App\Http\Controllers\Certification\ScheduleController as CertificationScheduleController;
use App\Http\Controllers\Certification\TypeController as CertificationTypeController;
use App\Http\Controllers\Certification\DashboardController as CertificationDashboardController;
use App\Http\Controllers\Pkl\AssessmentController as PklAssessmentController;
use App\Http\Controllers\Pkl\DashboardController as PklDashboardController;
use App\Http\Controllers\Pkl\ExaminerController as PklExaminerController;
use App\Http\Controllers\Pkl\MemberAgreementController;
use App\Http\Controllers\Pkl\MemberAssessmentController;
use App\Http\Controllers\Pkl\MemberController;
use App\Http\Controllers\Pkl\NewsReportController as PklNewsReportController;
use App\Http\Controllers\Pkl\PklController;
use App\Http\Controllers\Pkl\PklAgreementController;
use App\Http\Controllers\Pkl\PklMbkmController;
use App\Http\Controllers\Pkl\PklMbkmSubmissionController;
use App\Http\Controllers\Pkl\PklProcessController;
use App\Http\Controllers\Pkl\PklSubmissionController;
use App\Http\Controllers\Pkl\PklSupervisionController;
use App\Http\Controllers\Pkl\ProgressController as PklProgressController;
use App\Http\Controllers\Pkl\RevisionController as PklRevisionController;
use App\Http\Controllers\Pkl\SeminarCertificateController as PklSeminarCertificateController;
use App\Http\Controllers\Pkl\SeminarController as PklSeminarController;
use App\Http\Controllers\Pkl\SeminarResultController as PklSeminarResultController;
use App\Http\Controllers\Pkl\SeminarScheduleController as PklSeminarScheduleController;
use App\Http\Controllers\Pkl\SeminarSubmissionController as PklSeminarSubmissionController;
use App\Http\Controllers\Pkl\SkPklController;
use App\Http\Controllers\Pkl\SupervisorController as PklSupervisorController;
use App\Http\Controllers\Pkl\WatcherController as PklWatcherController;
use App\Http\Controllers\Pkl\WatcherPresenceController as PklWatcherPresenceController;
use App\Http\Controllers\Ta\AssessmentController;
use App\Http\Controllers\Ta\CanSeminarController;
use App\Http\Controllers\Ta\ExaminerController;
use App\Http\Controllers\Ta\DashboardController as TaDashboardController;
use App\Http\Controllers\Ta\NewsReportController;
use App\Http\Controllers\Ta\PraProposalAgreementController;
use App\Http\Controllers\Ta\PraProposalController;
use App\Http\Controllers\Ta\PraProposalDataController;
use App\Http\Controllers\Ta\ProgressController;
use App\Http\Controllers\Ta\RevisionController;
use App\Http\Controllers\Ta\SeminarController;
use App\Http\Controllers\Ta\SeminarCertificateController;
use App\Http\Controllers\Ta\SeminarResultController;
use App\Http\Controllers\Ta\SeminarScheduleController;
use App\Http\Controllers\Ta\SeminarScheduleAgreementController;
use App\Http\Controllers\Ta\SeminarSubmissionController;
use App\Http\Controllers\Ta\SupervisorController;
use App\Http\Controllers\Ta\TaController;
use App\Http\Controllers\Ta\TaArchiveController;
use App\Http\Controllers\Ta\TaProcessController;
use App\Http\Controllers\Ta\TaStudentController;
use App\Http\Controllers\Ta\TaSupervisionController;
use App\Http\Controllers\Ta\WatcherController;
use App\Http\Controllers\Ta\WatcherPresenceController;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/tes', function () {
    return view('pkl.sks.sk-show');
})->middleware(['auth']);


Route::resource('home', HomeController::class)->middleware(['auth']);

Route::resource('notifikasi', NotificationController::class)->middleware(['auth']);
Route::resource('ta/notifikasi', NotificationController::class, ['as' => 'ta'])->middleware(['auth']);
Route::resource('pkl/notifikasi', NotificationController::class, ['as' => 'pkl'])->middleware(['auth']);
Route::resource('sertifikasi/notifikasi', NotificationController::class, ['as' => 'sertifikasi'])->middleware(['auth']);
Route::resource('ta/dashboard', TaDashboardController::class, ['as' => 'ta'])->middleware(['auth']);
Route::resource('pkl/dashboard', PklDashboardController::class, ['as' => 'pkl'])->middleware(['auth']);
Route::resource('sertifikasi/dashboard', CertificationDashboardController::class, ['as' => 'sertifikasi'])->middleware(['auth']);

Route::group(['prefix' => 'data', 'middleware' => ['auth', 'can:isAdmin']], function(){
    Route::get('/', function () { return redirect()->route('data.dashboard.index'); });
    Route::resource('dashboard', TaDashboardController::class, ['as' => 'data']);
    Route::resource('mahasiswa', StudentController::class);
    Route::resource('mahasiswa-import', StudentImportController::class);
    Route::resource('jadwal-kerja', ScheduleController::class);
    Route::resource('tahun-akademik', AcademicYearController::class);
    Route::resource('reset-password', ResetPasswordController::class);
    Route::resource('bidang-keahlian', AreaController::class);
    Route::resource('dosen', LecturerController::class);
    Route::resource('user', UserController::class);

    Route::get('user/peran/{user}', function (User $user) {
        return $user->selectedRoles();
    });

    Route::resource('peran-user', RoleUserController::class);
});

Route::group(['prefix' => 'ta', 'middleware' => ['auth', 'can:isTAUser']], function(){
    Route::resource('pembimbing', SupervisorController::class);
    Route::resource('tugas-akhir/progress', ProgressController::class);
    Route::get('tugas-akhir/{id}/progress/create', [ProgressController::class, 'create'])->name('progress.create');
});

Route::group(['prefix' => 'ta', 'middleware' => ['auth', 'can:isStudent']], function(){
    Route::get('/', function () { return redirect()->route('ta.dashboard.index'); });
    Route::resource('pengajuan-judul', PraProposalController::class);
    Route::resource('tugas-akhir', TaProcessController::class);
    Route::resource('seminar-sidang', SeminarSubmissionController::class);
});

Route::group(['prefix' => 'ta', 'middleware' => ['auth', 'can:isCoordinatorTA']], function(){
    Route::get('/', function () { return redirect()->route('ta.dashboard.index'); });
    Route::resource('data/pra-proposal', PraProposalDataController::class, ['as' => 'data']);
    Route::resource('data/tugas-akhir', TaController::class, ['as' => 'data']);
    Route::resource('data/syarat-seminar', CanSeminarController::class, ['as' => 'data']);
    Route::resource('data/jadwal-seminar', SeminarController::class, ['as' => 'data']);
    Route::resource('data/penguji', ExaminerController::class, ['as' => 'data']);
    Route::resource('data/hasil-seminar', SeminarResultController::class, ['as' => 'data']);
    Route::get('data/penjadwalan-seminar', [SeminarController::class, 'submitted'])->name('data.penjadwalan-seminar.submitted');
    Route::post('data/penjadwalan-seminar', [SeminarController::class, 'store'])->name('data.penjadwalan-seminar.store');
    Route::get('data/penjadwalan-seminar/{logId}/create', [SeminarController::class, 'create'])->name('data.penjadwalan-seminar.create');

    Route::get('data/revisi/{seminarId}', [RevisionController::class, 'index'])->name('data.revisi.index');

    Route::get('data/berita-acara/{seminarId}', [NewsReportController::class, 'index'])->name('data.berita-acara.index');
    Route::get('data/berita-acara/{seminarId}/download', [NewsReportController::class, 'show'])->name('data.berita-acara.show');
    Route::get('data/berita-acara/{newsReportId}/edit', [NewsReportController::class, 'edit'])->name('data.berita-acara.edit');
    Route::get('data/berita-acara/{newsReportId}/hasil/edit', [NewsReportController::class, 'editResult'])->name('data.berita-acara.hasil.edit');
    Route::put('data/berita-acara/{newsReportId}/hasil/update', [NewsReportController::class, 'updateResult'])->name('data.berita-acara.hasil.update');
    Route::put('data/berita-acara/{newsReportId}', [NewsReportController::class, 'update'])->name('data.berita-acara.update');

    Route::put('data/penguji/{penguji}/modify', [ExaminerController::class, 'modify'])->name('data.penguji.modify');
    Route::get('data/penguji/{logId}/settings', [ExaminerController::class, 'create'])->name('data.penguji.settings');

    Route::resource('rekapitulasi/tugas-akhir', TaArchiveController::class, ['as' => 'rekapitulasi']);
});

Route::group(['prefix' => 'ta', 'middleware' => ['auth', 'can:isLecturer']], function(){
    Route::resource('persetujuan-bimbingan', PraProposalAgreementController::class);
    Route::resource('bimbingan', TaSupervisionController::class);
    Route::resource('penjadwalan-seminar', SeminarScheduleController::class);
    Route::resource('persetujuan-jadwal-seminar', SeminarScheduleAgreementController::class);
    Route::resource('penilaian', AssessmentController::class);
    Route::get('penilaian/{examinerId}/create', [AssessmentController::class, 'create'])->name('penilaian.create');
    Route::get('penjadwalan-seminar/{logId}/create', [SeminarScheduleController::class, 'create'])->name('penjadwalan-seminar.create');
    Route::get('jadwal-seminar', [SeminarController::class, 'index'])->name('jadwal-seminar.index');
});

Route::group(['prefix' => 'ta', 'middleware' => ['auth', 'can:isAdminTA']], function(){
});

Route::get('nonton/', function () {
    return view('watches.dashboards.dashboard');
})->name('nonton.index');

Route::resource('nonton/ta/seminar', WatcherController::class, ['as' => 'nonton'])->middleware(['auth', 'can:isStudent']);
Route::resource('nonton/ta/sertifikat-seminar', SeminarCertificateController::class, ['as' => 'nonton'])->middleware(['auth', 'can:isStudent']);
Route::resource('nonton/ta/presensi-seminar', WatcherPresenceController::class, ['as' => 'nonton'])->middleware(['auth', 'can:isCoordinatorTA']);

Route::resource('nonton/pkl/seminar-pkl', PklWatcherController::class, ['as' => 'nonton'])->middleware(['auth', 'can:isStudent']);
Route::resource('nonton/pkl/sertifikat-seminar-pkl', PklSeminarCertificateController::class, ['as' => 'nonton'])->middleware(['auth', 'can:isStudent']);
Route::resource('nonton/pkl/presensi-seminar-pkl', PklWatcherPresenceController::class, ['as' => 'nonton'])->middleware(['auth', 'can:isCoordinatorPKL']);
Route::get('pkl/progress-bimbingan-pkl/{id}', [PklProgressController::class, 'show'])->name('progress-bimbingan-pkl.show');

Route::group(['prefix' => 'pkl', 'middleware' => ['auth', 'can:isStudent']], function(){
    Route::get('/', function () { return redirect()->route('pkl.dashboard.index'); });
    Route::resource('pendaftaran-pkl', PklSubmissionController::class);
    Route::resource('pendaftaran-pkl-mbkm', PklMbkmSubmissionController::class);
    Route::resource('persetujuan-anggota', MemberAgreementController::class);
    Route::resource('pengerjaan-pkl', PklProcessController::class);
    Route::resource('progress-pkl', PklProgressController::class);
    Route::resource('seminar-pkl', PklSeminarSubmissionController::class);
    Route::get('{id}/progress-pkl/create', [PklProgressController::class, 'create'])->name('pkl.progress.create');
});

Route::group(['prefix' => 'pkl'], function(){
    Route::get('berita-acara-pkl/{id}', [PklNewsReportController::class, 'show'])->name('berita-acara-pkl.show');
});

Route::group(['prefix' => 'pkl', 'middleware' => ['auth', 'can:isCoordinatorPKL']], function(){
    Route::resource('persetujuan-pkl', PklAgreementController::class);
    Route::resource('anggota-pkl', MemberController::class);
    Route::resource('pembimbing-pkl', PklSupervisorController::class);
    Route::resource('jadwal-seminar-pkl', PklSeminarController::class);
    Route::resource('penguji-pkl', PklExaminerController::class);
    Route::get('{id}/penguji-pkl/create', [PklExaminerController::class, 'create']);
    Route::get('jadwal-seminar-pkl/{id}/create', [PklSeminarController::class, 'create']);
    Route::resource('revisi-pkl', PklRevisionController::class);
    Route::resource('penilaian-anggota-pkl', MemberAssessmentController::class);
    Route::resource('hasil-seminar-pkl', PklSeminarResultController::class);

    Route::get('berita-acara-pkl', [PklNewsReportController::class, 'index'])->name('berita-acara-pkl.index');
});

Route::group(['prefix' => 'pkl', 'middleware' => ['auth', 'can:isLecturer']], function(){
    Route::resource('bimbingan-pkl', PklSupervisionController::class);
    Route::resource('penjadwalan-seminar-pkl', PklSeminarScheduleController::class);
    Route::resource('penilaian-pkl', PklAssessmentController::class);
    Route::get('penjadwalan-seminar-pkl/{id}/create', [PklSeminarScheduleController::class, 'create'])->name('penjadwalan-seminar.create');
    Route::get('penilaian-pkl/{examinerId}/create', [PklAssessmentController::class, 'create'])->name('penilaian-pkl.create');
});

Route::group(['prefix' => 'pkl', 'middleware' => ['auth', 'can:isAdminPKL']], function(){
    Route::resource('pkl', PklController::class);
    Route::resource('pkl-mbkm', PklMbkmController::class);
    Route::resource('sk-pkl', SkPklController::class);
});

Route::group(['prefix' => 'sertifikasi', 'middleware' => ['auth', 'can:isStudent']], function(){
    Route::resource('daftar-sertifikasi', CertificationRegistrationController::class);
    Route::resource('sertifikasi-saya', CertificationStudentController::class);
});

Route::group(['prefix' => 'sertifikasi', 'middleware' => ['auth', 'can:isAdmin']], function(){
    Route::resource('jenis-sertifikasi', CertificationTypeController::class);
    Route::resource('sertifikasi', CertificationController::class);
    Route::resource('jadwal-sertifikasi', CertificationScheduleController::class);
    Route::resource('persetujuan-sertifikasi', CertificationAgreementController::class);
    Route::resource('sertifikasi-selesai', CertificationFinishScheduleController::class);
});

require __DIR__.'/auth.php';
