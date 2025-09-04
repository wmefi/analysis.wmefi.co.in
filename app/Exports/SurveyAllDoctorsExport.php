<?php

namespace App\Exports;

use App\SurveyAnswers;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use App\SurveyDetails;
use App\MapSurvey;

class SurveyAllDoctorsExport implements FromView,ShouldAutoSize {

    private $post;

    public function __construct($post) {
        $this->post = $post;
    }

    public function view(): View {

        $survey_id = $this->post['survey_id1'];
        
        $all_mapped_users = MapSurvey::where('tbl_survey_mapping.survey_id', $survey_id)
                                ->join('tbl_users', 'tbl_survey_mapping.user_id', '=', 'tbl_users.id')
                                ->select('tbl_survey_mapping.*', 'tbl_users.name', 'tbl_users.email',
                                        'tbl_users.address', 'tbl_users.pan_no', 'tbl_users.registration_complete',
                                        'tbl_users.state', 'tbl_users.city', 'tbl_users.mci_no',)
                                ->get();
        return view('admin.manage_survey_details.exportAllDoctorsSurvey', ['all_mapped_users'=> $all_mapped_users]);
    }

}
