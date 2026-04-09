<?php

namespace App\Http\Controllers\Pkl;

use App\Helpers\UploadHelper;
use App\Models\Notification;
use App\Models\NotificationUser;
use App\Models\Pkl\Assessment;
use App\Models\Pkl\Examiner;
use App\Models\Pkl\MemberAssessment;
use App\Models\Pkl\NewsReport;
use App\Models\Pkl\NewsReportExaminerSignature;
use App\Models\Pkl\Revision;
use App\Models\Pkl\SeminarResult;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AssessmentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $examinations = Examiner::whereHas('pkl', function (Builder $query) {
            $query->whereHas('seminar', function (Builder $query) {
                $query->where('date', '<=', date('Y-m-d'))->where('is_finished', 0);
            });
        })
        ->with(['pkl' => function ($query) {
            $query->with(['seminar' => function ($query){
                $query->with(['newsReport', 'seminarPlace', 'seminarHour']);
            }, 'members']);
        }])
        ->where('lecturer_id', Auth::user()->lecturer->id)->get();

        return $request->ajax() ? response()->json(['data' => $examinations]) : view('pkl.assessments.assessment');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($examinerId)
    {
        $examiner = Examiner::with(['pkl' => function ($query) {
            $query->with(['seminar.newsReport', 'members', 'examiners.lecturer.user']);
        }])
        ->findOrFail($examinerId);

        return view('pkl.assessments.assessment-create', compact('examiner'));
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
            Revision::create($request->all());
            Assessment::create($request->all());

            $newsReport = NewsReport::findOrFail($request->get('pkl_news_report_id'));

            foreach($newsReport->seminar->pkl->members as $index => $member) {
                MemberAssessment::create([
                    'task_score' => $request->get('task_scores')[$index],
                    'role_score' => $request->get('role_scores')[$index],
                    'pkl_member_id' => $member->id,
                    'pkl_examiner_id' => $request->get('pkl_examiner_id'),
                    'pkl_news_report_id' => $request->get('pkl_news_report_id'),
                ]);
            }

            if ($request->hasFile('signature_file')) {
                $uploadHelper = new UploadHelper;
                $fileName = $uploadHelper->uploadFile($request->file('signature_file'), 'ttd',
                    'file/' . Auth::user()->name);

                NewsReportExaminerSignature::create([
                    'pkl_news_report_id' => $request->get('pkl_news_report_id'),
                    'pkl_examiner_id' => $request->get('pkl_examiner_id'),
                    'signature_file' => $fileName
                ]);
            }

            DB::commit();
            return redirect()->route('penilaian-pkl.index')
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
        $detailAssessment = Examiner::with(['memberAssessments.member.student.user', 'assessment', 'revision'])
        ->findOrFail($examinerId);

        return response()->json(['data' => $detailAssessment]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($examinerId)
    {
        $examiner = Examiner::with(['pkl' => function ($query) {
            $query->with(['seminar.newsReport', 'members', 'examiners.lecturer.user']);
        }])
        ->findOrFail($examinerId);

        $seminarResults = SeminarResult::get();

        return view('pkl.assessments.assessment-edit', compact('examiner', 'seminarResults'));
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
            return redirect()->route('penilaian-pkl.index')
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
