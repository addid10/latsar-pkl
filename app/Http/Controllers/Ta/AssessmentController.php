<?php

namespace App\Http\Controllers\Ta;

use App\Helpers\UploadHelper;
use App\Models\Notification;
use App\Models\NotificationUser;
use App\Models\Ta\Assessment;
use App\Models\Ta\Examiner;
use App\Models\Ta\NewsReport;
use App\Models\Ta\NewsReportExaminerSignature;
use App\Models\Ta\NewsReportValidation;
use App\Models\Ta\Revision;
use App\Models\Ta\Status;
use App\Models\Ta\Seminar;
use App\Models\Ta\SeminarResult;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AssessmentController extends Controller
{
    /**
     * Display a listing of the examiner's examinations.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $examinations = Examiner::whereHas('log', function (Builder $query) {
            $query->whereHas('seminar', function (Builder $query) {
                $query->where('date', '<=', date('Y-m-d'))->where('is_finished', 0);
            });
        })
        ->with(['log' => function ($query) {
            $query->with(['seminar' => function ($query){
                $query->with(['newsReport', 'seminarPlace', 'seminarHour']);
            }, 'ta.student.user', 'status']);
        }])
        ->where('lecturer_id', Auth::user()->lecturer->id)->get();

        // dd($examinations);

        return $request->ajax() ? response()->json(['data' => $examinations]) : view('ta.assessments.assessment');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($examinerId)
    {
        $examiner = Examiner::with(['log' => function ($query) {
            $query->with(['seminar.newsReport', 'status', 'ta.student.user', 'examiners.lecturer.user']);
        }])
        ->findOrFail($examinerId);

        return view('ta.assessments.assessment-create', compact('examiner'));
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
            if ($request->examiner_role == "Penguji 3" || $request->examiner_role == "Penguji 4") {
                Revision::create($request->all());
            }
            Assessment::create($request->all());

            if ($request->hasFile('signature_file')) {
                $uploadHelper = new UploadHelper;
                $fileName = $uploadHelper->uploadFile($request->file('signature_file'), 'ttd',
                    'file/' . Auth::user()->name);

                NewsReportExaminerSignature::create([
                    'ta_news_report_id' => $request->get('ta_news_report_id'),
                    'ta_examiner_id' => $request->get('ta_examiner_id'),
                    'signature_file' => $fileName
                ]);
            }

            DB::commit();
            return redirect()->route('penilaian.index')
                ->with(['message' => "Berhasil melakukan penilaian.", 'status' => 'success']);
        } catch (Throwable $e) {
            DB::rollBack();
            return redirect()->back()->with(['message' => "Terjadi Kesalahan Dalam Sistem {$e->getMessage()}", 'status' => 'failed']);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($examinerId)
    {
        $revision = Examiner::with('revision')->findOrFail($examinerId);

        return response()->json(['data' => $revision]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($examinerId)
    {
        $examiner = Examiner::with(['log' => function ($query) {
            $query->with(['seminar.newsReport', 'status', 'ta.student.user', 'examiners.lecturer.user']);
        }])
        ->findOrFail($examinerId);

        $seminarResults = SeminarResult::where('ta_status_id', $examiner->log->ta_status_id)->get();

        return view('ta.assessments.assessment-edit', compact('examiner', 'seminarResults'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $newsReportId)
    {
        DB::beginTransaction();
        try {
            NewsReport::findOrFail($newsReportId)->update($request->all());

            DB::commit();
            return redirect()->route('penilaian.index')
                ->with(['message' => "Berhasil menentukan hasil seminar.", 'status' => 'success']);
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
        //
    }
}
