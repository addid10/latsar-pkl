<?php

namespace App\Http\Controllers\Pkl;

use App\Models\Notification;
use App\Models\NotificationUser;
use App\Models\Pkl\Pkl;
use App\Models\Pkl\Document;
use App\Models\Pkl\Member;
use App\Models\Pkl\MemberDocument;
use App\Models\User;
use App\Helpers\UploadHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PklProcessController extends Controller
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

        return view('pkl.pkl-processes.pkl-process', compact('member'));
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
        $pkl = Pkl::findOrFail($id);

        return view('pkl.pkl-processes.edit', compact('pkl'));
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
        DB::beginTransaction();
        try {
            $pkl = Pkl::findOrFail($id);

            if (empty($pkl->title)) {
                if ($request->hasFile('file')) {
                    $uploadHelper = new UploadHelper;
                    $fileName = $uploadHelper->uploadFile($request->file('file'), 'Surat Balasan',
                        'file/' . Auth::user()->name);

                    MemberDocument::updateOrCreate(
                        [
                            'pkl_id' => $pkl->id,
                        ],
                        [
                            'name' => $fileName,
                            'pkl_document_id' => Document::getDocumentId('Surat Balasan PKL')
                        ]
                    );
                }

                $coorNotification = Notification::create([
                    'title' => 'Pendaftaran PKL',
                    'content' => $pkl->student_leader->full_name . ' telah menentukan judul dan mengunggah surat balasan PKL. Silahkan menentukan Pembimbing dan Penguji.',
                    'date' => date('Y-m-d'),
                    'url' => route('pkl.index'),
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
            return redirect()->route('pengerjaan-pkl.index')
                ->with(['message' => "Berhasil memperbaharui PKL.", 'status' => 'success']);
        } catch (Throwable $e) {
            DB::rollBack();
            return redirect()->back()->with(['message' => "Terjadi Kesalahan Dalam Sistem {$e->getMessage()}", 'status' => 'failed']);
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
