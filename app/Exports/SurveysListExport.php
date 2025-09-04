<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use App\SurveyDetails;

class SurveysListExport implements FromView,ShouldAutoSize {

    public function view(): View {

        $surveyData = SurveyDetails::get();
        return view('admin.manage_survey_details.surveysListExport', ['surveyData'=> $surveyData]);
    }
}
