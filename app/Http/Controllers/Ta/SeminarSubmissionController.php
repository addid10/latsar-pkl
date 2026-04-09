<?php

namespace App\Http\Controllers\Ta;

use App\Helpers\UploadHelper;
use App\Models\Lecturer;
use App\Models\Notification;
use App\Models\NotificationUser;
use App\Models\Ta\Document;
use App\Models\Ta\Log;
use App\Models\Ta\Ta;
use App\Models\Ta\Seminar;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Lang;

class SeminarSubmissionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $ta = Ta::with(['status', 'student', 'log.seminar.newsReport.revisions.examiner.lecturer.user'])
        ->where('student_id', Auth::user()->student->id)
        ->where('is_failed', 0)->first();

        return view('ta.ta-seminars.ta-seminar', compact('ta'));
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
        DB::beginTransaction();
        try {
            $log = Log::with('ta.supervisors.lecturer', 'status')->findOrFail($request->get('log_id'));

            if ($request->hasFile('file')) {
                $uploadHelper = new UploadHelper;
                $fileName = $uploadHelper->uploadFile($request->file('file'), $log->status->name,
                    'file/' . Auth::user()->name);

                Document::create([
                    'ta_log_id' => $log->id,
                    'name' => $fileName
                ]);
            }

            // Notification
            $notification = Notification::create([
                'title' => 'Pengajuan Seminar Proposal',
                'content' => Auth::user()->full_name . ' telah mengajukan seminar proposal. Silahkan untuk mengatur jadwal seminar.',
                'date' => date('Y-m-d'),
                'url' => route('penjadwalan-seminar.index'),
                'user_id' => Auth::user()->id
            ]);

            if ($log->ta->supervisors->isEmpty()) return redirect()->back()->with(['message' => "Belum menentukan pembimbing", 'status' => 'failed']);

            foreach ($log->ta->supervisors as $index => $supervisor) {
                NotificationUser::create([
                    'notification_id' => $notification->id,
                    'user_id' => $supervisor->lecturer->user_id,
                ]);
            }

            DB::commit();
            return redirect()->route('seminar-sidang.index')
                ->with(['message' => "Berhasil mengajukan seminar proposal. Silahkan hubungi dosen pembimbing.", 'status' => 'success']);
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
        //
    }
}
