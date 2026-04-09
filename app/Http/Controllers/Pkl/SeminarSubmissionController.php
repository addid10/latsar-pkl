<?php

namespace App\Http\Controllers\Pkl;

use App\Helpers\UploadHelper;
use App\Models\Notification;
use App\Models\NotificationUser;
use App\Models\Pkl\Document;
use App\Models\Pkl\Member;
use App\Models\Pkl\MemberDocument;
use App\Models\Pkl\Pkl;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SeminarSubmissionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $member = Member::with(['pkl', 'memberRole'])
        ->whereHas('pkl', function (Builder $query){
            $query->where('is_failed', 0);
        })->where('student_id', Auth::user()->student->id)->first();

        return view('pkl.pkl-seminars.pkl-seminar', compact('member'));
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
            $pkl = Pkl::with('supervisor')->findOrFail($request->get('pkl_id'));

            if ($request->hasFile('file')) {
                $uploadHelper = new UploadHelper;
                $fileName = $uploadHelper->uploadFile($request->file('file'), 'Dokumen PKL',
                    'file/' . Auth::user()->name);

                MemberDocument::create([
                    'pkl_id' => $pkl->id,
                    'name' => $fileName,
                    'pkl_document_id' => Document::getDocumentId('Dokumen PKL')
                ]);

                $notification = Notification::create([
                    'title' => 'Pendaftaran PKL',
                    'content' => Auth::user()->full_name . ' telah mengajukan seminar PKL. Silahkan untuk mengatur jadwal seminar.',
                    'date' => date('Y-m-d'),
                    'url' => route('penjadwalan-seminar-pkl.index'),
                    'user_id' => Auth::user()->id
                ]);

                $supervisorUserId = $pkl->supervisor?->lecturer?->user_id;
                if (! $supervisorUserId) {
                    return redirect()->back()->with(['message' => "Pembimbing belum ditentukan. Hubungi Koordinator.", 'status' => 'failed']);
                }

                NotificationUser::create([
                    'notification_id' => $notification->id,
                    'user_id' => $supervisorUserId
                ]);

                $coorNotification = Notification::create([
                    'title' => 'Pendaftaran PKL',
                    'content' => Auth::user()->full_name . ' mengajukan seminar PKL. Menunggu dosen pembimbing mengatur jadwal.',
                    'date' => date('Y-m-d'),
                    'url' => route('jadwal-seminar-pkl.index'),
                    'user_id' => Auth::user()->id
                ]);
                foreach (User::getAdminPkl() as $userId) {
                    NotificationUser::create([
                        'notification_id' => $coorNotification->id,
                        'user_id' => $userId,
                    ]);
                }
            }


            $pkl->update($request->all());

            DB::commit();
            return redirect()->back()
                ->with(['message' => "Berhasil mengajukan seminar PKL.", 'status' => 'success']);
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
