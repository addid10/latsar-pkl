<?php

namespace App\Http\Controllers\Ta;

use App\Models\Ta\Seminar;
use App\Models\Ta\Status;
use App\Models\Ta\Watcher;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WatcherPresenceController extends Controller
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
        ->where('is_finished', 0)->get();

        return $request->ajax() ? response()->json(['data' => $seminars]) : view('watches.ta-seminar-presences.ta-seminar-presence');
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
        Watcher::findOrFail($id)->update(['is_valid' => 1]);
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
