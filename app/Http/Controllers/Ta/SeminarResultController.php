<?php

namespace App\Http\Controllers\Ta;

use App\Models\Ta\Log;
use App\Models\Ta\Status;
use App\Models\Ta\Ta;
use App\Models\Ta\Seminar;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SeminarResultController extends Controller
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
            $seminar = Seminar::with('log')->findOrFail($id);
            $seminar->update(['is_finished' => 1]);

            $ta = Ta::with('status')->findOrFail($seminar->log->ta_id);

            $statusId = Status::getStatusId('Tugas Akhir');
            $isFinishedTa = 0;
            if ($ta->status->name === "Tugas Akhir") {
                $statusId = Status::getStatusId('Selesai');
                $isFinishedTa = 1;
            }

            $ta->update(['ta_status_id' => $statusId, 'is_finished_ta' => $isFinishedTa]);

            $log = Log::create([
                'ta_status_id' => $statusId,
                'ta_id' => $ta->id
            ]);

            DB::commit();
            return response()->json(['message' => "Berhasil Menyetujui.", 'status' => 'success']);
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
        $seminar = Seminar::with('log')->findOrFail($id);
        $seminar->update(['is_finished' => -1]);
    }
}
