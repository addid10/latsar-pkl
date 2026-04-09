<?php

namespace App\Http\Controllers\Ta;

use App\Models\Notification;
use App\Models\NotificationUser;
use App\Models\SeminarHour;
use App\Models\SeminarPlace;
use App\Models\User;
use App\Models\Ta\Log;
use App\Models\Ta\Ta;
use App\Models\Ta\Seminar;
use App\Models\Ta\SeminarStatus;
use App\Models\Ta\Status;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Lang;

class SeminarController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $seminars = Seminar::with(['log' => function ($query){ $query->with(['ta.student.user', 'status']); },
        'seminarPlace', 'seminarHour'])
        ->where('is_finished', 0)
        ->where('ta_seminar_status_id', SeminarStatus::getStatusId('Terjadwal'))
        ->get();

        return $request->ajax() ? response()->json(['data' => $seminars]) : view('ta.data-seminars.data-seminar');
    }

    /**
     * Display a listing of the final project that have been submitted to seminar
     *
     * @return \Illuminate\Http\Response
     */
    public function submitted(Request $request)
    {
        $tas = Ta::with(['log', 'student.user', 'status'])
        ->whereDoesntHave('log.seminar')
        ->whereHas('log.document')
        ->whereIn('ta_status_id', Status::getStatusIds(['Proposal', 'Tugas Akhir']))
        ->where('is_failed', 0)
        ->get()
        ->whereNotNull('ta.log.document')->values();

        return $request->ajax() ? response()->json(['data' => $tas]) : view('ta.data-submitted-seminars.data-submitted-seminar');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($logId)
    {
        $log = Log::with(['status', 'ta.student.user'])->findOrFail($logId);

        $type = 'seminar';
        if ($log->status->name === "Tugas Akhir") $type = 'sidang';

        $seminarHours = SeminarHour::where('type', $type)->get();
        $seminarPlaces = SeminarPlace::get();
        return view('ta.data-submitted-seminars.data-submitted-seminar-create', compact('log', 'seminarHours', 'seminarPlaces'));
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
            $seminarExists = Seminar::where('is_finished', 0)
            ->where('seminar_place_id', $request->get('seminar_place_id'))
            ->where('seminar_hour_id', $request->get('seminar_hour_id'))
            ->where('date', $request->get('date'))
            ->exists();

            if($seminarExists) return redirect()->route('data.penjadwalan-seminar.create', $request->get('ta_log_id'))->with(['message' => "Jadwal Sudah Ada.", 'status' => 'failed']);

            $title = 'Seminar Proposal';
            if($request->get('status') == 'Tugas Akhir') $title = 'Sidang Tugas Akhir';

            $seminarStatus = 'Terjadwal';
            $request->merge(['ta_seminar_status_id' => SeminarStatus::getStatusId($seminarStatus)]);

            $seminar = Seminar::create($request->all());

            NewsReport::create([
                'ta_seminar_id' => $seminar->id
            ]);

            $log = Log::with(['ta' => function ($query) {
                $query->with(['supervisors', 'student']);
            }])->findOrFail($request->get('ta_log_id'));

            $notification = Notification::create([
                'title' => 'Jadwal ' . $title,
                'content' => Auth::user()->full_name . ' telah menentukan jadwal. Silahkan untuk memeriksanya kembali.',
                'date' => date('Y-m-d'),
                'url' => route('penjadwalan-seminar.index'),
                'user_id' => Auth::user()->id
            ]);
            foreach ($log->ta->supervisors as $supervisor) {
                NotificationUser::create([
                    'notification_id' => $notification->id,
                    'user_id' => $supervisor->lecturer->user_id,
                ]);
            }

            // Student Notification
            $studentNotification = Notification::create([
                'title' => 'Jadwal ' . $title,
                'content' => Auth::user()->full_name . ' telah memperbaharui jadwal. Silahkan untuk memeriksanya kembali.',
                'date' => date('Y-m-d'),
                'url' => route('seminar-sidang.index'),
                'user_id' => Auth::user()->id
            ]);
            NotificationUser::create([
                'notification_id' => $studentNotification->id,
                'user_id' => $log->ta->student->user_id,
            ]);


            DB::commit();
            return redirect()->route('data.jadwal-seminar.index')
                ->with(['message' => "Berhasil mengatur jadwal.", 'status' => 'success']);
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
        $seminar = Seminar::with('seminarPlace', 'seminarHour')->findOrFail($id);
        return response()->json(['data' => $seminar]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $seminar = Seminar::with(['log.status'])->findOrFail($id);

        $type = 'seminar';
        if ($seminar->log->status->name === "Tugas Akhir") $type = 'sidang';

        $seminarHours = SeminarHour::where('type', $type)->get();
        $seminarPlaces = SeminarPlace::get();
        return view('ta.data-seminars.data-seminar-edit', compact('seminar', 'seminarHours', 'seminarPlaces'));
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
            $seminarExists = Seminar::where('is_finished', 0)
            ->where('id', '!=', $id)
            ->where('seminar_place_id', $request->get('seminar_place_id'))
            ->where('seminar_hour_id', $request->get('seminar_hour_id'))
            ->where('date', $request->get('date'))
            ->exists();

            if($seminarExists) return redirect()->back()->with(['message' => "Jadwal Sudah Ada.", 'status' => 'failed']);

            $seminar = Seminar::with('log.ta.student')->findOrFail($id);

            $title = 'Seminar Proposal';
            if($seminar->log->status->name == 'Tugas Akhir') $title = 'Sidang Tugas Akhir';

            // $seminarStatus = 'Terjadwal';
            // $request->merge(['ta_seminar_status_id' => SeminarStatus::getStatusId($seminarStatus)]);

            // Supervisor Notification
            $notification = Notification::create([
                'title' => 'Jadwal ' . $title,
                'content' => Auth::user()->full_name . ' telah memperbaharui jadwal. Silahkan untuk memeriksanya kembali.',
                'date' => date('Y-m-d'),
                'url' => route('penjadwalan-seminar.index'),
                'user_id' => Auth::user()->id
            ]);

            foreach ($seminar->log->ta->supervisors as $supervisor) {
                NotificationUser::create([
                    'notification_id' => $notification->id,
                    'user_id' => $supervisor->lecturer->user_id,
                ]);
            }

            // Student Notification
            $studentNotification = Notification::create([
                'title' => 'Jadwal ' . $title,
                'content' => Auth::user()->full_name . ' telah memperbaharui jadwal. Silahkan untuk memeriksanya kembali.',
                'date' => date('Y-m-d'),
                'url' => route('seminar-sidang.index'),
                'user_id' => Auth::user()->id
            ]);
            NotificationUser::create([
                'notification_id' => $studentNotification->id,
                'user_id' => $seminar->log->ta->student->user_id,
            ]);

            $seminar->update($request->all());

            DB::commit();
            return redirect()->route('data.jadwal-seminar.index')
                ->with(['message' => "Berhasil memperbaharui jadwal.", 'status' => 'success']);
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
        $seminar = Seminar::with('log.status')->findOrFail($id);
        $notificationRoute = route('penjadwalan-seminar.index');

        $title = 'Seminar Proposal';
        if($seminar->log->status->name == 'Tugas Akhir') $title = 'Sidang Tugas Akhir';

        $notification = Notification::create([
            'title' => 'Jadwal ' . $title,
            'content' => Auth::user()->full_name . ' telah menghapus jadwal. Silahkan untuk memeriksanya kembali.',
            'date' => date('Y-m-d'),
            'url' => $notificationRoute,
            'user_id' => Auth::user()->id
        ]);

        foreach ($seminar->log->ta->supervisors as $supervisor) {
            NotificationUser::create([
                'notification_id' => $notification->id,
                'user_id' => $supervisor->lecturer->user_id,
            ]);
        }

        $seminar->delete();
    }
}
