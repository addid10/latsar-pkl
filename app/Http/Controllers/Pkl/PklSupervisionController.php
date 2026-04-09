<?php

namespace App\Http\Controllers\Pkl;

use App\Models\Pkl\Pkl;
use App\Models\Pkl\Supervisor;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PklSupervisionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $supervisions = Supervisor::with(['pkl.members'])->whereHas('pkl', function($query) {
            $query->where('is_failed', 0)->where('is_coordinator_approved', 1);
        })->where('lecturer_id', Auth::user()->lecturer->id)->get();

        return $request->ajax() ? response()->json(['data' => $supervisions]) : view('pkl.supervisions.supervision');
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
        $pklSupervision = Pkl::with(['document', 'place', 'members' => function ($query) {
            $query->with(['memberRole', 'student']);
        }])->findOrFail($id);

        return response()->json(['data' => $pklSupervision]);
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
        $pklSupervision = Pkl::findOrFail($id);
        $pklSupervision->delete();

        return response()->json(['message' => 'Berhasil']);
    }
}
