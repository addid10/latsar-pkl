<?php

namespace App\Http\Controllers\Certification;

use App\Http\Controllers\Controller;
use App\Models\Certification\Certification;
use App\Models\Certification\CertificationStudent;
use App\Models\Certification\Schedule;
use App\Models\Notification;
use App\Models\NotificationUser;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CertificationRegistrationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $schedules = Schedule::with('certification.type')->where('is_finished', 0)->get();
        return $request->ajax() ? response()->json(['data' => $schedules]) : view('certifications.registrations.registration');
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
            $registered = CertificationStudent::where('certification_schedule_id', $request->get('schedule_id'))
            ->where('student_id', Auth::user()->student->id)->exists();

            $schedule = Schedule::findOrFail($request->get('schedule_id'));

            if($schedule->is_full) return response()->json(['message' => 'Kuota penuh.', 'status' => 'failed', 'icon' => 'error']);
            if($registered) return response()->json(['message' => 'Sudah terdaftar.', 'status' => 'failed', 'icon' => 'error']);

            CertificationStudent::create([
                'certification_schedule_id' => $request->get('schedule_id'),
                'student_id' => Auth::user()->student->id
            ]);

            $notification = Notification::create([
                'title' => 'Pendaftaran Sertifikasi',
                'content' => Auth::user()->full_name . ' telah mendaftar sertifikasi. Perlu persetujuan anda',
                'date' => date('Y-m-d'),
                'url' => route('persetujuan-sertifikasi.index'),
                'user_id' => Auth::user()->id
            ]);

            foreach (User::getAdmin() as $userId) {
                NotificationUser::create([
                    'notification_id' => $notification->id,
                    'user_id' => $userId,
                ]);
            }

            DB::commit();
            return response()->json(['message' => "Berhasil melakukan pendaftaran. Silahkan menghubungi Koordinator.", 'status' => 'success', 'icon' => 'success']);
        } catch (Throwable $e) {
            DB::rollBack();
            return response()->json(['message' => "Terjadi Kesalahan Dalam Sistem {$e->getMessage()}", 'status' => 'failed']);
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
        $registrants = CertificationStudent::with('student.user')
        ->where('is_approved', 1)
        ->where('certification_schedule_id', $id)->get();
        return response()->json(['data' => $registrants]);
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
