<?php

namespace App\Exports;

use App\SurveyAnswers;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use App\SurveyDetails;

class SetPasswordExport implements FromView,ShouldAutoSize {

    private $post;

    public function __construct($pass_arr) {
        $this->post = $pass_arr;
    }

    public function view(): View { 
        return view('admin.manage_survey_details.exportSetPassword', ['pass_arr' => $this->post]);
    }

}
