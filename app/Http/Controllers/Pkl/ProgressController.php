<?php

namespace App\Http\Controllers\Pkl;

use App\Models\Pkl\Pkl;
use App\Models\Pkl\Progress;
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
    public function create($pklId)
    {
        $progresses = Progress::wherePklId($pklId)->get();
        return view('pkl.progresses.progress-create', compact('progresses', 'pklId'));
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
                'pkl_id' => $request->get('pkl_id'),
                'title' => $request->get('title'),
                'content' => $request->get('content'),
                'pkl_member_id' => Auth::user()->student->member->id,
                'date' => date('Y-m-d H:i')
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
    public function show($pklId)
    {
        $progresses = Progress::with('member')->wherePklId($pklId)->get();
        return response()->json(['progresses' => $progresses]);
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
