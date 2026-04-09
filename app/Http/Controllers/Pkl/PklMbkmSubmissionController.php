<?php

namespace App\Http\Controllers\Pkl;

use App\Models\AcademicYear;
use App\Models\Pkl\Member;
use App\Models\Pkl\MemberRole;
use App\Models\Pkl\Path;
use App\Models\Pkl\Pkl;
use App\Models\Notification;
use App\Models\NotificationUser;
use App\Models\Student;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PklMbkmSubmissionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $paths = Path::get();
        return view('pkl.pkl-mbkm-submissions.pkl-mbkm-submission', compact('paths'));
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
        DB::beginTransaction();
        try {
            $checkMembership = Member::where('student_id', Auth::user()->student->id)
                ->whereHas('pkl', function (Builder $query) {
                    $query->where('is_failed', 0);
                })->exists();

            if($checkMembership) {
                return redirect()->route('pendaftaran-pkl.index')
                    ->with(['message' => "Anda telah terdaftar sebelumnya.", 'status' => 'failed']);
            }

            $pkl = Pkl::create([
                'title' => $request->get('title'),
                'academic_year_id' => AcademicYear::getActiveAcademicYear(),
                'start_date' => date('Y-m-d'),
                'is_coordinator_approved' => 1
            ]);

            $studentMbkm = Member::create([
                'student_id' => Auth::user()->student->id,
                'is_accepted' => 1,
                'pkl_id' => $pkl->id,
                'pkl_member_role_id' => MemberRole::getRoleId("Ketua"),
                'pkl_path_id' => Path::getPathId("MBKM")
            ]);

            $notification = Notification::create([
                'title' => 'Pendaftaran PKL',
                'content' => Auth::user()->full_name . ' telah mendaftarkan PKL Jalur MBKM.',
                'date' => date('Y-m-d'),
                'url' => route('pkl-mbkm.index'),
                'user_id' => Auth::user()->id
            ]);

            foreach (User::getAdminPkl() as $userId) {
                NotificationUser::create([
                    'notification_id' => $notification->id,
                    'user_id' => $userId,
                ]);
            }

            DB::commit();
            return redirect()->route('pendaftaran-pkl.index')
                ->with(['message' => "Berhasil mendaftar PKL (MBKM).", 'status' => 'success']);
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
