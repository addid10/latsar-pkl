<?php

namespace App\Http\Controllers\Pkl;

use App\Http\Controllers\Controller;
use App\Models\Lecturer;
use App\Models\Notification;
use App\Models\NotificationUser;
use App\Models\Pkl\Examiner;
use App\Models\Pkl\Pkl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ExaminerController extends Controller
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
    public function create($pklId)
    {
        $pkl = Pkl::findOrFail($pklId);
        $lecturers = Lecturer::with('user')->get();
        return view('pkl.examiners.examiner-create', compact('pkl', 'lecturers'));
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
            if (count($request->get('examiners')) < 3) return redirect()->back()->with(['message' => "Penguji kurang dari tiga.", 'status' => 'failed']);

            $role = [
                'Ketua Penguji',
                'Penguji 1',
                'Pembimbing',
            ];

            $notification = Notification::create([
                'title' => 'Penguji PKL',
                'content' => Auth::user()->full_name . ' telah mendaftarkan anda sebagai penguji PKL.',
                'date' => date('Y-m-d'),
                'url' => route('penilaian-pkl.index'),
                'user_id' => Auth::user()->id
            ]);

            foreach ($request->get('examiners') as $index => $lecturerId) {
                Examiner::create([
                    'pkl_id' => $request->get('pkl_id'),
                    'role' => $role[$index],
                    'is_approved' => 1,
                    'lecturer_id' => $lecturerId
                ]);

                $lecturer = Lecturer::findOrFail($lecturerId);

                NotificationUser::create([
                    'notification_id' => $notification->id,
                    'user_id' => $lecturer->user_id,
                ]);
            }

            DB::commit();
            return redirect()->route('pkl.index')->with(['message' => "Berhasil menentukan penguji.", 'status' => 'success']);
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
    public function show($pklId)
    {
        $lecturers = Lecturer::with('user')->get();
        $examiners = Examiner::with('lecturer.user')->wherePklId($pklId)->get();
        return response()->json(['examiners' => $examiners, 'lecturers' => $lecturers]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($pklId)
    {
        $pkl = Pkl::findOrFail($pklId);
        $lecturers = Lecturer::with('user')->get();
        return view('pkl.examiners.examiner-edit', compact('pkl', 'lecturers'));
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
            Examiner::findOrFail($id)->update([
                'lecturer_id' => $request->get('lecturer_id')
            ]);

            $notification = Notification::create([
                'title' => 'Penguji PKL',
                'content' => Auth::user()->full_name . ' telah mendaftarkan anda sebagai penguji PKL.',
                'date' => date('Y-m-d'),
                'url' => route('penilaian-pkl.index'),
                'user_id' => Auth::user()->id
            ]);

            NotificationUser::create([
                'notification_id' => $notification->id,
                'user_id' => $request->get('user_id'),
            ]);

            DB::commit();
            return response()->json(['message' => "Berhasil memperbaharui penguji.", 'status' => 'success']);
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
