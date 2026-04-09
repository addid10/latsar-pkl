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
use DataTables;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SeminarController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $yearNow = date('Y');
        $selectedYear = $request->input('year', $yearNow);
        
        $query = Pkl::with(['members', 'seminar' => function ($query) {
                $query->with(['seminarPlace', 'seminarHour']);
            }])
            ->whereYear('created_at', $selectedYear)
            ->where('is_coordinator_approved', 1)
            ->where('is_failed', 0)
            ->orderByDesc('id');


        if ($request->ajax()) {
            return DataTables::of($query)
                ->addColumn('members_names', function ($pkl) {
                    $membersNames = $pkl->members->pluck('student.user.full_name')->toArray();
                    return implode(', ', $membersNames);
                })
                ->filterColumn('members_names', function ($query, $keyword) {
                    $query->where(function ($q) use ($keyword) {
                        $q->whereHas('members.student.user', function ($q2) use ($keyword) {
                            $q2->where('full_name', 'LIKE', "%{$keyword}%");
                        });
                    });
                })
                ->toJson();
        }

        return view('pkl.seminars.seminar');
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

        return $request->ajax() ? response()->json(['data' => $schedules]) : view('pkl.seminars.seminar-create', compact('pkl', 'seminarHours', 'seminarPlaces'));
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
                'content' => Auth::user()->full_name . ' telah mengatur jadwal. Silahkan untuk memeriksanya.',
                'date' => date('Y-m-d'),
                'url' => route('penjadwalan-seminar-pkl.index'),
                'user_id' => Auth::user()->id
            ]);

            NotificationUser::create([
                'notification_id' => $notification->id,
                'user_id' => $seminar->pkl->supervisor->lecturer->user_id,
            ]);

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
            return redirect()->route('jadwal-seminar-pkl.index')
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
        $seminar = Seminar::with(['pkl.members', 'seminarHour', 'seminarPlace'])->findOrFail($id);

        $seminarHours = SeminarHour::where('type', 'seminar')->get();
        $seminarPlaces = SeminarPlace::get();
        return view('pkl.seminars.seminar-edit', compact('seminar', 'seminarHours', 'seminarPlaces'));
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
            ->where('seminar_place_id', $request->get('seminar_place_id'))
            ->where('seminar_hour_id', $request->get('seminar_hour_id'))
            ->where('date', $request->get('date'))
            ->exists();

            if($scheduleExists) return redirect()->back()->with(['message' => "Jadwal Sudah Ada.", 'status' => 'failed']);

            $seminar = Seminar::findOrFail($id);
            $seminar->update($request->all());

            $notification = Notification::create([
                'title' => 'Jadwal Seminar PKL',
                'content' => Auth::user()->full_name . ' telah memperbaharui jadwal. Silahkan untuk memeriksanya.',
                'date' => date('Y-m-d'),
                'url' => route('penjadwalan-seminar-pkl.index'),
                'user_id' => Auth::user()->id
            ]);

            NotificationUser::create([
                'notification_id' => $notification->id,
                'user_id' => $seminar->pkl->supervisor->lecturer->user_id,
            ]);


            $members = Member::wherePklId($request->get('pkl_id'))->get();

            $studentNotification = Notification::create([
                'title' => 'Jadwal Seminar PKL',
                'content' => Auth::user()->full_name . ' telah memperbaharui jadwal seminar.',
                'date' => date('Y-m-d'),
                'url' => route('seminar-pkl.index'),
                'user_id' => Auth::user()->id
            ]);

            foreach ($seminar->pkl->members as $member) {
                NotificationUser::create([
                    'notification_id' => $studentNotification->id,
                    'user_id' => $member->user_id,
                ]);
            }


            DB::commit();
            return redirect()->route('jadwal-seminar-pkl.index')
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
        DB::beginTransaction();
        try {
            $seminar = Seminar::with('pkl.supervisor.lecturer')->findOrFail($id);
            $notification = Notification::create([
                'title' => 'Jadwal Seminar PKL',
                'content' => Auth::user()->full_name . ' telah menghapus jadwal. Silahkan untuk memeriksanya kembali.',
                'date' => date('Y-m-d'),
                'url' => route('penjadwalan-seminar-pkl.index'),
                'user_id' => Auth::user()->id
            ]);

            NotificationUser::create([
                'notification_id' => $notification->id,
                'user_id' => $seminar->pkl->supervisor->lecturer->user_id,
            ]);

            $seminar->delete();

            DB::commit();
            return response()->json(['message' => "Berhasil menghapus jadwal.", 'status' => 'success']);
        } catch (Throwable $e) {
            DB::rollBack();
            return response()->json(['message' => "Terjadi Kesalahan Dalam Sistem {$e->getMessage()}", 'status' => 'failed']);
        }
    }
}
