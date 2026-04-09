<?php

namespace App\Http\Controllers\Pkl;

use App\Models\Notification;
use App\Models\NotificationUser;
use App\Models\Pkl\Path;
use App\Models\Pkl\Pkl;
use App\Models\Pkl\MemberRole;
use App\Models\Student;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PklMbkmController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $pkls = Pkl::with(['members.student'])
                    ->where('is_coordinator_approved', 1)
                    ->where('is_failed', 0)
                    ->get()
                    ->where('path_id', Path::getPathId('MBKM'))->values();

        return $request->ajax() ? response()->json(['data' => $pkls]) : view('pkl.pkl-mbkms.pkl-mbkm');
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
        $pkl = Pkl::with(['document', 'pklDocument', 'members' => function ($query) {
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
        $pkl = Pkl::with(['members' => function ($query) {
            $query->with(['memberRole', 'student']);
        }])->findOrFail($id);
        $memberRoles = MemberRole::get();

        return view('pkl.pkl-mbkms.pkl-mbkm-edit', compact('pkl', 'memberRoles'));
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

            DB::commit();
            return redirect()->route('pkl-mbkm.index')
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
