<?php

namespace App\Http\Controllers\Pkl;

use App\Helpers\GradeHelper;
use App\Models\AcademicYear;
use App\Models\Pkl\NewsReport;
use App\Models\Pkl\Seminar;
use App\Models\User;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use PhpOffice\PhpWord\Element\Table;
use PhpOffice\PhpWord\SimpleType\JcTable;
use PhpOffice\PhpWord\Style\Table as TableStyle;
use PhpOffice\PhpWord\TemplateProcessor;
use Illuminate\Http\Request;

class NewsReportController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $newsReportStatus = Seminar::with(['pkl.examiners' => function ($query) {
            $query->with(['assessment', 'lecturer.user']);
        }, 'pkl.members', 'newsReport.assessments'])->find($request->get('seminar_id'));
        return response()->json(['newsReportStatus' => $newsReportStatus]);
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
        $newsReport = NewsReport::with(['seminar' => function ($query) {
            $query->with(['pkl' => function ($query) {
                $query->with([
                    'examiners' => function ($query) {
                        $query->with(['revision', 'lecturer.user', 'assessment', 'memberAssessments']);
                    }, 'members']);
            }, 'seminarPlace', 'seminarHour']);
        }, 'seminarResult'])->find($id);

        // Department Coordinator
        $departmentCoordinator = User::getDepartmentCoordinator();

        $templateFile = 'templates/berita-acara-pkl.docx';
        $templateProcessor = new TemplateProcessor(asset($templateFile));

        // Revisions
        $revisions = new Table([
            'alignment' => JcTable::CENTER,
            'layout' => TableStyle::LAYOUT_FIXED,
            'width' => 100 * 50
        ]);
        $fontStyle = array('name' => 'Times New Roman', 'bold' => false, 'size' => 12);

        foreach ($newsReport->seminar->pkl->examiners as $examiner) {
            $revisions->addRow();
            $revisions->addCell(10000)->addText($examiner->lecturer->user->full_name ?? '', $fontStyle);
            $revisions->addRow();
            $revisions->addCell(10000)->addText($examiner->revision->content ?? '' . '<w:br/><w:br/>', $fontStyle);
            $revisions->addRow();
            $revisions->addCell(10000)->addTextBreak();
        }
        $templateProcessor->setComplexBlock('revisions', $revisions);

        // Assessments & Signatures
        foreach ($newsReport->seminar->pkl->examiners as $index => $examiner) {
            $templateProcessor->setValue('examiner_name#' . $index+1, $examiner->lecturer->user->full_name ?? '');
            $templateProcessor->setValue('examiner_nip#' . $index+1, $examiner->lecturer->nip ?? '');
            $templateProcessor->setValue('examiner_role#' . $index+1, $examiner->role ?? '');

            $templateProcessor->setValue('solution_score#' . $index+1, $examiner->assessment->solution ?? '');
            $templateProcessor->setValue('literature_score#' . $index+1, $examiner->assessment->literature ?? '');
            $templateProcessor->setValue('presentation_score#' . $index+1, $examiner->assessment->presentation ?? '');

            if (empty($examiner->signature_file)) {
                $templateProcessor->setValues([
                    'examiner_signature#' . $index+1 => '<w:br/><w:br/>',
                    'large_examiner_signature#' . $index+1 => '<w:br/><w:br/>',
                ]);
            } else {
                $templateProcessor->setImageValue('examiner_signature#' . $index+1,
                array('path' => $examiner->signature_file, 'width' => 40, 'height' => 40, 'ratio' => true));

                $templateProcessor->setImageValue('large_examiner_signature#' . $index+1,
                array('path' => $examiner->signature_file, 'width' => 80, 'height' => 80, 'ratio' => true));
            }
        }

        // Members
        foreach ($newsReport->seminar->pkl->members as $index => $member) {
            $finalScore = ($member->individual_score * 0.5) + ($newsReport->group_score * 0.5);

            $gradeHelper = new GradeHelper;
            $grade = $gradeHelper->convertToGrade($finalScore);

            $templateProcessor->setValue('member_name#' . $index+1, $member->full_name ?? '');
            $templateProcessor->setValue('member_role#' . $index+1, $member->memberRole->name ?? '');
            $templateProcessor->setValue('individual_score#' . $index+1, $member->individual_score);
            $templateProcessor->setValue('average_score#' . $index+1, $finalScore ?? '');
            $templateProcessor->setValue('grade#' . $index+1, $grade ?? '');

            foreach ($member->memberAssessments->sortBy('examiner_role_level') as $key => $memberAssessment) {
                $templateProcessor->setValue('member#' . $index+1 . '_task_score#' . $key+1, $memberAssessment->task_score ?? '');
                $templateProcessor->setValue('member#' . $index+1 . '_role_score#' . $key+1, $memberAssessment->role_score ?? '');
            }
        }

        $lastMember = 3;
        if (count($newsReport->seminar->pkl->members) < 3) {
            $templateProcessor->setValue('member_name#' . $lastMember, '');
            $templateProcessor->setValue('member_role#' . $lastMember, '');
            $templateProcessor->setValue('individual_score#' . $lastMember, '');
            $templateProcessor->setValue('average_score#' . $lastMember, '');
            $templateProcessor->setValue('grade#' . $lastMember, '');

            for ($examinerNumber = 0; $examinerNumber < 3; $examinerNumber++) {
                $templateProcessor->setValue('member#' . $lastMember . '_task_score#' . $examinerNumber+1, '');
                $templateProcessor->setValue('member#' . $lastMember . '_role_score#' . $examinerNumber+1, '');
            }
        }

        $monthNow = Carbon::now()->month;
        $semester = $monthNow > 6 ? "Genap" : "Ganjil";

        // General
        $templateProcessor->setValues([
            'student_leader_name' => $newsReport->seminar->pkl->student_leader->full_name,
            'title' => strip_tags($newsReport->seminar->pkl->title),
            'news_report_date' => $newsReport->news_report_date,
            'date_convert' => $newsReport->date_convert,
            'time' => $newsReport->seminar->seminarHour->name . ' WITA',
            'place' => $newsReport->seminar->seminarPlace->name,
            'seminar_result' => $newsReport->seminarResult->name ?? '',
            'department_coordinator_name' => $departmentCoordinator->full_name,
            'department_coordinator_nip' => $departmentCoordinator->lecturer->nip,
            'group_score' => $newsReport->group_score,
            'academic_year' => AcademicYear::getActiveAcademicYearName(),
            'semester' => $semester
        ]);

        header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessing‌​ml.document');
        header('Content-Disposition: attachment; filename="Berita Acara PKL Kelompok '. $newsReport->seminar->pkl->student_leader->full_name. '.docx"');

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
        //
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
