<?php

namespace App\Http\Controllers\Ta;

use App\Models\Lecturer;
use App\Models\Ta\Supervisor;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupervisorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
        $mainSupervisors = Lecturer::with('user')->get()->where('number_of_main_supervised_students', '<=', 8)->values();
        $secondarySupervisors = Lecturer::with('user')->get()->where('number_of_secondary_supervised_students', '<=', 8)->values();

        $supervisor = Supervisor::with('lecturer.user')->findOrFail($id);
        return view('ta.pra-proposals.pra-proposal-edit', compact('supervisor', 'mainSupervisors', 'secondarySupervisors'));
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
            $supervisor = Supervisor::findOrFail($id);

            if($supervisor->lecturer_id == $request->get('lecturer_id')) return redirect()->route('pengajuan-judul.index')->with(['message' => 'Tidak ada perubahan. Silahkan perbaharui dosen.', 'status' => 'failed']);
            if($supervisor->is_approved == 1) return redirect()->route('pengajuan-judul.index')->with(['message' => 'Tidak bisa memperbaharui dosen pembimbing yang sudah setuju.', 'status' => 'failed']);

            $supervisor->update([
                'lecturer_id' => $request->get('lecturer_id'),
                'is_approved' => null
            ]);

            DB::commit();
            return redirect()->route('pengajuan-judul.index')->with([
                'message' => "Berhasil memperbaharui dosen. Silahkan hubungi dosen pembimbing untuk kembali meminta persetujuan.",
                'status' => 'success']);

        } catch (Exception $e) {
            DB::rollBack();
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
        //
    }
}
