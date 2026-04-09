<?php

namespace App\Http\Controllers\Ta;

use App\Helpers\UploadHelper;
use App\Mail\PraProposalSubmitted;
use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Area;
use App\Models\Lecturer;
use App\Models\Notification;
use App\Models\NotificationUser;
use App\Models\Ta\Document;
use App\Models\Ta\Log;
use App\Models\Ta\Status;
use App\Models\Ta\Supervisor;
use App\Models\Ta\Ta;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Lang;
use Mail;

class PraProposalController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $areas = Area::get();
        $mainSupervisors = Lecturer::with('user')->whereHas('user', function ($query) {
            $query->where('is_activated', 1);
        })->get()
        // ->where('number_of_main_supervised_students', '<=', 8)
        ->values();

        $secondarySupervisors = Lecturer::with('user')->whereHas('user', function ($query) {
            $query->where('is_activated', 1);
        })->get()
        // ->where('number_of_secondary_supervised_students', '<=', 8)
        ->values();

        $praProposal = '';
        $studentId = Auth::user()->student->id;
        if (Auth::user()->student->ta) $praProposal = Ta::with('supervisors.lecturer.user')->where('student_id', $studentId)->where('is_failed', 0)->first();

        return view('ta.pra-proposals.pra-proposal', compact('areas', 'mainSupervisors', 'secondarySupervisors', 'praProposal'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
        try {
            DB::beginTransaction();

            $checkTa = Ta::where('is_failed', 0)->where('student_id', Auth::user()->student->id)->exists();

            if($checkTa) {
                return redirect()->route('pengajuan-judul.index')
                    ->with(['message' => "Sudah mengajukan TA.", 'status' => 'failed']);
            }

            $praProposal = Ta::create([
                'title' => $request->get('title'),
                'description' => $request->get('description'),
                'academic_year_id' => AcademicYear::getActiveAcademicYear(),
                'start_date' => date('Y-m-d'),
                'student_id' => Auth::user()->student->id,
                'ta_status_id' => Status::getStatusId('Pra Proposal'),
            ]);

            $praProposal->areas()->attach($request->get('areas'));

            $log = Log::create([
                'ta_status_id' => Status::getStatusId('Pra Proposal'),
                'ta_id' => $praProposal->id
            ]);

            if ($request->hasFile('file')) {
                $uploadHelper = new UploadHelper;
                $fileName = $uploadHelper->uploadFile($request->file('file'), 'PRA-PROPOSAL',
                    'file/' . Auth::user()->name);

                Document::create([
                    'ta_log_id' => $log->id,
                    'name' => $fileName
                ]);
            }

            // Notification
            $notification = Notification::create([
                'title' => 'Pengajuan Pra-Proposal',
                'content' => Auth::user()->full_name . ' memilih anda sebagai pembimbing. Perlu persetujuan Anda.',
                'date' => date('Y-m-d'),
                'url' => route('persetujuan-bimbingan.index'),
                'user_id' => Auth::user()->id
            ]);


            foreach ($request->get('supervisors') as $index => $supervisorId) {
                if (!empty($supervisorId)) {
                    Supervisor::create([
                        'role' => $index+1,
                        'ta_id' => $praProposal->id,
                        'lecturer_id' => $supervisorId,
                    ]);

                    $lecturer = Lecturer::findOrFail($supervisorId);

                    NotificationUser::create([
                        'notification_id' => $notification->id,
                        'user_id' => $lecturer->user_id,
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('pengajuan-judul.index')
                ->with(['message' => "Berhasil mengajukan judul penelitian. Silahkan hubungi calon dosen pembimbing.", 'status' => 'success']);
        } catch (Throwable $e) {
            DB::rollBack();
            return redirect()->back()->with(['message' => "Terjadi Kesalahan Dalam Sistem {$e->getMessage()}", 'status' => 'failed']);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $praProposal = Ta::with(['supervisors.lecturer', 'log.document'])->findOrFail($id);

            foreach ($praProposal->supervisors as $supervisor) {
                if($supervisor->is_approved == 1) return redirect()->route('pengajuan-judul.index')->with(['message' => "Gagal. Salah satu dosen telah setuju.", 'status' => 'failed']);
            }

            if (!empty($praProposal->log->document->name)) {
                $uploadHelper = new UploadHelper;
                $uploadHelper->deleteFile($praProposal->log->document->name);
            }

            $notification = Notification::create([
                'title' => 'Membatalkan Pengajuan',
                'content' => Auth::user()->full_name . ' membatalkan pengajuan pra-proposal.',
                'date' => date('Y-m-d'),
                'url' => route('persetujuan-bimbingan.index'),
                'user_id' => Auth::user()->id
            ]);

            foreach ($praProposal->supervisors as $supervisor) {
                NotificationUser::create([
                    'notification_id' => $notification->id,
                    'user_id' => $supervisor->lecturer->user_id,
                ]);
            }

            $praProposal->delete();

            DB::commit();
            return redirect()->route('pengajuan-judul.index')
                ->with(['message' => "Berhasil membatalkan pengajuan pra-proposal.", 'status' => 'success']);
        } catch (Throwable $e) {
            DB::rollBack();
            return redirect()->back()->with(['message' => "Terjadi Kesalahan Dalam Sistem {$e->getMessage()}", 'status' => 'failed']);
        }
    }
}
