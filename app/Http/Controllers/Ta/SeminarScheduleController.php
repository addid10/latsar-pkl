<?php

namespace App\Http\Controllers\Ta;

use App\Models\Lecturer;
use App\Models\Notification;
use App\Models\NotificationUser;
use App\Models\SeminarHour;
use App\Models\SeminarPlace;
use App\Models\User;
use App\Models\Ta\Log;
use App\Models\Ta\NewsReport;
use App\Models\Ta\Status;
use App\Models\Ta\Seminar;
use App\Models\Ta\SeminarStatus;
use App\Models\Ta\Supervisor;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class SeminarScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $supervisions = Supervisor::with(
            ['ta' => function($query) {
                $query->with(['student.user', 'status', 'log' => function ($query){
                    $query->with(['document', 'seminar' => function ($query) {
                        $query->with(['seminarHour', 'seminarPlace']);
                    }]);
                }]);
            }])
            ->whereHas('ta', function(Builder $query) {
                $query->whereIn('ta_status_id', Status::getStatusIds(['Proposal', 'Tugas Akhir']));
                $query->where('is_failed', 0);
        })
        ->where('lecturer_id', Auth::user()->lecturer->id)
        ->get()
        ->whereNotNull('ta.log.document')->values();

        return $request->ajax() ? response()->json(['data' => $supervisions]) : view('ta.seminar-schedules.seminar-schedule');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request, $logId)
    {
        $log = Log::with(['status', 'ta.student.user'])->findOrFail($logId);

        $type = 'seminar';
        if ($log->status->name === "Tugas Akhir") {
            $type = 'sidang';
        }

        $seminarHours = SeminarHour::where('type', $type)->get();
        $seminarPlaces = SeminarPlace::get();

        $schedules = Seminar::with(['log' => function ($query){ $query->with(['ta.student.user', 'status']); }])
        ->where('is_finished', 0)->get();

        return $request->ajax() ? response()->json(['data' => $schedules]) : view('ta.seminar-schedules.seminar-schedule-create', compact('log', 'seminarHours', 'seminarPlaces'));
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
            $scheduleExists = Seminar::where('is_finished', 0)
            ->where('seminar_place_id', $request->get('seminar_place_id'))
            ->where('seminar_hour_id', $request->get('seminar_hour_id'))
            ->where('date', $request->get('date'))
            ->exists();

            $scheduled = Seminar::where('ta_log_id', $request->get('ta_log_id'))->exists();

            if($scheduleExists) return redirect()->back()->with(['message' => "Jadwal Sudah Ada.", 'status' => 'failed']);
            if($scheduled) return redirect()->back()->with(['message' => "Telah terjadwal.", 'status' => 'failed']);

            $title = 'Seminar Proposal';
            if($request->get('status') == 'Tugas Akhir') $title = 'Sidang Tugas Akhir';

            $seminarStatus = 'Terjadwal';
            $seminarRoute = route('data.jadwal-seminar.index');

            if($request->get('supervisor_count') > 1) {
                $seminarStatus = 'Menunggu Persetujuan';
                $seminarRoute = route('penjadwalan-seminar.index');
            }

            $request->merge(['ta_seminar_status_id' => SeminarStatus::getStatusId($seminarStatus)]);

            $seminar = Seminar::create($request->all());

            NewsReport::create([
                'ta_seminar_id' => $seminar->id
            ]);

            $notification = Notification::create([
                'title' => 'Jadwal ' . $title,
                'content' => Auth::user()->full_name . ' telah menentukan jadwal. Silahkan untuk memeriksa dan memvalidasinya.',
                'date' => date('Y-m-d'),
                'url' => $seminarRoute,
                'user_id' => Auth::user()->id
            ]);

            if($request->get('supervisor_count') > 1) {
                $lecturer = Lecturer::findOrFail($request->get('secondary_supervisor_id'));

                NotificationUser::create([
                    'notification_id' => $notification->id,
                    'user_id' => $lecturer->user_id,
                ]);

            } else {
                foreach (User::getAdminTa() as $admin) {
                    NotificationUser::create([
                        'notification_id' => $notification->id,
                        'user_id' => $admin,
                    ]);
                }

                $studentNotification = Notification::create([
                    'title' => 'Jadwal ' . $title,
                    'content' => Auth::user()->full_name . ' telah menentukan jadwal. Silahkan untuk memeriksanya.',
                    'date' => date('Y-m-d'),
                    'url' => route('seminar-sidang.index'),
                    'user_id' => Auth::user()->id
                ]);

                $studentId = $request->get('student_user_id');
                NotificationUser::create([
                    'notification_id' => $studentNotification->id,
                    'user_id' => $studentId,
                ]);
            }

            DB::commit();
            return redirect()->route('penjadwalan-seminar.index')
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
        $seminar = Seminar::with(['seminarPlace', 'seminarHour'])->where('ta_log_id', $id)->first();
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
        $seminar = Seminar::with(['seminarPlace', 'seminarHour', 'seminarStatus', 'log.ta.student.user', 'rejectFeedbackSeminars'])->findOrFail($id);

        $type = 'seminar';
        if ($seminar->log->status->name === "Tugas Akhir") {
            $type = 'sidang';
        }

        $seminarHours = SeminarHour::where('type', $type)->get();
        $seminarPlaces = SeminarPlace::get();

        return view('ta.seminar-schedules.seminar-schedule-edit', compact('seminar', 'seminarHours', 'seminarPlaces'));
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
            $scheduleExists = Seminar::where('is_finished', 0)
            ->where('id', '!=', $id)
            ->where('seminar_place_id', $request->get('seminar_place_id'))
            ->where('seminar_hour_id', $request->get('seminar_hour_id'))
            ->where('date', $request->get('date'))
            ->exists();

            if($scheduleExists) return redirect()->back()->with(['message' => "Jadwal Sudah Ada.", 'status' => 'failed']);

            $title = 'Seminar Proposal';
            if($request->get('status') == 'Tugas Akhir') $title = 'Sidang Tugas Akhir';

            $seminarStatus = 'Menunggu Persetujuan';
            $seminarRoute = route('penjadwalan-seminar.index');

            $request->merge(['ta_seminar_status_id' => SeminarStatus::getStatusId($seminarStatus)]);

            Seminar::findOrFail($id)->update($request->all());

            $notification = Notification::create([
                'title' => 'Jadwal ' . $title,
                'content' => Auth::user()->full_name . ' telah menentukan ulang jadwal. Silahkan untuk memeriksa dan memvalidasinya.',
                'date' => date('Y-m-d'),
                'url' => $seminarRoute,
                'user_id' => Auth::user()->id
            ]);

            $lecturer = Lecturer::findOrFail($request->get('secondary_supervisor_id'));

            NotificationUser::create([
                'notification_id' => $notification->id,
                'user_id' => $lecturer->user_id,
            ]);

            DB::commit();
            return redirect()->route('penjadwalan-seminar.index')
                ->with(['message' => "Berhasil mengatur ulang jadwal.", 'status' => 'success']);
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
