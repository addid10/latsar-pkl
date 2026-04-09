<?php

namespace App\Http\Controllers\Ta;

use App\Models\Ta\Seminar;
use App\Models\Ta\SeminarStatus;
use App\Models\Ta\Status;
use App\Models\Ta\Watcher;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WatcherController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $seminars = Seminar::with(['log.ta.student.user', 'watchers', 'seminarPlace', 'seminarHour'])->whereHas('log', function ($query) {
            $query->where('ta_status_id', Status::getStatusId('Proposal'));
        })
        ->where('ta_seminar_status_id', SeminarStatus::getStatusId('Terjadwal'))
        ->where('is_finished', 0)->get();

        return $request->ajax() ? response()->json(['data' => $seminars]) : view('watches.ta-seminars.ta-seminar');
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
            $watched = Watcher::where('ta_seminar_id', $request->get('seminar_id'))
            ->where('student_id', Auth::user()->student->id)->exists();

            $watchCount = Watcher::where('student_id', Auth::user()->student->id)
            ->whereHas('seminar', function ($query) {
                $query->where('is_finished', 0);
            })
            ->count();

            $seminar = Seminar::with('log.ta')->findOrFail($request->get('seminar_id'));

            if($seminar->log->ta->student_id == Auth::user()->student->id) return response()->json(['message' => 'Tidak dapat menonton diri sendiri.', 'status' => 'failed', 'icon' => 'error']);
            if($seminar->is_full) return response()->json(['message' => 'Kuota penuh.', 'status' => 'failed', 'icon' => 'error']);
            if($watched) return response()->json(['message' => 'Sudah didaftarkan.', 'status' => 'failed', 'icon' => 'error']);
            if($watchCount > 2) return response()->json(['message' => 'Hanya bisa menonton 2x!', 'status' => 'failed', 'icon' => 'error']);

            Watcher::create([
                'ta_seminar_id' => $request->get('seminar_id'),
                'student_id' => Auth::user()->student->id
            ]);

            DB::commit();
            return response()->json(['message' => "Berhasil melakukan pendaftaran.", 'status' => 'success', 'icon' => 'success']);
        } catch (Throwable $e) {
            DB::rollBack();
            return response()->json(['message' => "Terjadi Kesalahan Dalam Sistem {$e->getMessage()}", 'status' => 'failed']);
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
        $watchers = Watcher::with('student.user')->where('ta_seminar_id', $id)->get();

        return response()->json(['data' => $watchers]);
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
