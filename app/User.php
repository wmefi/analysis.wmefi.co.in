<?php

namespace App;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;

class User extends Authenticatable
{
    use Notifiable;
    use SoftDeletes;
    use LogsActivity, SurveyLog;
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $table = 'tbl_users';
    protected $primaryKey = 'id';
    protected $fillable = [
        'name', 'email','token','registration_complete','password','mobile','address','state','city','pincode','mci_no','profession',
        'specialty','degree','diploma','pg_degree','pan_no','agree','gender',
        'diplomate','superspeciality','answers','bank_name','account_no',
        'branch','ifsc_code','survey_start_date','survey_end_date','payment','gst','gst_in',
        'name_in_bank','pan_copy','cancelled_cheque','visiting_card','registration_complete','ask_password',
        'gst_invoice', 'optional_doc'
    ];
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
    
    public function getCity()
    {
        return $this->hasOne('App\City','city_id','city');
    }
}
