<?php

namespace App\Http\Controllers\Ta;

use App\Http\Controllers\Controller;
use App\Models\Ta\Log;
use App\Models\Ta\Status;
use App\Models\Ta\Supervisor;
use App\Models\Ta\Ta;
use App\Models\Lecturer;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TaProcessController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $studentId = Auth::user()->student->id;
        $proposal = Ta::with(['supervisors.lecturer.user', 'status', 'log.progresses'])
            ->where('student_id', $studentId)
            ->where('is_failed', 0)->first();

        return view('ta.ta-processes.ta-process', compact('proposal'));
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
        try {
            DB::beginTransaction();

            $proposal = Ta::findOrFail($request->get('ta_id'));

            $proposal->update([
                'ta_status_id' => Status::getStatusId('Proposal'),
            ]);

            $log = Log::create([
                'ta_status_id' => Status::getStatusId('Proposal'),
                'ta_id' => $proposal->id
            ]);

            DB::commit();
            return redirect()->route('tugas-akhir.index')
                ->with(['message' => "Telah berhasil mengubah status menjadi proposal.", 'status' => 'success']);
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
