<?php

namespace App\Http\Controllers\Pkl;

use App\Models\Notification;
use App\Models\NotificationUser;
use App\Models\Pkl\MemberRole;
use App\Models\Pkl\Path;
use App\Models\Pkl\Pkl;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class PklAgreementController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $pathIdReguler = Path::getPathId('Reguler');
        $roleIdKetua = MemberRole::getRoleId('Ketua');

        $pkls = Pkl::with(['members.student', 'place'])
            ->whereDoesntHave('members', function ($query) {
                $query->where('is_accepted', 0);
            })
            ->whereHas('members', function ($query) use ($pathIdReguler, $roleIdKetua) {
                $query->where('pkl_member_role_id', $roleIdKetua);
                $query->where('pkl_path_id', $pathIdReguler);
            })
            ->where('is_coordinator_approved', 0)
            ->where('is_failed', 0)
            ->get();

        return $request->ajax() ? response()->json(['data' => $pkls]) : view('pkl.pkl-agreements.pkl-agreement');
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
        $pkl = Pkl::with('members')->findOrFail($id);
        $pkl->update(['is_coordinator_approved' => 1]);

        $notification = Notification::create([
            'title' => 'Persetujuan Pra-PKL',
            'content' => Auth::user()->full_name . ' telah menyetujui PKL. Silahkan untuk melakukan tahap selanjutnya.',
            'date' => date('Y-m-d'),
            'url' => route('pendaftaran-pkl.index'),
            'user_id' => Auth::user()->id
        ]);

        foreach ($pkl->members as $member) {
            NotificationUser::create([
                'notification_id' => $notification->id,
                'user_id' => $member->user_id,
            ]);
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
        $pkl = Pkl::with('members')->findOrFail($id);
        $pkl->update(['is_coordinator_approved' => -1]);

        $notification = Notification::create([
            'title' => 'Persetujuan Pra-PKL',
            'content' => Auth::user()->full_name . ' telah menolak pendaftaran PKL. Silahkan untuk mengajukan tempat PKL lain.',
            'date' => date('Y-m-d'),
            'url' => route('pendaftaran-pkl.index'),
            'user_id' => Auth::user()->id
        ]);

        foreach ($pkl->members as $member) {
            NotificationUser::create([
                'notification_id' => $notification->id,
                'user_id' => $member->user_id,
            ]);
        }
    }
}
