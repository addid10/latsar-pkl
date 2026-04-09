<?php

namespace App\Http\Controllers\Pkl;

use App\Models\Pkl\Member;
use App\Models\Pkl\Seminar;
use App\Models\Pkl\Watcher;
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
        $seminars = Seminar::with(['pkl.members.student', 'watchers', 'seminarPlace', 'seminarHour'])
        ->where('is_finished', 0)->get();

        return $request->ajax() ? response()->json(['data' => $seminars]) : view('watches.pkl-seminars.pkl-seminar');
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
            $watched = Watcher::where('pkl_seminar_id', $request->get('seminar_id'))
            ->where('student_id', Auth::user()->student->id)->exists();

            $watchCount = Watcher::where('student_id', Auth::user()->student->id)
            ->whereHas('seminar', function ($query) {
                $query->where('is_finished', 0);
            })
            ->count();

            $seminar = Seminar::findOrFail($request->get('seminar_id'));
            $memberPkl = Member::where('pkl_id', $seminar->pkl_id)
            ->where('student_id', Auth::user()->student->id)
            ->exists();

            if($memberPkl) return response()->json(['message' => 'Tidak dapat menonton seminar sendiri.', 'status' => 'failed', 'icon' => 'error']);
            if($seminar->is_full) return response()->json(['message' => 'Kuota penuh.', 'status' => 'failed', 'icon' => 'error']);
            if($watched) return response()->json(['message' => 'Sudah didaftarkan.', 'status' => 'failed', 'icon' => 'error']);
            if($watchCount > 2) return response()->json(['message' => 'Hanya bisa menonton 2x!', 'status' => 'failed', 'icon' => 'error']);

            Watcher::create([
                'pkl_seminar_id' => $request->get('seminar_id'),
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
        $watchers = Watcher::with('student.user')->where('pkl_seminar_id', $id)->get();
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
