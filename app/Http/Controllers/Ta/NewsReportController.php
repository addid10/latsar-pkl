<?php

namespace App\Http\Controllers\Ta;

use App\Models\Ta\NewsReport;
use App\Models\Ta\Seminar;
use App\Models\Ta\SeminarResult;
use App\Models\User;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use PhpOffice\PhpWord\Element\Table;
use PhpOffice\PhpWord\TemplateProcessor;

class NewsReportController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($seminarId)
    {
        $newsReportStatus = Seminar::with(['log.examiners' => function ($query) {
            $query->with(['assessment', 'lecturer.user']);
        }, 'log.ta.student.user', 'newsReport' => function ($query) {
            $query->with(['assessments', 'seminarResult']);
        }])->find($seminarId);
        return response()->json(['data' => $newsReportStatus]);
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
        $newsReport = NewsReport::with(['seminar' => function ($query) {
            $query->with(['log' => function ($query) {
                $query->with([
                    'examiners' => function ($query) {
                        $query->with(['revision', 'lecturer.user']);
                    }, 'status', 'ta.student.user']);
            }, 'seminarPlace', 'seminarHour']);
        }, 'seminarResult'])->find($id);

        // Department Coordinator
        $departmentCoordinator = User::getDepartmentCoordinator();

        $templateFile = 'templates/berita-acara-seminar.docx';
        if($newsReport->seminar->log->status->name == 'Tugas Akhir') $templateFile = 'templates/berita-acara-sidang.docx';

        $templateProcessor = new TemplateProcessor(asset($templateFile));

        // Revisions
        $revisions = new Table();
        $fontStyle = array('name' => 'Times New Roman', 'bold' => false, 'size' => 12);

        foreach ($newsReport->seminar->log->examiners as $examiner) {
            $revisions->addRow();
            $revisions->addCell()->addText($examiner->revision->content ?? '' . '<w:br/>', $fontStyle);
        }
        $templateProcessor->setComplexBlock('revisions', $revisions);

        // Assessments & Signatures
        foreach ($newsReport->seminar->log->examiners as $index => $examiner) {
            $templateProcessor->setValue('examiner_name#' . $index+1, $examiner->lecturer->user->full_name);
            $templateProcessor->setValue('examiner_nip#' . $index+1, $examiner->lecturer->nip);
            $templateProcessor->setValue('examiner_role#' . $index+1, $examiner->role);

            $templateProcessor->setValue('presentation_score#' . $index+1, $examiner->assessment->presentation ?? '');
            $templateProcessor->setValue('answer_accuracy_score#' . $index+1, $examiner->assessment->answer_accuracy ?? '');
            $templateProcessor->setValue('answer_technique_score#' . $index+1, $examiner->assessment->answer_technique ?? '');
            $templateProcessor->setValue('literature_score#' . $index+1, $examiner->assessment->literature ?? '');
            $templateProcessor->setValue('score#' . $index+1, $examiner->score ?? '');
            $templateProcessor->setValue('description#' . $index+1, $examiner->assessment->description ?? '');

            if (empty($examiner->signature_file)) {
                $templateProcessor->setValues([
                    'examiner_signature#' . $index+1 => '<w:br/><w:br/>',
                    'large_examiner_signature#' . $index+1 => '<w:br/><w:br/>',
                ]);
            } else {
                $templateProcessor->setImageValue('examiner_signature#' . $index+1,
                array('path' => $examiner->signature_file, 'width' => 40, 'height' => 40, 'ratio' => true));

                $templateProcessor->setImageValue('large_examiner_signature#' . $index+1,
                array('path' => $examiner->signature_file, 'width' => 60, 'height' => 60, 'ratio' => true));
            }
        }

        // General
        $templateProcessor->setValues([
            'nim' => $newsReport->seminar->log->ta->student->nim,
            'full_name' => $newsReport->seminar->log->ta->student->user->full_name,
            'title' => strip_tags($newsReport->seminar->log->ta->title),
            'news_report_date' => $newsReport->news_report_date,
            'date_convert' => $newsReport->date_convert,
            'time' => $newsReport->seminar->seminarHour->name . ' WITA',
            'place' => $newsReport->seminar->seminarPlace->name,
            'seminar_result' => $newsReport->seminarResult->name ?? '',
            'department_coordinator_name' => $departmentCoordinator->full_name,
            'department_coordinator_nip' => $departmentCoordinator->lecturer->nip,
            'conclusion' => $newsReport->is_passed === 1 ? 'LULUS' : 'TIDAK LULUS',
            'average_score' => $newsReport->average_score,
            'score_order' => $newsReport->score_order,
            'grade' => $newsReport->grade,
        ]);

        header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessing‌​ml.document');
        header('Content-Disposition: attachment; filename="Berita Acara ' . $newsReport->seminar->log->status->name .' '. $newsReport->seminar->log->ta->student->user->full_name. '.docx"');

        $templateProcessor->saveAs('php://output');

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $newsReport = NewsReport::findOrFail($id);
        return view('ta.news-reports.news-report-edit', compact('newsReport'));
    }

    public function editResult($id)
    {
        $newsReport = NewsReport::findOrFail($id);
        $seminarResults = SeminarResult::where('ta_status_id', $newsReport->seminar->log->ta_status_id)->get();
        return view('ta.news-reports.news-report-result-edit', compact('newsReport', 'seminarResults'));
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
            NewsReport::findOrFail($id)->update($request->all());

            return redirect()->route('data.jadwal-seminar.index')
                ->with(['message' => "Berhasil memperbaharui nilai.", 'status' => 'success']);
        } catch (Throwable $e) {
            return redirect()->back()->with(['message' => "Terjadi Kesalahan Dalam Sistem {$e->getMessage()}", 'status' => 'failed']);
        }
    }

    public function updateResult(Request $request, $id)
    {
        try {
            NewsReport::findOrFail($id)->update($request->all());

            return redirect()->back()
                ->with(['message' => "Berhasil memperbaharui hasil seminar.", 'status' => 'success']);
        } catch (Throwable $e) {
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
