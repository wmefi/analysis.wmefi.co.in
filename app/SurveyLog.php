<?php

namespace App;

use Spatie\Activitylog\Contracts\Activity;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

trait SurveyLog {
    protected static $logAttributesToIgnore = ['created_by', 'updated_by', 'deleted_by'];
    protected $srv_section = [
        'App\User' => 1,
        'App\MapSurvey' => 2,
        'App\SurveyAnswers' => 3
    ];

    public function tapActivity(Activity $activity, string $eventName) {
        
        if ($eventName == "created")
            $event = 1;
        else if ($eventName == "updated") {
            $event = 2;
        } else if ($eventName == "deleted")
            $event = 3;
        
        $activity->activity_no = $event;
        $activity->subject_no = $this->srv_section[$activity->subject_type];
        $activity->guid = strtoupper((string) Str::uuid());
        $activity->ip_address = $_SERVER['REMOTE_ADDR'];
        $activity->user_agent = $_SERVER['HTTP_USER_AGENT'];
    }

    protected static function boot() {

        parent::boot();

        static::creating(function ($model) {
            // $model->created_by = auth()->user()->id;
        });

        static::updating(function ($model) {
            // $model->updated_by = auth()->user()->id;
        });
        static::deleting(function ($model) {
            // $model->deleted_by = auth()->user()->id;
            // $model->save();
        });
    }

}
