<?php

namespace App\Http\Controllers\Certification;

use App\Models\Certification\Certification;
use App\Models\Certification\CertificationStudent;
use App\Models\Certification\Schedule;
use App\Models\Notification;
use App\Models\NotificationUser;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CertificationAgreementController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $certificationStudents = CertificationStudent::with('schedule.certification.type', 'student.user')
            ->whereHas('schedule', function(Builder $query){
                $query->where('is_finished', 0);
            })->where('is_approved', 0)->get();

        return $request->ajax() ? response()->json(['data' => $certificationStudents]) : view('certifications.agreements.agreement');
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
        DB::beginTransaction();
        try {
            $certificationStudent = CertificationStudent::with('student')->findOrFail($id);
            $certificationStudent->update(['is_approved' => 1]);

            $notification = Notification::create([
                'title' => 'Persetujuan Pendaftaran Sertifikasi',
                'content' => Auth::user()->full_name . ' telah menyetujui pendaftaran sertifikasi anda.',
                'date' => date('Y-m-d'),
                'url' => route('sertifikasi-saya.index'),
                'user_id' => Auth::user()->id
            ]);

            NotificationUser::create([
                'notification_id' => $notification->id,
                'user_id' => $certificationStudent->student->user_id,
            ]);

            DB::commit();
            return response()->json(['message' => "Berhasil.", 'status' => 'success', 'icon' => 'success']);
        } catch (Throwable $e) {
            DB::rollBack();
            return response()->json(['message' => "Terjadi Kesalahan Dalam Sistem {$e->getMessage()}", 'status' => 'failed']);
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
        DB::beginTransaction();
        try {
            $certificationStudent = CertificationStudent::with('student')->findOrFail($id);
            $certificationStudent->update(['is_approved' => -1]);

            $notification = Notification::create([
                'title' => 'Persetujuan Pendaftaran Sertifikasi',
                'content' => Auth::user()->full_name . ' telah menolak pendaftaran sertifikasi anda.',
                'date' => date('Y-m-d'),
                'url' => route('sertifikasi-saya.index'),
                'user_id' => Auth::user()->id
            ]);

            NotificationUser::create([
                'notification_id' => $notification->id,
                'user_id' => $certificationStudent->student->user_id,
            ]);

            DB::commit();
            return response()->json(['message' => "Berhasil.", 'status' => 'success', 'icon' => 'success']);
        } catch (Throwable $e) {
            DB::rollBack();
            return response()->json(['message' => "Terjadi Kesalahan Dalam Sistem {$e->getMessage()}", 'status' => 'failed']);
        }
    }
}
