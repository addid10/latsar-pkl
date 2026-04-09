<?php

namespace App\Http\Controllers\Pkl;

use App\Models\AcademicYear;
use App\Models\Pkl\Path;
use App\Models\Pkl\Pkl;
use App\Models\Pkl\Supervisor;
use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class SkPklController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $academicYears = AcademicYear::orderByDesc('created_at')->get();
        return view('pkl.sks.sk', compact('academicYears'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $supervisors = Supervisor::whereHas('pkl', function (Builder $query) use ($request) {
            $query->where('academic_year_id', $request->get('academic_year_id'));
        })
        ->with(['pkl' => function ($query){
            $query->with(['academicYear', 'members.student']);
        }, 'lecturer.user'])
        ->get();

        $academicYear = AcademicYear::findOrFail($request->get('academic_year_id'));

        return view('pkl.sks.sk-show', compact('supervisors', 'academicYear'));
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
