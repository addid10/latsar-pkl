<?php

namespace App\Http\Controllers\Ta;

use App\Models\Notification;
use App\Models\NotificationUser;
use App\Models\Ta\Ta;
use App\Models\Ta\Status;
use App\Models\Ta\Supervisor;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PraProposalAgreementController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $praProposals = Supervisor::with(['ta.student.user'])->whereHas('ta', function($query) {
            $query->where('ta_status_id', Status::getStatusId('Pra Proposal'));
        })->where('lecturer_id', Auth::user()->lecturer->id)->get();

        return $request->ajax() ? response()->json(['data' => $praProposals]) : view('ta.pra-proposal-agreements.pra-proposal-agreement');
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
        $taDetail = Ta::with(['student.user', 'log.document', 'areas'])
        ->where('is_failed', 0)->findOrFail($id);

        return response()->json(['data' => $taDetail]);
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
        $supervisor = Supervisor::with('ta.student')->findOrFail($id);
        $supervisor->update(['is_approved' => 1]);

        $notification = Notification::create([
            'title' => 'Persetujuan Pra-Proposal',
            'content' => Auth::user()->full_name . ' telah menyetujui pra-proposal.',
            'date' => date('Y-m-d'),
            'url' => route('pengajuan-judul.index'),
            'user_id' => Auth::user()->id
        ]);

        NotificationUser::create([
            'notification_id' => $notification->id,
            'user_id' => $supervisor->ta->student->user_id,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        $supervisor = Supervisor::with('ta.student')->findOrFail($id);
        $supervisor->update(['is_approved' => 0]);

        $notification = Notification::create([
            'title' => 'Persetujuan Pra-Proposal',
            'content' => Auth::user()->full_name . ' telah menolak pra-proposal.',
            'date' => date('Y-m-d'),
            'url' => route('pengajuan-judul.index'),
            'user_id' => Auth::user()->id
        ]);

        NotificationUser::create([
            'notification_id' => $notification->id,
            'user_id' => $supervisor->ta->student->user_id,
        ]);
    }
}
