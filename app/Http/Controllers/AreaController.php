<?php

namespace App\Http\Controllers;

use App\Models\Area;
use Illuminate\Http\Request;

class AreaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $areas = Area::get();
        return $request->ajax() ? response()->json(['data' => $areas]) : view('data.areas.area');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('data.areas.area-create');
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
            $area = Area::create($request->all());

            return redirect()->route('bidang-keahlian.index')->with([
                'message' => "Bidang keahlian berhasil ditambahkan.",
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
        $area = Area::findOrFail($id);
        return view('data.areas.area-edit', compact('area'));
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
            $area = Area::findOrFail($id)->update($request->all());

            return redirect()->route('bidang-keahlian.index')->with([
                'message' => "Bidang keahlian berhasil diperbaharui.",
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
        $area = Area::findOrFail($id);
        $area->delete();
    }
}
