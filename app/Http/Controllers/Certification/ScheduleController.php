<?php

namespace App\Http\Controllers\Certification;

use App\Models\Certification\Certification;
use App\Models\Certification\CertificationStudent;
use App\Models\Certification\Schedule;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $schedules = Schedule::with('certification.type')->whereNot('is_finished', -1)->orderBy('id', 'DESC')->get();
        return $request->ajax() ? response()->json(['data' => $schedules]) : view('certifications.schedules.schedule');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $certifications = Certification::with('type')->where('is_activated', 1)->get();
        return view('certifications.schedules.schedule-create', compact('certifications'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {
            Schedule::create($request->all());

            return redirect()->route('jadwal-sertifikasi.index')->with([
                'message' => "Jadwal sertifikasi berhasil ditambahkan.",
                'status' => 'success']);

        } catch (Exception $e) {
            return redirect()->back()->with([
                'message' => "Terjadi kesalahan dalam sistem {$e->getMessage()}",
                'status' => 'failed']);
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
        $certifications = Certification::with('type')->where('is_activated', 1)->get();
        $schedule = Schedule::findOrFail($id);
        return view('certifications.schedules.schedule-edit', compact('certifications', 'schedule'));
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
            Schedule::findOrFail($id)->update($request->all());

            return redirect()->route('jadwal-sertifikasi.index')->with([
                'message' => "Jadwal sertifikasi berhasil diperbaharui.",
                'status' => 'success']);

        } catch (Exception $e) {
            return redirect()->back()->with([
                'message' => "Terjadi kesalahan dalam sistem {$e->getMessage()}",
                'status' => 'failed']);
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
            Schedule::findOrFail($id)->update(['is_finished' => -1]);

            return response()->json([
                'message' => "Jadwal sertifikasi berhasil dihapus.",
                'status' => 'success']);

        } catch (Exception $e) {
            return response()->json([
                'message' => "Terjadi kesalahan dalam sistem {$e->getMessage()}",
                'status' => 'failed']);
        }
    }
}
