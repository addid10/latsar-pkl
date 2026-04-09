<?php

namespace App\Http\Controllers\Pkl;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\NotificationUser;
use App\Models\SeminarHour;
use App\Models\SeminarPlace;
use App\Models\Pkl\Member;
use App\Models\Pkl\NewsReport;
use App\Models\Pkl\Pkl;
use App\Models\Pkl\Seminar;
use App\Models\Pkl\Supervisor;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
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
        $supervisions = Supervisor::with(['pkl' => function($query){
            $query->with(['members', 'seminar']);
        }])->whereHas('pkl', function(Builder $query) {
            $query->where('is_failed', 0)->where('is_coordinator_approved', 1)->whereHas('pklDocument');
        })->where('lecturer_id', Auth::user()->lecturer->id)
        ->get();

        return $request->ajax() ? response()->json(['data' => $supervisions]) : view('pkl.seminar-schedules.seminar-schedule');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request, $pklId)
    {
        $pkl = Pkl::with(['members'])->findOrFail($pklId);

        $seminarHours = SeminarHour::where('type', 'seminar')->get();
        $seminarPlaces = SeminarPlace::get();

        $schedules = Seminar::with(['pkl.members', 'seminarPlace', 'seminarHour'])->where('is_finished', 0)->get();

        return $request->ajax() ? response()->json(['data' => $schedules]) : view('pkl.seminar-schedules.seminar-schedule-create', compact('pkl', 'seminarHours', 'seminarPlaces'));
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

            $scheduled = Seminar::where('pkl_id', $request->get('pkl_id'))->exists();

            if($scheduleExists) return redirect()->back()->with(['message' => "Jadwal Sudah Ada.", 'status' => 'failed']);
            if($scheduled) return redirect()->back()->with(['message' => "Telah terjadwal.", 'status' => 'failed']);

            $seminar = Seminar::create($request->all());

            NewsReport::create([
                'pkl_seminar_id' => $seminar->id
            ]);

            $notification = Notification::create([
                'title' => 'Jadwal Seminar PKL',
                'content' => Auth::user()->full_name . ' telah menentukan jadwal. Silahkan untuk memeriksanya.',
                'date' => date('Y-m-d'),
                'url' => route('jadwal-seminar-pkl.index'),
                'user_id' => Auth::user()->id
            ]);

            foreach (User::getAdminPkl() as $userId) {
                NotificationUser::create([
                    'notification_id' => $notification->id,
                    'user_id' => $userId,
                ]);
            }

            $members = Member::wherePklId($request->get('pkl_id'))->get();

            $studentNotification = Notification::create([
                'title' => 'Jadwal Seminar PKL',
                'content' => Auth::user()->full_name . ' telah menentukan jadwal seminar.',
                'date' => date('Y-m-d'),
                'url' => route('seminar-pkl.index'),
                'user_id' => Auth::user()->id
            ]);

            foreach ($members as $member) {
                NotificationUser::create([
                    'notification_id' => $studentNotification->id,
                    'user_id' => $member->user_id,
                ]);
            }


            DB::commit();
            return redirect()->route('penjadwalan-seminar-pkl.index')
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
        $seminar = Seminar::with(['seminarPlace', 'seminarHour'])
        ->where('is_finished', 0)
        ->where('pkl_id', $id)->first();
        return response()->json(['seminar' => $seminar]);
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
