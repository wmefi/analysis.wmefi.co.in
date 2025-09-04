<?php

namespace App;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model {

    use SurveyLog;

    protected $table = "activity_log";
    protected $primaryKey = 'id';
    
    protected $fillable = [
        'guid', 'log_name', 'description', 'activity_no', 'subject_id', 'subject_type', 'subject_no',
        'causer_id', 'causer_type', 'properties','ip_address', 'user_agent', 'created_at', 'updated_at'
    ];

    public function getUser() {
        return $this->hasOne('App\User', 'id', 'causer_id');
    }
}