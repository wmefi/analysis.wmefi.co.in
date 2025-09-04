<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LoginActivityLog extends Model {

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $table = 'login_activity_log';
    protected $primaryKey = 'id';
    protected $fillable = [
        'user_id', 'log_name', 'description', 'activity_guid', 'subject_type', 'login_datetime', 'logout_datetime', 'ip_address', 'user_agent',
        'created_at', 'updated_at', 'deleted_at', 'created_by', 'updated_by', 'deleted_by'
    ];
    
    public $timestamps = true;
    
    public function fullname()
    {
        return $this->hasOne('App\User', 'id', 'user_id');
    }
}
