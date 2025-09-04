<?php

namespace App\Exports;

use App\ClientDetails;
use App\MapSurvey;
use App\SurveyAnswers;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use App\SurveyDetails;
use Illuminate\Support\Facades\DB;

class SurveyCompletedExport implements FromView, ShouldAutoSize
{

    private $post;

    public function __construct($post)
    {
        $this->post = $post;
    }

    public function view(): View
    {
        $from = date('Y-m-d H:i:s', strtotime(str_replace("T", " ", $this->post['start_date'])));
        $to = date('Y-m-d H:i:s', strtotime(str_replace("T", " ", $this->post['end_date'])));

        $q_users = SurveyAnswers::join('tbl_survey_mapping', function ($join) {
            $join->on('tbl_survey_answers.user_id', '=', 'tbl_survey_mapping.user_id')
            ->where('tbl_survey_mapping.survey_status', '=', 'complete')
            ->on('tbl_survey_answers.survey_id', '=', 'tbl_survey_mapping.survey_id');
        })->whereBetween('tbl_survey_answers.survey_end_date', [$from, $to])
            ->orderBy('tbl_survey_answers.survey_end_date', 'asc')
            ->get();

        $questions = json_decode(SurveyDetails::all()->first()->questions, true);
        $q_cnt = count($questions);

        return view('admin.manage_survey_details.exportSurveysCompleted', ['questions' => $questions, 'q_users' => $q_users, 'q_cnt' => $q_cnt]);
    }
}
