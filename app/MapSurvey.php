<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;


class MapSurvey extends Model {

    use SoftDeletes;
    use LogsActivity, SurveyLog;

    protected $guard = 'admin';
    protected $table = 'tbl_survey_mapping';
    protected $primaryKey = 'id';
    protected $dates = ['deleted_at'];
    protected $fillable = [
        'user_id','survey_id','survey_status', 'payment_status','payment_date','amount', 'utr','tds','amount_transferred',
        'bank_name','mail_sent', 'payment_approved', 'approval_date', 'approved_by', 'created_at', 'updated_at', 'deleted_at', 'created_by', 'updated_by', 'deleted_by',
        'signature','rbm_mobile', 'abm_mobile', 'activity_no', 'flm_mobile', 'slm_mobile', 'tlm_mobile', 'ip_address', 'user_agent', 'skip_sign'
    ];
    
    public function getUser() {
        return $this->hasOne('App\User', 'id', 'user_id');
    }
    public function getSurveys() {
        return $this->belongsTo('App\SurveyDetails', 'survey_id', 'survey_id');
    }
    
    public function getDrName() {
        return $this->belongsTo('App\User', 'id', 'user_id');
    }
    
    protected static $logFillable = true;
    protected static $logOnlyDirty = true;
    protected static $submitEmptyLogs = false;

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

}