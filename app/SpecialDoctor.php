<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SpecialDoctor extends Model
{
    use SoftDeletes;
    protected $table = 'tbl_special_doctors';    
    
    protected $fillable = ['name','mobile','email'];
}
