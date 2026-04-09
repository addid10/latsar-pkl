<?php

namespace App\Http\Controllers\Pkl;

use App\Models\Notification;
use App\Models\NotificationUser;
use App\Models\Pkl\Path;
use App\Models\Pkl\Pkl;
use App\Models\Pkl\MemberRole;
use App\Models\Student;
use App\Http\Controllers\Controller;
use DataTables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PklController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $yearNow = date('Y');
        $selectedYear = $request->input('year', $yearNow);

        $ketuaRoleId = MemberRole::getRoleId('Ketua');
        $pathId = Path::getPathId('Reguler');

        $query = Pkl::with([
                'supervisor', 'examiners',
                'members.student.user',
                'place',
            ])
            ->whereYear('created_at', $selectedYear)
            ->where('is_coordinator_approved', 1)
            ->where('is_failed', 0)
            ->whereHas('members', function ($q) use ($ketuaRoleId, $pathId) {
                $q->where('pkl_member_role_id', $ketuaRoleId)
                ->where('pkl_path_id', $pathId);
            });

        if ($request->ajax()) {
            return DataTables::of($query)
                ->addColumn('members_names', function ($pkl) {
                    $membersNames = $pkl->members->pluck('student.user.full_name')->toArray();
                    return implode(', ', $membersNames);
                })
                ->filterColumn('members_names', function ($query, $keyword) {
                    $query->where(function ($q) use ($keyword) {
                        $q->whereHas('members.student.user', function ($q2) use ($keyword) {
                            $q2->where('full_name', 'LIKE', "%{$keyword}%");
                        });
                    });
                })
                ->toJson();
        }

        return view('pkl.pkls.pkl');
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
        $pkl = Pkl::with(['document', 'pklDocument', 'supervisor.lecturer.user', 'place', 'members' => function ($query) {
            $query->with(['memberRole', 'student']);
        }])->findOrFail($id);

        return response()->json(['data' => $pkl]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $pkl = Pkl::with(['place', 'members' => function ($query) {
            $query->with(['memberRole', 'student']);
        }])->findOrFail($id);
        $nonPklStudents = Student::where('is_finished_pkl', 0);
        $memberRoles = MemberRole::get();

        return view('pkl.pkls.pkl-edit', compact('pkl', 'nonPklStudents', 'memberRoles'));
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
        try {
            $pkl = Pkl::findOrFail($id)->update($request->all());
            $pklPlace = Place::where('pkl_id', $id)->first();
            $pklPlace->update($request->all());

            DB::commit();
            return redirect()->route('pkl.index')
                ->with(['message' => "Berhasil memperbaharui PKL.", 'status' => 'success']);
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
        $pkl = Pkl::findOrFail($id)->update(['is_failed' => 1]);
    }
}
