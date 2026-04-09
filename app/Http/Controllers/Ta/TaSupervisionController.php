<?php

namespace App\Http\Controllers\Ta;

use App\Models\Notification;
use App\Models\NotificationUser;
use App\Models\Ta\Status;
use App\Models\Ta\Supervisor;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TaSupervisionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $supervisions = Supervisor::with(['ta' => function($query) {
            $query->with(['student.user', 'status', 'log']);
        }])->whereHas('ta', function($query) {
            $query->whereIn('ta_status_id', Status::getStatusIds(['Proposal', 'Tugas Akhir']));
            $query->where('is_failed', 0);
        })->where('lecturer_id', Auth::user()->lecturer->id)->get();

        return $request->ajax() ? response()->json(['data' => $supervisions]) : view('ta.ta-supervisions.ta-supervision');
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
