<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
//use Spatie\Activitylog\Traits\LogsActivity;
class SurveyDetails extends Model
{
    use SoftDeletes;
    protected $guard = 'admin';
    
    protected $table = 'tbl_survey_details';
    protected $primaryKey = 'survey_id';
    protected $dates = ['deleted_at'];
    protected $fillable = [
       'token','survey_guid','survey_name', 'questions','survey_description','created_at','updated_at','deleted_at','created_by','updated_by','deleted_by',
        'survey_start_date','survey_end_date'
        
    ];
    


//    protected static $logFillable = true;
//    protected static $logOnlyDirty = true;
//    protected static $submitEmptyLogs = false;

    
   

}
