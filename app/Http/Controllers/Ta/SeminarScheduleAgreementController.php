<?php

namespace App\Http\Controllers\Ta;

use App\Models\Notification;
use App\Models\NotificationUser;
use App\Models\User;
use App\Models\Ta\Log;
use App\Models\Ta\RejectFeedbackSeminar;
use App\Models\Ta\Seminar;
use App\Models\Ta\SeminarStatus;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SeminarScheduleAgreementController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
     * Store a newly created feedback seminar rejection.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            // Reject seminar schedule (secondary supervisor)
            $seminarStatus = 'Meminta Penjadwalan Ulang';
            $seminar = Seminar::findOrFail($request->get('ta_seminar_id'));

            $seminar->ta_seminar_status_id = SeminarStatus::getStatusId($seminarStatus);

            $title = 'Seminar Proposal';
            if($seminar->log->ta->status->name == 'Tugas Akhir') $title = 'Sidang Tugas Akhir';

            $notification = Notification::create([
                'title' => 'Penolakan Jadwal ' . $title,
                'content' => Auth::user()->full_name . ' meminta penjadwalan ulang. Silahkan untuk memeriksanya kembali.',
                'date' => date('Y-m-d'),
                'url' => route('penjadwalan-seminar.index'),
                'user_id' => Auth::user()->id
            ]);

            NotificationUser::create([
                'notification_id' => $notification->id,
                'user_id' => $seminar->log->ta->main_supervisor_user_id,
            ]);

            RejectFeedbackSeminar::create([
                'title' => 'Penolakan Jadwal',
                'content' => $request->get('feedback'),
                'ta_seminar_id' => $request->get('ta_seminar_id'),
                'lecturer_id' => $seminar->log->ta->main_supervisor_id
            ]);

            $seminar->save();

            DB::commit();
            return redirect()->route('penjadwalan-seminar.index')
                ->with(['message' => "Berhasil mengirimkan feedback.", 'status' => 'success']);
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
        DB::beginTransaction();
        try {
            // Reject seminar schedule (secondary supervisor)
            $seminarStatus = 'Terjadwal';
            $seminar = Seminar::with('log.ta.student')->findOrFail($id);

            $seminar->ta_seminar_status_id = SeminarStatus::getStatusId($seminarStatus);

            $title = 'Seminar Proposal';
            if($seminar->log->ta->status->name == 'Tugas Akhir') $title = 'Sidang Tugas Akhir';

            // Supervisor Notification
            $supervisorNotification = Notification::create([
                'title' => 'Jadwal ' . $title,
                'content' => Auth::user()->full_name . ' telah menyetujui jadwal.',
                'date' => date('Y-m-d'),
                'url' => route('penjadwalan-seminar.index'),
                'user_id' => Auth::user()->id
            ]);
            NotificationUser::create([
                'notification_id' => $supervisorNotification->id,
                'user_id' => $seminar->log->ta->main_supervisor_user_id,
            ]);

            // Coordinator Notification
            $coordinatorNotification = Notification::create([
                'title' => 'Jadwal ' . $title,
                'content' => Auth::user()->full_name . ' telah menentukan jadwal. Silahkan untuk memeriksanya.',
                'date' => date('Y-m-d'),
                'url' => route('data.jadwal-seminar.index'),
                'user_id' => Auth::user()->id
            ]);
            foreach (User::getAdminTa() as $admin) {
                NotificationUser::create([
                    'notification_id' => $coordinatorNotification->id,
                    'user_id' => $admin,
                ]);
            }

            // Student Notification
            $studentNotification = Notification::create([
                'title' => 'Jadwal ' . $title,
                'content' => Auth::user()->full_name . ' telah menentukan jadwal. Silahkan untuk memeriksanya.',
                'date' => date('Y-m-d'),
                'url' => route('seminar-sidang.index'),
                'user_id' => Auth::user()->id
            ]);
            NotificationUser::create([
                'notification_id' => $studentNotification->id,
                'user_id' => $seminar->log->ta->student->user_id,
            ]);

            $seminar->save();

            DB::commit();
            return redirect()->route('penjadwalan-seminar.index')
                ->with(['message' => "Berhasil menyetujui jadwal.", 'status' => 'success']);
        } catch (Throwable $e) {
            DB::rollBack();
            return redirect()->back()->with(['message' => "Terjadi Kesalahan Dalam Sistem {$e->getMessage()}", 'status' => 'failed']);
        }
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
