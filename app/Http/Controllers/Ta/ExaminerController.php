<?php

namespace App\Http\Controllers\Ta;

use App\Models\Notification;
use App\Models\NotificationUser;
use App\Models\Lecturer;
use App\Models\Ta\Examiner;
use App\Models\Ta\Log;
use App\Models\Ta\Ta;
use App\Http\Controllers\Controller;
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
    public function create($logId)
    {
        $lecturers = Lecturer::with('user')->get();
        $log = Log::with([
            'ta' => function ($query) {
                $query->with('student.user', 'previousLog.examiners');
            },
            'status', 'examiners'])->findOrFail($logId);

        $route = route('data.penguji.update', $logId);
        if($log->examiners->isEmpty()) $route = route('data.penguji.store');

        return view('ta.examiners.examiner-create', compact('lecturers', 'log', 'route'));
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
            $role = [
                'Penguji 1',
                'Penguji 2',
                'Penguji 3',
                'Penguji 4',
                'Penguji 5',
            ];

            $notification = Notification::create([
                'title' => 'Pemilihan Penguji',
                'content' => Auth::user()->full_name . ' telah menunjuk anda sebagai penguji.',
                'date' => date('Y-m-d'),
                'url' => route('penilaian.index'),
                'user_id' => Auth::user()->id
            ]);

            foreach ($request->get('examiners') as $index => $lecturerId) {
                if (!empty($lecturerId)) {
                    Examiner::create([
                        'role' => $role[$index],
                        'lecturer_id' => $lecturerId,
                        'ta_log_id' => $request->get('log_id')
                    ]);

                    $lecturer = Lecturer::findOrFail($lecturerId);

                    NotificationUser::create([
                        'notification_id' => $notification->id,
                        'user_id' => $lecturer->user_id,
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('data.tugas-akhir.index')
                ->with(['message' => "Berhasil mengatur penguji.", 'status' => 'success']);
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
        $examiners = Log::with(['examiners.lecturer.user', 'ta.student.user'])->findOrFail($id);

        return response()->json(['data' => $examiners]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $lecturers = Lecturer::with('user')->get();
        $examiner = Examiner::with(['lecturer', 'log.ta.student.user'])->findOrFail($id);

        return view('ta.examiners.examiner-edit', compact('examiner', 'lecturers'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $logId)
    {
        DB::beginTransaction();
        try {
            $role = [
                'Penguji 1',
                'Penguji 2',
                'Penguji 3',
                'Penguji 4',
                'Penguji 5',
            ];

            $log = Log::findOrFail($logId);
            $log->examiners()->delete();

            foreach ($request->get('examiners') as $index => $examinerId) {
                if (!empty($examinerId)) {
                    Examiner::create([
                        'role' => $role[$index],
                        'lecturer_id' => $examinerId,
                        'ta_log_id' => $logId
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('data.tugas-akhir.index')
                ->with(['message' => "Berhasil mengatur penguji.", 'status' => 'success']);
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
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function modify(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $examiner = Examiner::findOrFail($id);

            if($examiner->lecturer_id == $request->get('lecturer_id')) return redirect()->route('data.tugas-akhir.index')->with(['message' => 'Tidak ada perubahan. Silahkan perbaharui dosen.', 'status' => 'failed']);
            if($examiner->is_approved == 1) return redirect()->route('data.tugas-akhir.index')->with(['message' => 'Tidak bisa memperbaharui dosen penguji yang sudah setuju.', 'status' => 'failed']);

            $examiner->update([
                'lecturer_id' => $request->get('lecturer_id'),
                'is_approved' => null
            ]);

            DB::commit();
            return redirect()->route('data.tugas-akhir.index')
                ->with(['message' => "Berhasil mengatur penguji.", 'status' => 'success']);
        } catch (Throwable $e) {
            DB::rollBack();
            return redirect()->back()->with(['message' => "Terjadi Kesalahan Dalam Sistem {$e->getMessage()}", 'status' => 'failed']);
        }
    }
}
