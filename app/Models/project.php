<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class project extends Model
{
    use HasFactory;

    public $table='project';

    protected $fillable= [
        'email',
        'wo_autho',
        'wo_order_no',
        'wo_or_date',
        'com_date',
        'con_value',
        'bill_sub',
        'wo_desc',
        'st',
        'ac_com_date',
        'rem'
    ];
    
    public function getUser($email){
        $data = project::where('email', $email)->get();
        return $data;
    }
}
