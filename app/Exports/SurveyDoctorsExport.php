<?php

namespace App\Exports;

use App\SurveyAnswers;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use App\SurveyDetails;

class SurveyDoctorsExport implements FromView,ShouldAutoSize {

    private $post;

    public function __construct($post) {
        $this->post = $post;
    }

    public function view(): View {

        $query = array();
        $from = date('Y-m-d 00:00:00', strtotime($this->post['start_date']));
        $to = date('Y-m-d 23:59:59', strtotime($this->post['end_date']));

//        $from = strtotime($this->post['start_date']);
//        $to = strtotime($this->post['to']);
        $survey_id = $this->post['survey_id'];

        if ($this->post['start_date'] != '' && $this->post['end_date'] != '') {
            $q_users = SurveyAnswers::where('tbl_survey_answers.survey_id', $this->post['survey_id'])
                                    ->whereBetween('tbl_survey_answers.survey_start_date', [$from, $to])
                                    ->join('tbl_survey_mapping',function($join) use($survey_id){
                                        $join->on('tbl_survey_answers.user_id', '=', 'tbl_survey_mapping.user_id')
                                        ->where('tbl_survey_mapping.survey_status', '=', 'complete')
                                        ->where('tbl_survey_mapping.survey_id', '=', $survey_id );
                                    })
                                    ->orderBy('tbl_survey_answers.survey_end_date', 'asc')
                                    ->get();

        } else if ($this->post['start_date'] != '' && $this->post['end_date'] == '') {
            $to = date('Y-m-d 23:59:59', strtotime($this->post['start_date']));
            $q_users = SurveyAnswers::where('tbl_survey_answers.survey_id', $this->post['survey_id'])
                                    ->whereBetween('tbl_survey_answers.survey_start_date', [$from, $to])
                                    ->join('tbl_survey_mapping',function($join) use($survey_id){
                                        $join->on('tbl_survey_answers.user_id', '=', 'tbl_survey_mapping.user_id')
                                        ->where('tbl_survey_mapping.survey_status', '=', 'complete')
                                        ->where('tbl_survey_mapping.survey_id', '=', $survey_id );
                                    })
                                    ->orderBy('tbl_survey_answers.survey_end_date', 'asc')
                                    ->get();
        } 
        else if ($this->post['start_date'] == '' && $this->post['end_date'] != '') {
            $from = date('Y-m-d 00:00:00', strtotime($this->post['end_date']));
            $q_users = SurveyAnswers::where('tbl_survey_answers.survey_id', $this->post['survey_id'])
                                    ->whereBetween('tbl_survey_answers.survey_start_date', [$from, $to])
                                    ->join('tbl_survey_mapping',function($join) use($survey_id){
                                        $join->on('tbl_survey_answers.user_id', '=', 'tbl_survey_mapping.user_id')
                                        ->where('tbl_survey_mapping.survey_status', '=', 'complete')
                                        ->where('tbl_survey_mapping.survey_id', '=', $survey_id );
                                    })
                                    ->orderBy('tbl_survey_answers.survey_end_date', 'asc')
                                    ->get();
        } else {
            
            $q_users = SurveyAnswers::where('tbl_survey_answers.survey_id', $this->post['survey_id'])
                                    ->join('tbl_survey_mapping',function($join) use($survey_id){
                                        $join->on('tbl_survey_answers.user_id', '=', 'tbl_survey_mapping.user_id')
                                        ->where('tbl_survey_mapping.survey_status', '=', 'complete')
                                        ->where('tbl_survey_mapping.survey_id', '=', $survey_id );
                                    })
                                    ->orderBy('tbl_survey_answers.survey_end_date', 'asc')
                                    ->get();

            // $q_users = SurveyAnswers::where('survey_id', $this->post['survey_id'])->get();
        }

        $questions = json_decode(SurveyDetails::where('survey_id', $this->post['survey_id'])->first()->questions, true);
        $q_cnt = count($questions);
        
        return view('admin.manage_survey_details.exportSurveyDoctors', ['questions' => $questions, 'q_users' => $q_users,'q_cnt' => $q_cnt]);
    }

}
