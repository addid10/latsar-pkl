<?php

namespace App\Http\Controllers;

use App\Helpers\UploadHelper;
use App\Models\Area;
use App\Models\Lecturer;
use App\Models\Position;
use App\Models\Rank;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class LecturerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $lecturers = Lecturer::with(['user', 'position', 'rank'])->get();
        return $request->ajax() ? response()->json(['data' => $lecturers]) : view('data.lecturers.lecturer');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $areas = Area::get();
        $positions = Position::get();
        $ranks = Rank::get();
        return view('data.lecturers.lecturer-create', compact('areas', 'positions', 'ranks'));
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
            $validator = Validator::make($request->all(), [
                'name' => 'required|unique:users',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->with(['message' => 'Username telah digunakan', 'status' => 'failed']);
            }

            $fileName = '';
            if ($request->hasFile('image')) {
                $uploadHelper = new UploadHelper;
                $fileName = $uploadHelper->uploadFile($request->file('image'), $request->get('name'),
                    'img/avatars');
            }

            $user = User::create([
                'name' => $request->get('name'),
                'full_name' => $request->get('full_name'),
                'email' => $request->get('email'),
                'password' => Hash::make('123456'),
                'image' => $fileName,
            ]);
            $user->roles()->attach([Role::getRoleId('Dosen')]);

            $lecturer = $user->lecturer()->create($request->all());
            $lecturer->areas()->attach($request->get('areas'));

            DB::commit();
            return redirect()->route('dosen.index')->with([
                'message' => "Dosen berhasil ditambahkan.",
                'status' => 'success']);

        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with([
                'message' => "Terjadi kesalahan dalam sistem {$e->getMessage()}",
                'status' => 'failed']);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Lecturer  $lecturer
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $lecturer = Lecturer::with(['user', 'areas'])->findOrFail($id);
        return response()->json(['data' => $lecturer]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Lecturer  $lecturer
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $areas = Area::get();
        $positions = Position::get();
        $ranks = Rank::get();
        $lecturer = Lecturer::with(['user', 'areas'])->findOrFail($id);
        $areaOfInterests = $lecturer->areaOfInterests();
        return view('data.lecturers.lecturer-edit', compact('lecturer', 'areaOfInterests', 'areas', 'positions', 'ranks'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Lecturer  $lecturer
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $fileName = $request->get('old_image');
            if ($request->hasFile('image')) {
                $uploadHelper = new UploadHelper;
                $uploadHelper->deleteFile($fileName);
                $fileName = $uploadHelper->uploadFile($request->file('image'), $request->get('name'),
                    'img/avatars');
            }

            $lecturer = Lecturer::findOrFail($id);
            $lecturer->areas()->sync($request->get('areas'));
            $lecturer->user()->update([
                'name' => $request->get('name'),
                'full_name' => $request->get('full_name'),
                'email' => $request->get('email'),
                'image' => $fileName,
            ]);

            $lecturer->update($request->all());

            DB::commit();
            return redirect()->route('dosen.index')->with([
                'message' => "Dosen berhasil diperbaharui.",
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
     * @param  \App\Models\Lecturer  $lecturer
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $lecturer = Lecturer::findOrFail($id);

        $isActivated = 0;
        if ($lecturer->is_activated == 0) $isActivated = 1;

        $lecturer->user()->update(['is_activated' => $isActivated]);
    }
}
