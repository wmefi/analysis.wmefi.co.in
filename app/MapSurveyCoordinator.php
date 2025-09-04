<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MapSurveyCoordinator extends Model
{
    use SoftDeletes;
    protected $table = 'tbl_survey_coordinators'; 
    
    protected $dates = ['deleted_at'];
    protected $fillable = [
        'cid','survey_id'
    ];

    public function getUser()
    {
        return $this->hasOne('App\Admin','id','cid');
    }

    public function getSurvey()
    {
        return $this->hasOne('App\SurveyDetails','survey_id','survey_id');
    }
    
}
