<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class app extends Model
{
    use HasFactory;

    public $table='app';

    protected $fillable= [
        'app_name',
        'ed_q',
        'gender',
        'caste',
        'mobile',
        'email',
        'man_pow_st',
        'team_name',
        'team_no',
        'team_email'
        
    ];
    public function getUser($email){
        $data = app::where('email', $email)->get();
        return $data;
    }
}
