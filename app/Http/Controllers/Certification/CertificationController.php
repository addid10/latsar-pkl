<?php

namespace App\Http\Controllers\Certification;

use App\Models\Certification\Certification;
use App\Models\Certification\Type;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CertificationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $certifications = Certification::with('type')->where('is_activated', 1)->get();
        return $request->ajax() ? response()->json(['data' => $certifications]) : view('certifications.certifications.certification');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $types = Type::where('is_activated', 1)->get();
        return view('certifications.certifications.certification-create', compact('types'));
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
            Certification::create($request->all());

            return redirect()->route('sertifikasi.index')->with([
                'message' => "Sertifikasi berhasil ditambahkan.",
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
        $certification = Certification::with('type')->findOrFail($id);
        return response()->json(['certification' => $certification]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $types = Type::where('is_activated', 1)->get();
        $certification = Certification::findOrFail($id);
        return view('certifications.certifications.certification-edit', compact('certification', 'types'));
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
            Certification::findOrFail($id)->update($request->all());

            return redirect()->route('sertifikasi.index')->with([
                'message' => "Sertifikasi berhasil diperbaharui.",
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
            Certification::findOrFail($id)->update(['is_activated' => 0]);

            return response()->json([
                'message' => "Sertifikasi berhasil dihapus.",
                'status' => 'success']);

        } catch (Exception $e) {
            return response()->json([
                'message' => "Terjadi kesalahan dalam sistem {$e->getMessage()}",
                'status' => 'failed']);
        }
    }
}
