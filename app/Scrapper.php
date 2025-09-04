<?php
namespace App;
use Illuminate\Database\Eloquent\Model;

class Scrapper extends Model
{
    protected $table = 'scrap_data';
    protected $primaryKey = 'id';
    public $timestamps = false;
    
    protected $fillable = [
        'doctor_id',
        'doctor_name',
        'parent_name',
        'dob',
        'year_of_info',
        'reg_no',
        'date_of_reg',
        'uprn_no',
        'smc_name',
        'qualification',
        'year_of_passing',
        'university_name',
        'address',
        'counter'
    ];
}
