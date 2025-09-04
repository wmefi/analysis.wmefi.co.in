<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;

class SurveyAnswers extends Model
{
    use SoftDeletes;
    use LogsActivity, SurveyLog;
    
    protected $guard = 'admin';
    
    protected $table = 'tbl_survey_answers';
    protected $primaryKey = 'id';
    protected $dates = ['deleted_at'];
    protected $fillable = [
       'user_id', 'survey_id', 'questions_answers','survey_status', 
       'survey_start_date','survey_end_date','created_at','updated_at','deleted_at','created_by','updated_by','deleted_by'
        
    ];

    protected static $logFillable = true;
    protected static $logOnlyDirty = true;
    protected static $submitEmptyLogs = false;

    public function getUser()
    {
        return $this->hasOne('App\User','id','user_id');
    }
    
    public function getSurveyName()
    {
        return $this->hasOne('App\SurveyDetails','survey_id','survey_id');
    }
    
}
