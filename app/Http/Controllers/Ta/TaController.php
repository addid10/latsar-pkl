<?php

namespace App\Http\Controllers\Ta;

use App\Models\AcademicYear;
use App\Models\Area;
use App\Models\Lecturer;
use App\Models\Ta\Status;
use App\Models\Ta\Supervisor;
use App\Models\Ta\Ta;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        $academicYears = AcademicYear::get();
        $activeAcademicYear = AcademicYear::getActiveAcademicYear();
        $academicYearId = $request->input('academic_year_id', $activeAcademicYear);

        $tas = Ta::with(['status', 'log.examiners', 'student.user'])
        ->whereIn('ta_status_id', Status::getStatusIds(['Proposal', 'Tugas Akhir']))
        ->where('academic_year_id', $academicYearId)
        ->where('is_failed', 0)->orderBy('created_at', 'DESC')->get();

        return $request->ajax() ? response()->json(['data' => $tas]) : view('ta.data-tas.data-ta', compact('activeAcademicYear', 'academicYears'));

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
        $ta = Ta::with(['student.user', 'log.document', 'areas'])->findOrFail($id);

        return response()->json(['data' => $ta]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $areas = Area::get();

        $mainSupervisors = Lecturer::with('user')->get()->where('number_of_main_supervised_students', '<=', 8)->values();
        $secondarySupervisors = Lecturer::with('user')->get()->where('number_of_secondary_supervised_students', '<=', 8)->values();

        $ta = Ta::with(['status', 'log.examiners', 'student.user'])
        ->where('is_failed', 0)->findOrFail($id);

        $topics = $ta->topics();

        return view('ta.data-tas.data-ta-edit', compact('ta', 'areas', 'topics', 'mainSupervisors', 'secondarySupervisors'));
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
            $ta = Ta::with('status')->findOrFail($id);
            $ta->areas()->sync($request->get('areas'));
            $ta->update($request->all());
            $ta->supervisors()->delete();

            foreach ($request->get('supervisors') as $index => $supervisorId) {
                if (!empty($supervisorId)) {
                    Supervisor::create([
                        'role' => $index+1,
                        'ta_id' => $ta->id,
                        'lecturer_id' => $supervisorId,
                        'is_approved' => 1
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('data.tugas-akhir.index')
                ->with(['message' => "Berhasil memperbaharui data", 'status' => 'success']);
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
        $ta = Ta::findOrFail($id)->update(['is_failed' => 1]);
    }
}
