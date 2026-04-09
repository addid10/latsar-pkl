<?php

namespace App\Http\Controllers\Ta;

use App\Models\Ta\Status;
use App\Models\Ta\Progress;
use App\Models\Ta\Log;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProgressController extends Controller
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
        $progresses = Progress::whereTaLogId($logId)->get();
        return view('ta.progresses.progress-create', compact('progresses', 'logId'));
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

            Progress::create([
                'ta_log_id' => $request->get('ta_log_id'),
                'title' => $request->get('title'),
                'content' => $request->get('content'),
                'date' => date('Y-m-d H:i:s')
            ]);

            DB::commit();
            return redirect()->back()->with(['message' => "Berhasil menambahkan progress.", 'status' => 'success']);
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
        $progresses = Progress::where('ta_log_id', $id)->get();
        return response()->json(['data' => $progresses]);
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
