<?php

namespace App\Http\Controllers\Pkl;

use App\Models\Pkl\Member;
use App\Models\Pkl\MemberRole;
use App\Models\Pkl\Path;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MemberController extends Controller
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
        try {
            Member::create([
                'student_id' => $request->get('student_id'),
                'pkl_id' => $request->get('pkl_id'),
                'pkl_member_role_id' => MemberRole::getRoleId("Anggota"),
                'pkl_path_id' => $request->get('pkl_path_id')
            ]);

            return response()->json(['message' => "Berhasil menambahkan anggota.", 'status' => 'success']);
        } catch (Throwable $e) {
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
        try {
            Member::findOrFail($id)->update($request->all());

            return response()->json(['message' => "Berhasil memperbaharui anggota.", 'status' => 'success']);
        } catch (Throwable $e) {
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
        try {
            Member::findOrFail($id)->delete();

            return response()->json(['message' => "Berhasil menghapus.", 'status' => 'success']);
        } catch (Throwable $e) {
            return response()->json(['message' => "Terjadi Kesalahan Dalam Sistem {$e->getMessage()}", 'status' => 'failed']);
        }
    }
}
