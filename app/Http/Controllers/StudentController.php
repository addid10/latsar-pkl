<?php

namespace App\Http\Controllers;

use App\Helpers\UploadHelper;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $students = Student::with('user')->get();
        return $request->ajax() ? response()->json(['data' => $students]) : view('data.students.student');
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
     * @param  \App\Models\Student  $student
     * @return \Illuminate\Http\Response
     */
    public function show(Student $student)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Student  $student
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $student = Student::with('user')->findOrFail($id);
        return view('data.students.student-edit', compact('student'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Student  $student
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

            $student = Student::findOrFail($id);
            $student->user()->update([
                'name' => $request->get('name'),
                'full_name' => $request->get('full_name'),
                'email' => $request->get('email'),
                'image' => $fileName,
            ]);

            $student->update($request->all());

            DB::commit();
            return redirect()->route('mahasiswa.index')->with([
                'message' => "Mahasiswa berhasil diperbaharui.",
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
     * @param  \App\Models\Student  $student
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $student = Student::findOrFail($id);

        $isActivated = 0;
        if ($student->is_activated == 0) $isActivated = 1;

        $student->user()->update(['is_activated' => $isActivated]);
    }
}
