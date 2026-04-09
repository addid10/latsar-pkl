<?php

namespace App\Http\Controllers\Pkl;

use App\Models\Pkl\Seminar;
use App\Models\Pkl\Watcher;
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
        $seminars = Seminar::with(['pkl.members.student', 'watchers', 'seminarPlace', 'seminarHour'])
        ->where('is_finished', 0)->get();

        return $request->ajax() ? response()->json(['data' => $seminars]) : view('watches.pkl-seminar-presences.pkl-seminar-presence');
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
