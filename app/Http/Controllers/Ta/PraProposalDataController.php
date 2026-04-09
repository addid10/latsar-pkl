<?php

namespace App\Http\Controllers\Ta;

use App\Helpers\UploadHelper;
use App\Models\Ta\Status;
use App\Models\Ta\Supervisor;
use App\Models\Ta\Ta;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PraProposalDataController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $praProposals = Ta::with(['status', 'log.examiners', 'student.user'])
        ->where('ta_status_id', Status::getStatusId('Pra Proposal'))->where('is_failed', 0)->get();

        return $request->ajax() ? response()->json(['data' => $praProposals]) : view('ta.data-pra-proposals.data-pra-proposal');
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
        $praProposals = Ta::with(['student.user', 'log.document', 'areas'])->findOrFail($id);

        return response()->json(['data' => $praProposals]);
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
        $uploadHelper = new UploadHelper;

        $praProposals = Ta::with('log.document')->findOrFail($id);
        $uploadHelper->deleteFile($praProposals->log->document->name);
        $praProposals->delete();
    }
}
