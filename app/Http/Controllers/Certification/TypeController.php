<?php

namespace App\Http\Controllers\Certification;

use App\Models\Certification\Type;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TypeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $types = Type::where('is_activated', 1)->get();
        return $request->ajax() ? response()->json(['data' => $types]) : view('certifications.types.type');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('certifications.types.type-create');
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
            $type = Type::create($request->all());

            return redirect()->route('jenis-sertifikasi.index')->with([
                'message' => "Jenis sertifikasi berhasil ditambahkan.",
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
        $type = Type::findOrFail($id);
        return view('certifications.types.type-edit', compact('type'));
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
            $type = Type::findOrFail($id)->update($request->all());

            return redirect()->route('jenis-sertifikasi.index')->with([
                'message' => "Jenis sertifikasi berhasil diperbaharui.",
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
            $type = Type::findOrFail($id)->update(['is_activated' => 0]);

            return response()->json([
                'message' => "Jenis sertifikasi berhasil dihapus.",
                'status' => 'success']);

        } catch (Exception $e) {
            return response()->json([
                'message' => "Terjadi kesalahan dalam sistem {$e->getMessage()}",
                'status' => 'failed']);
        }
    }
}
