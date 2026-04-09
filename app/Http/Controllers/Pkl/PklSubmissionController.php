<?php

namespace App\Http\Controllers\Pkl;

use App\Models\AcademicYear;
use App\Models\Pkl\Member;
use App\Models\Pkl\MemberRole;
use App\Models\Pkl\Path;
use App\Models\Pkl\Place;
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

class PklSubmissionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $paths = Path::get();

        $nonPklStudents = Student::where('is_finished_pkl', 0)
        ->whereNot('id', Auth::user()->student->id)
        ->whereDoesntHave('member')
        ->get();

        $member = Member::with(['pkl', 'memberRole'])
        ->whereHas('pkl', function (Builder $query){
            $query->where('is_failed', 0);
        })->where('student_id', Auth::user()->student->id)->first();

        return view('pkl.pkl-submissions.pkl-submission', compact('paths', 'nonPklStudents', 'member'));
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
                'description' => $request->get('description'),
                'academic_year_id' => AcademicYear::getActiveAcademicYear(),
                'start_date' => date('Y-m-d'),
            ]);

            Place::create([
                'name' => $request->get('place_name'),
                'sector' => $request->get('sector'),
                'address' => $request->get('address'),
                'phone_number' => $request->get('place_phone'),
                'person_in_charge' => $request->get('person_in_charge'),
                'position_person_in_charge' => $request->get('position_person_in_charge'),
                'pkl_id' => $pkl->id
            ]);

            $leader = Member::create([
                'student_id' => Auth::user()->student->id,
                'is_accepted' => 1,
                'pkl_id' => $pkl->id,
                'pkl_member_role_id' => MemberRole::getRoleId("Ketua"),
                'pkl_path_id' => $request->get('pkl_path_id')
            ]);

            $notification = Notification::create([
                'title' => 'Pendaftaran PKL',
                'content' => Auth::user()->full_name . ' telah mendaftarkan PKL dengan anda sebagai anggotanya. Perlu persetujuan Anda.',
                'date' => date('Y-m-d'),
                'url' => route('pendaftaran-pkl.index'),
                'user_id' => Auth::user()->id
            ]);

            foreach ($request->get('student_ids') as $studentId) {
                $userId = Student::findOrFail($studentId)->user_id;

                Member::create([
                    'student_id' => $studentId,
                    'pkl_id' => $pkl->id,
                    'pkl_member_role_id' => MemberRole::getRoleId("Anggota"),
                    'pkl_path_id' => $request->get('pkl_path_id')
                ]);

                NotificationUser::create([
                    'notification_id' => $notification->id,
                    'user_id' => $userId,
                ]);
            }

            DB::commit();
            return redirect()->route('pendaftaran-pkl.index')
                ->with(['message' => "Berhasil mendaftar PKL. Perlu Persetujuan Anggota Kelompok.", 'status' => 'success']);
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
        $member = Member::findOrFail($id);
        $nonPklStudents = Student::where('is_finished_pkl', 0)
        ->whereNot('id', Auth::user()->student->id)->get();

        return view('pkl.pkl-submissions.pkl-submission-edit', compact('nonPklStudents', 'member'));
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
            $member = Member::with('pkl')->findOrFail($id);

            // if ($member->pkl->is_coordinator_approved === 1) return redirect()->route('pendaftaran-pkl.index')
            // ->with(['message' => "Telah disetujui Koordinator.", 'status' => 'failed']);

            $member->update([
                'student_id' => $request->get('student_id'),
                'is_accepted' => 0
            ]);

            return redirect()->route('pendaftaran-pkl.index')
                ->with(['message' => "Berhasil memperbaharui anggota kelompok.", 'status' => 'success']);
        } catch (Throwable $e) {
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
        try {
            $pkl = Pkl::findOrFail($id);
            $pkl->delete();
            return redirect()->route('pendaftaran-pkl.index')
                ->with(['message' => "Berhasil melakukan reset.", 'status' => 'success']);
        } catch (Throwable $e) {
            return redirect()->back()->with(['message' => "Terjadi Kesalahan Dalam Sistem {$e->getMessage()}", 'status' => 'failed']);
        }
    }
}
