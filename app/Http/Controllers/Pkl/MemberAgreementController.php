<?php

namespace App\Http\Controllers\Pkl;

use App\Models\Pkl\Member;
use App\Models\Notification;
use App\Models\NotificationUser;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MemberAgreementController extends Controller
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
        DB::beginTransaction();
        try {
            $member = Member::with('pkl')->findOrFail($id);
            $member->update(['is_accepted' => 1]);

            $notification = Notification::create([
                'title' => 'Pendaftaran PKL',
                'content' => Auth::user()->full_name . ' telah menerima permintaan keanggotaan PKL anda.',
                'date' => date('Y-m-d'),
                'url' => route('pendaftaran-pkl.index'),
                'user_id' => Auth::user()->id
            ]);

            NotificationUser::create([
                'notification_id' => $notification->id,
                'user_id' => $member->pkl->student_leader->user_id,
            ]);

            if(! $member->pkl->haveMemberNotApprove()) {
                $coorNotification = Notification::create([
                    'title' => 'Pendaftaran PKL',
                    'content' => $member->pkl->student_leader->full_name . ' telah mendaftarkan PKL. Perlu persetujuan Anda.',
                    'date' => date('Y-m-d'),
                    'url' => route('persetujuan-pkl.index'),
                    'user_id' => Auth::user()->id
                ]);

                foreach (User::getAdminPkl() as $userId) {
                    NotificationUser::create([
                        'notification_id' => $coorNotification->id,
                        'user_id' => $userId,
                    ]);
                }
            }

            DB::commit();
            return response()->json(['message' => "Berhasil menyetujui keanggotaan.", 'status' => 'success']);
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
        try {
            Member::findOrFail($id)->update(['is_accepted' => -1]);

            return response()->json(['message' => "Berhasil menolak.", 'status' => 'success']);
        } catch (Throwable $e) {
            return response()->json(['message' => "Terjadi Kesalahan Dalam Sistem {$e->getMessage()}", 'status' => 'failed']);
        }
    }
}
