<?php

namespace App\Http\Controllers\Pkl;

use App\Models\Lecturer;
use App\Models\Notification;
use App\Models\NotificationUser;
use App\Models\Pkl\Member;
use App\Models\Pkl\Supervisor;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SupervisorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
    public function show($pklId)
    {
        $pklSupervisors = Lecturer::with('user')->get()->where('number_of_pkl_supervised_students', '<=', 8)->values();
        $supervisor = Supervisor::wherePklId($pklId)->first();
        return response()->json(['supervisor' => $supervisor, 'pklSupervisors' => $pklSupervisors]);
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
    public function update(Request $request, $pklId)
    {
        DB::beginTransaction();
        try {
            Supervisor::updateOrCreate(
                ['pkl_id' => $pklId],
                [
                    'role' => 'Pembimbing Utama',
                    'lecturer_id' => $request->get('lecturer_id')
            ]);

            $notification = Notification::create([
                'title' => 'Pembimbing PKL',
                'content' => Auth::user()->full_name . ' telah mendaftarkan anda sebagai pembimbing PKL.',
                'date' => date('Y-m-d'),
                'url' => route('bimbingan-pkl.index'),
                'user_id' => Auth::user()->id
            ]);

            NotificationUser::create([
                'notification_id' => $notification->id,
                'user_id' => $request->get('user_id'),
            ]);

            $members = Member::wherePklId($pklId)->get();
            $memberNotification = Notification::create([
                'title' => 'Pembimbing PKL',
                'content' => Auth::user()->full_name . ' telah menentukan pembimbing PKL.',
                'date' => date('Y-m-d'),
                'url' => route('pengerjaan-pkl.index'),
                'user_id' => Auth::user()->id
            ]);
            foreach ($members as $member) {
                NotificationUser::create([
                    'notification_id' => $memberNotification->id,
                    'user_id' => $member->user_id,
                ]);
            }

            DB::commit();
            return response()->json(['message' => "Berhasil memperbaharui pembimbing.", 'status' => 'success']);
        } catch (Throwable $e) {
            DB::rollBack();
            return response()->json(['message' => "Terjadi Kesalahan Dalam Sistem {$e->getMessage()}", 'status' => 'failed']);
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
